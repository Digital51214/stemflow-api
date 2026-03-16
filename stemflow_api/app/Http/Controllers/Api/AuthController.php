<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StemflowUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\Task;

class AuthController extends Controller
{
   
 public function signUp(Request $request) 
{
    $validator = Validator::make($request->all(), [
        'username' => 'required|string|unique:stemflow_users',
        'email'    => 'required|email|unique:stemflow_users',
        'password' => 'required|min:6|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json([
            "status" => 422,
            "message" => "Validation Error",
            "errors" => $validator->errors()
        ], 422);
    }

    $user = StemflowUser::create([
        'username' => $request->username,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
    ]);

    $token = $user->createToken('StemFlowAuthToken')->plainTextToken;

    return response()->json([
        "status" => 201,
        "message" => "User registered successfully",
        "token" => $token,
        "user" => [
            "id" => $user->id,
            "email" => $user->email,
            "username" => $user->username,
            "profile_pic" => null, 
            "created_at" => $user->created_at,
            "updated_at" => $user->updated_at,
        ]
    ], 201);
}
   
    public function signIn(Request $request) 
    {
        $user = StemflowUser::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid email or password'], 401);
        }

        $token = $user->createToken('StemFlowAuthToken')->plainTextToken;

        return response()->json([
            'message' => 'Login Successful',
            'token' => $token,
            'user' => $user
        ], 200);
    }

    public function forgotPassword(Request $request) 
    {
        $user = StemflowUser::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

      
        $otp = rand(1000, 9999);
        $user->update(['otp_code' => $otp]);

       
        return response()->json([
            'message' => 'OTP has been generated',
            'otp' => $otp 
        ], 200);
    }
  
public function resetPassword(Request $request) 
{
   
    $validator = Validator::make($request->all(), [
        'email' => 'required|email',
        'otp' => 'required|numeric',
        'new_password' => 'required|min:6|confirmed', 
    ]);

    if ($validator->fails()) {
        return response()->json($validator->errors(), 422);
    }

  
    $user = StemflowUser::where('email', $request->email)
                        ->where('otp_code', $request->otp)
                        ->first();

    if (!$user) {
        return response()->json(['message' => 'Invalid OTP and Email!'], 400);
    }

    
    $user->update([
        'password' => Hash::make($request->new_password),
        'otp_code' => null 
    ]);

    return response()->json([
        'message' => 'Password has been changed successfully! You can now log in.'
    ], 200);
}

public function changePassword(Request $request)
{
    $validator = Validator::make($request->all(), [
        'user_id'          => 'required|exists:stemflow_users,id', 
        'current_password' => 'required',
        'new_password'     => 'required|min:6|confirmed',
    ]);

    if ($validator->fails()) {
        return response()->json([
            "status" => 422,
            "message" => "Validation Error",
            "errors" => $validator->errors()
        ], 422);
    }

    $loginUser = $request->user();


    if ($loginUser->id != $request->user_id) {
        return response()->json([
            "status" => 403,
            "message" => "Unauthorized! You can only change your own password."
        ], 403);
    }

    if (!Hash::check($request->current_password, $loginUser->password)) {
        return response()->json([
            "status" => 401,
            "message" => "Current password is incorrect!"
        ], 401);
    }

   
    $loginUser->update([
        'password' => Hash::make($request->new_password)
    ]);

    return response()->json([
        "status" => 200,
        "message" => "Password changed successfully!"
    ], 200);
}


public function editProfile(Request $request) {
    $validator = Validator::make($request->all(), [
        'user_id'     => 'required|exists:stemflow_users,id',
        'full_name'   => 'nullable|string|max:255',
        'profile_pic' => 'nullable|string', 
    ]);

    if ($validator->fails()) {
        return response()->json([
            "status" => 422,
            "message" => "Validation Error",
            "errors" => $validator->errors()
        ], 422);
    }

    $user = StemflowUser::find($request->user_id);

   
    if ($request->filled('full_name')) {
        $user->full_name = $request->full_name;
    }

  
    if ($request->filled('profile_pic')) {
      
        if ($user->profile_pic && file_exists(public_path($user->profile_pic))) {
            unlink(public_path($user->profile_pic));
        }

        
        $image_service_str = $request->profile_pic;
        
      
        if (preg_match('/^data:image\/(\w+);base64,/', $image_service_str, $type)) {
            $image_service_str = substr($image_service_str, strpos($image_service_str, ',') + 1);
            $extension = strtolower($type[1]);
        } else {
            $extension = 'png'; 
        }

        $image_service_str = str_replace(' ', '+', $image_service_str);
        $imageName = time() . '.' . $extension;
        
       
        $filePath = 'profile_pics/' . $imageName;
        file_put_contents(public_path($filePath), base64_decode($image_service_str));

        $user->profile_pic = $filePath;
    }

    $user->save();

    return response()->json([
        "status" => 200,
        "message" => "Profile updated successfully!",
        "user" => $user
    ], 200);
}

public function getProfile(Request $request) {
    $request->validate([
        'user_id' => 'required|exists:stemflow_users,id'
    ]);

    $user = StemflowUser::find($request->user_id);

 
    $teamsCount = DB::table('team_members')
        ->where('user_id', $user->id)
        ->count();

    $completedTasksCount = Task::whereHas('phase', function($q) use ($user) {
            $q->whereIn('team_id', function($sub) use ($user) {
                $sub->select('team_id')->from('team_members')->where('user_id', $user->id);
            });
        })
        ->where('status', 'completed')
        ->count();

    return response()->json([
        "status" => 200,
        "user_data" => [
            "id" => $user->id,
            "username" => $user->username,
            "full_name" => $user->full_name ?? "Not Set",
            "email" => $user->email,
            "profile_pic" => $user->profile_pic ? url($user->profile_pic) : null,
        ],
        "stats" => [
            "total_teams" => $teamsCount,
            "tasks_completed" => $completedTasksCount
        ]
    ], 200);
}
}