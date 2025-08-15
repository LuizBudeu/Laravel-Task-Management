<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Project;
use App\Models\Task;

class TaskController extends Controller
{

    protected $taskValidationRules = [
        'name' => 'required|string|max:255',
        'project_id' => 'nullable|exists:projects,id',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Inertia::render("Tasks/Index", [
            'projects' => Project::all(),
            'tasks' => Task::with('project:id,name')->orderBy('priority')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate($this->taskValidationRules);

        $maxPriority = Task::max('priority') ?? 0;
        $validated['priority'] = $maxPriority + 1;

        Task::create($validated);

        return redirect()->route('tasks.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate($this->taskValidationRules);

        $task->update($validated);

        return redirect()->route('tasks.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index');
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:tasks,id'
        ]);

        foreach ($request->order as $index => $taskId) {
            Task::where('id', $taskId)->update(['priority' => $index + 1]);
        }

        return back();
    }

}
