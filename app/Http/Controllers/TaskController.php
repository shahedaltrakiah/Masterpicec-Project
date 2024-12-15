<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    // Create New Task
    public function storeTask(Request $request)
    {
        // Validate inputs
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ]);

        $task = new Task();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->created_at = now();
        $task->save();

        return redirect()->back()->with('success', 'Task added successfully!');
    }

    // Update task status
    public function updateStatus($id, Request $request)
    {
        $task = Task::findOrFail($id);
        $task->completed = $request->completed;
        $task->save();

        return redirect()->back()->with('success' , 'Task status updated successfully!');
    }

    // Delete a task
    public function destroyTask($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->back()->with('success', 'Task deleted successfully.');
    }

    public function updateTask(Request $request , $id)
    {
        $task = Task::findOrFail($id);
        $task->title = $request->title;
        $task->description = $request->description;
        $task->updated_at = now();
        $task->save();

        return redirect()->back()->with('success', 'Task updated successfully.');
    }

}
