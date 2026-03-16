<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectPhase;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
   
  public function getHomeData(Request $request) {
    $request->validate(['team_id' => 'required|exists:teams,id']);


    $team = \App\Models\Team::find($request->team_id);

  
    $currentPhase = ProjectPhase::where('team_id', $request->team_id)
        ->where('is_active', true)
        ->first();


    $totalTasks = Task::whereHas('phase', function($q) use ($request) {
        $q->where('team_id', $request->team_id);
    })->count();

    $completedTasks = Task::whereHas('phase', function($q) use ($request) {
        $q->where('team_id', $request->team_id);
    })->where('status', 'completed')->count();

    $upcomingDeadlines = Task::whereHas('phase', function($q) use ($request) {
        $q->where('team_id', $request->team_id);
    })->where('deadline', '>=', now())->count();

  
    $successRate = ($totalTasks > 0) ? round(($completedTasks / $totalTasks) * 100) : 0;

   
    $budget = [
        "total_budget"    => (float)$team->total_budget,
        "materials_spent" => (float)$team->materials_spent,
        "remaining"       => (float)($team->total_budget - $team->materials_spent)
    ];

    return response()->json([
        "status" => 200,
        "current_phase" => [
            "name"     => $currentPhase->phase_name ?? "No Active Phase",
            "progress" => $currentPhase->progress_percentage ?? 0,
            "status"   => "Active Now"
        ],
        "stats" => [
            "tasks_count"     => $totalTasks,
            "deadlines_count" => $upcomingDeadlines,
            "success_rate"    => $successRate . "%" 
        ],
        "budget_overview" => $budget
    ]);
}

   
    public function getTasks(Request $request) {
        $request->validate(['team_id' => 'required|exists:teams,id']);

        $tasks = Task::whereHas('phase', function($q) use ($request) {
            $q->where('team_id', $request->team_id);
        })->get();

        return response()->json([
            "status" => 200,
            "tasks" => $tasks
        ]);
    }

   

public function addPhase(Request $request) {
    $request->validate([
        'user_id'    => 'required|exists:stemflow_users,id',
        'team_id'    => 'required|exists:teams,id',
        'phase_name' => 'required|string',
    ]);

    $phase = ProjectPhase::create([
        'team_id'             => $request->team_id,
        'phase_name'          => $request->phase_name,
        'progress_percentage' => 0,
        'is_active'           => true
    ]);

    return response()->json([
        "status"  => 201,
        "message" => "Phase Added!",
        "user_id" => (int)$request->user_id, 
        "team_id" => (int)$request->team_id,
        "phase"   => $phase
    ], 201);
}

// 2. ADD TASK
public function addTask(Request $request) {
    $request->validate([
        'user_id'  => 'required|exists:stemflow_users,id',
        'team_id'  => 'required|exists:teams,id',
        'phase_id' => 'required|exists:project_phases,id',
        'title'    => 'required|string',
        'deadline' => 'required|date'
    ]);

    $task = Task::create([
        'phase_id' => $request->phase_id,
        'title'    => $request->title,
        'deadline' => $request->deadline,
        'status'   => 'pending'
    ]);

    return response()->json([
        "status"   => 201,
        "message"  => "Task Added!",
        "user_id"  => (int)$request->user_id, 
        "team_id"  => (int)$request->team_id,
        "task"     => $task
    ], 201);
}

public function updateTaskStatus(Request $request) {
    $request->validate([
        'user_id' => 'required|exists:stemflow_users,id',
        'team_id' => 'required|exists:teams,id',
        'task_id' => 'required|exists:tasks,id',
        'status'  => 'required|in:pending,completed'
    ]);

    
    $task = Task::find($request->task_id);
    $task->status = $request->status;
    $task->save();

   
    $phaseId = $task->phase_id;
    $totalTasks = Task::where('phase_id', $phaseId)->count();
    $completedTasks = Task::where('phase_id', $phaseId)->where('status', 'completed')->count();

    
    $percentage = ($totalTasks > 0) ? ($completedTasks / $totalTasks) * 100 : 0;

   
    $phase = ProjectPhase::find($phaseId);
    $phase->progress_percentage = round($percentage);
    $phase->save();

    return response()->json([
        "status"   => 200,
        "message"  => "Task status and phase progress updated!",
        "user_id"  => (int)$request->user_id,
        "team_id"  => (int)$request->team_id,
        "data"     => [
            "task_id"             => $task->id,
            "new_status"          => $task->status,
            "phase_id"            => $phase->id,
            "updated_progress"    => $phase->progress_percentage . "%"
        ]
    ], 200);
}


public function deleteTask(Request $request) {
    $request->validate([
        'user_id' => 'required|exists:stemflow_users,id',
        'team_id' => 'required|exists:teams,id',
        'task_id' => 'required|exists:tasks,id'
    ]);

    $task = Task::find($request->task_id);
    $phaseId = $task->phase_id;
    $task->delete();

    
    $totalTasks = Task::where('phase_id', $phaseId)->count();
    $completedTasks = Task::where('phase_id', $phaseId)->where('status', 'completed')->count();
    $percentage = ($totalTasks > 0) ? ($completedTasks / $totalTasks) * 100 : 0;

    $phase = ProjectPhase::find($phaseId);
    $phase->progress_percentage = round($percentage);
    $phase->save();

    return response()->json([
        "status" => 200,
        "message" => "Task deleted and progress updated!",
        "user_id" => (int)$request->user_id,
        "team_id" => (int)$request->team_id,
        "updated_progress" => $phase->progress_percentage . "%"
    ], 200);
}


public function updateBudget(Request $request) {
    $request->validate([
        'user_id'         => 'required|exists:stemflow_users,id',
        'team_id'         => 'required|exists:teams,id',
        'total_budget'    => 'required|numeric|min:0',
        'materials_spent' => 'required|numeric|min:0'
    ]);

   
    $team = \App\Models\Team::find($request->team_id);

   
    $team->total_budget = $request->total_budget;
    $team->materials_spent = $request->materials_spent;
    $team->save();

    $remaining = $team->total_budget - $team->materials_spent;
    $usage_percent = ($team->total_budget > 0) ? ($team->materials_spent / $team->total_budget) * 100 : 0;

    return response()->json([
        "status"  => 200,
        "message" => "Budget updated in database successfully!",
        "user_id" => (int)$request->user_id,
        "team_id" => (int)$request->team_id,
        "data" => [
            "total_budget"    => $team->total_budget,
            "materials_spent" => $team->materials_spent,
            "remaining"       => $remaining,
            "usage_percentage" => round($usage_percent) . "%"
        ]
    ], 200);
}
}
