<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Task;
use App\Models\CourtCase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function store(Request $request, CourtCase $case)
    {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'title' => 'required',
            'description' => 'nullable',
            'due_date' => 'nullable|date',
        ]);

        $case->tasks()->create($validated);

        return back()->with('success', 'Task assigned successfully.');
    }

    public function update(Request $request, Task $task)
    {
        $task->update(['status' => $request->status]);
        return back()->with('success', 'Task status updated.');
    }
}
