<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TeamController extends Controller
{
   
   public function createTeam(Request $request) {
    $request->validate([
        'user_id'     => 'required|exists:stemflow_users,id',
        'team_name'   => 'required|string|max:255',
        'year'        => 'required',
        'description' => 'nullable|string',
        'icon'        => 'nullable' 
    ]);

 
    $inviteCode = 'STEM-' . strtoupper(Str::random(6));

    $team = Team::create([
        'name'        => $request->team_name,
        'year'        => $request->year,
        'description' => $request->description,
        'icon'        => $request->icon,
        'invite_code' => $inviteCode,
        'creator_id'  => $request->user_id 
    ]);

   
    DB::table('team_members')->insert([
        'team_id'    => $team->id,
        'user_id'    => $request->user_id,
        'created_at' => now()
    ]);

    return response()->json([
        "status"      => 201,
        "message"     => "Team Created Successfully!",
        "invite_code" => $inviteCode,
        "team"        => $team
    ], 201);
}

  public function joinTeam(Request $request) {
    $request->validate([
        'user_id'     => 'required|exists:stemflow_users,id',
        'invite_code' => 'required|string'
    ]);


    $team = Team::where('invite_code', $request->invite_code)->first();

    if (!$team) {
        return response()->json([
            "status" => 404, 
            "message" => "Invalid Invite Code! No team found."
        ], 404);
    }

   
    $exists = DB::table('team_members')
        ->where('team_id', $team->id)
        ->where('user_id', $request->user_id)
        ->exists();

    if ($exists) {
        return response()->json([
            "status" => 400, 
            "message" => "You are already a member of this team!"
        ], 400);
    }

  
    DB::table('team_members')->insert([
        'team_id'    => $team->id,
        'user_id'    => $request->user_id,
        'created_at' => now()
    ]);

    return response()->json([
        "status"  => 200,
        "message" => "Joined Team Successfully!",
        "team"    => $team
    ], 200);
}


public function getTeamDetails(Request $request) {
    $request->validate([
        'team_id' => 'required|exists:teams,id'
    ]);

    $team = Team::find($request->team_id);

   
    $members = DB::table('team_members')
        ->join('stemflow_users', 'team_members.user_id', '=', 'stemflow_users.id')
        ->where('team_members.team_id', $request->team_id)
        ->select('stemflow_users.id', 'stemflow_users.username', 'stemflow_users.email')
        ->get();

    return response()->json([
        "status" => 200,
        "team" => $team,
        "members" => $members
    ], 200);
}


public function myTeams(Request $request) {
    $request->validate([
        'user_id' => 'required|exists:stemflow_users,id'
    ]);

    $teams = DB::table('teams')
        ->join('team_members', 'teams.id', '=', 'team_members.team_id')
        ->where('team_members.user_id', $request->user_id)
        ->select('teams.*')
        ->get();

    return response()->json([
        "status" => 200,
        "my_teams" => $teams
    ], 200);
}
}
