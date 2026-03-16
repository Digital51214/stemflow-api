<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use App\Models\StemflowUser;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash; 
use Illuminate\Support\Facades\DB;  
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    // --- API SECTION ---
    
   public function apiCreateAdmin(Request $request)
{
    $validator = Validator::make($request->all(), [
        'full_name' => 'required|string|max:255',
        'username'  => 'required|string|unique:stemflow_admins,username', 
        'email'     => 'required|email|unique:stemflow_admins,email',
        'password'  => 'required|min:6',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422);
    }

    $adminId = DB::table('stemflow_admins')->insertGetId([
        'full_name' => $request->full_name,
        'username'  => $request->username, 
        'email'     => $request->email,
        'password'  => Hash::make($request->password),
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Admin created successfully',
        'admin_id' => $adminId
    ], 201);
}

    // --- AUTH SECTION ---

  public function showLoginForm()
    {
      
        if (session('admin_logged_in')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }
    public function login(Request $request)
{
    // 1. Validation
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

   
    $admin = \Illuminate\Support\Facades\DB::table('stemflow_admins')
                ->where('email', $request->email)
                ->first();

    
    if ($admin && \Illuminate\Support\Facades\Hash::check($request->password, $admin->password)) {
        
        
        session([
            'admin_logged_in' => true,
            'admin_id' => $admin->id,
            'admin_name' => $admin->full_name
        ]);

        return redirect()->route('admin.dashboard');
    }

    
    return back()->withErrors([
        'email' => 'The provided credentials do not match our administrative records.',
    ])->onlyInput('email');
}

   public function logout(Request $request)
    {
       
        session()->forget(['admin_logged_in', 'admin_id', 'admin_name']);
        return redirect()->route('admin.login');
    }

   
public function dashboard()
{
    $teams = \App\Models\Team::all();
    $users = \App\Models\StemflowUser::all();
    

    $totalPhases = DB::table('project_phases')->count();
    $activePhases = DB::table('project_phases')->where('is_active', 1)->count();
    $inactivePhases = $totalPhases - $activePhases;

   
    $avgProgress = DB::table('project_phases')->avg('progress_percentage') ?? 0;

    
    $recentPhases = DB::table('project_phases')
        ->join('teams', 'project_phases.team_id', '=', 'teams.id')
        ->select('project_phases.*', 'teams.name as team_name')
        ->latest('project_phases.updated_at')
        ->take(5)
        ->get();

    return view('admin.dashboard', compact(
        'teams', 
        'users', 
        'totalPhases', 
        'activePhases', 
        'inactivePhases', 
        'avgProgress',
        'recentPhases'
    ));
}

 public function teams() 
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $teams = Team::latest()->get();
        return view('admin.teams', compact('teams'));
    }
   public function budget() 
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $teams = Team::all();
        return view('admin.budget', compact('teams'));
    }
  public function showTeam($id)
{
 
    $team = \App\Models\Team::findOrFail($id);

   
    $phases = \Illuminate\Support\Facades\DB::table('project_phases')
                ->where('team_id', $id)
                ->get();

   
    $members = \Illuminate\Support\Facades\DB::table('team_members')
                ->join('stemflow_users', 'team_members.user_id', '=', 'stemflow_users.id')
                ->where('team_members.team_id', $id)
                ->select('stemflow_users.username', 'stemflow_users.email')
                ->get();

    // 4. Sab variables ko view mein pass karein
    return view('admin.team_details', compact('team', 'phases', 'members'));
}

    public function editTeam($id) 
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $team = Team::findOrFail($id);
        return view('admin.edit_team', compact('team'));
    }

    public function updateTeam(Request $request, $id) 
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $request->validate([
            'name' => 'required',
            'total_budget' => 'required|numeric',
            'year' => 'required',
        ]);

        $team = Team::findOrFail($id);
        $team->update($request->all());

        return redirect()->route('admin.teams.show', $id)->with('success', 'Configuration updated!');
    }

    public function destroyTeam($id)
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $team = Team::findOrFail($id);
        $team->delete();
        return redirect()->route('admin.teams')->with('success', 'Team archived successfully!');
    }

    // --- USERS SECTION ---

    public function users(Request $request)
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $query = StemflowUser::query();
        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%");
        }

        $users = $query->orderBy('created_at', 'desc')->get();
        return view('admin.users', compact('users'));
    }

    public function destroyUser($id)
    {
        if (!session('admin_logged_in')) { return redirect()->route('admin.login'); }

        $user = StemflowUser::findOrFail($id); 
        
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User removed successfully!');
    }


  public function apiUpdatePhaseProgress(Request $request)
{
  
    $validator = Validator::make($request->all(), [
        'team_id'             => 'required|integer',
        'phase_id'            => 'required|integer',
        'progress_percentage' => 'required|numeric|min:0|max:100',
    ]);

    if ($validator->fails()) {
        return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
    }


    $phase = DB::table('project_phases')
                ->where('id', $request->phase_id)
                ->where('team_id', $request->team_id)
                ->first();

    if (!$phase) {
        return response()->json([
            'status' => 'error', 
            'message' => 'Conflict: Phase ID does not belong to this Team.'
        ], 403);
    }

  
    DB::table('project_phases')
        ->where('id', $request->phase_id)
        ->update([
            'progress_percentage' => $request->progress_percentage,
            'updated_at' => now(),
        ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Velocity updated',
        'data' => [
            'team_id' => $request->team_id,
            'phase_name' => $phase->phase_name,
            'new_progress' => $request->progress_percentage . '%'
        ]
    ], 200);
}
}