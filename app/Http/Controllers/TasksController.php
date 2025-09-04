<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompletionStatus;
use App\Http\Requests\TaskRequest;
use App\Models\Task;

class TasksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // display tasks

        $tasks = Task::all();

        return response()->json([
            'length' => $tasks->count(),
            'data' => $tasks,
        ]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        
        // Mass assign all validated data directly
        Task::create($request->validated());

        // ✅ Redirect with success message
        return redirect()
            ->route('tasks')
            ->with('status','Task created successfully');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
        $task = Task::findOrFail($id);

        return view('show',[ 'task' => $task ]);

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {

        $task = Task::findOrFail($id);

        return view('edit', ['task' => $task] );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, string $id)
    {

        $task = Task::findOrFail($id);
    
        $task->update($request->validated());

        return redirect()->route('tasks')->with('status','Task Has been updated');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        $task = Task::findOrFail($id);

        $task->delete();

        return redirect()->route('tasks')->with('status','Task Has been Deleted');

    }

    // Task complete or not function
    public function toggleCompleteTask(Task $task)
    {

        $task->toggleComplete();

        return redirect()->route('task.show',$task->id)
                ->with('status', 'Task status updated successfully!');

    }

}
