<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Task;    
use App\Models\Category;
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::with('category')->get(); 
        
        return response()->json([
            'status' => true,
            'data' => $tasks
        ], 200);
    }

    /**
     * Store a newly created task.
     *
     * @bodyParam category_id int required The ID of the associated category. Example: 1
     * @bodyParam title string required The title of the task. Example: Learn Laravel API
     * @bodyParam description string The detailed description of the task. Example: Study validation rules and documentation.
     * @bodyParam is_completed boolean The completion status of the task. Example: false
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id', 
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'is_completed' => 'nullable|boolean'
        ]);

        $task = Task::create([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'description'  => $request->description,
            'is_completed' => $request->is_completed ?? false 
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::with('category')->findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $task
        ], 200);    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task = Task::findOrFail($id);

        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'is_completed' => 'required|boolean'
        ]);

        $task->update([
            'category_id'  => $request->category_id,
            'title'        => $request->title,
            'description'  => $request->description,
            'is_completed' => $request->is_completed
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Task updated successfully',
            'data' => $task
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        
        $task->delete();

        return response()->json([
            'status' => true,
            'message' => 'Task deleted successfully'
        ], 200);
    }
}
