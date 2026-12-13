<?php

namespace App\Http\Controllers;

use App\Models\Matter;
use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Services\TaskService;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    public function __construct(
        protected TaskService $tasks,
    ) {}

    /**
     * Handles both manual task creation and "convert AI deadline to task" —
     * the latter arrives with source_document_id already set from the prefilled
     * form in the AI Insights tab.
     */
    public function store(StoreTaskRequest $request, Matter $matter): RedirectResponse
    {
        $task = $this->tasks->create($matter, $request->validated(), $request->user()->id);

        // Created from the document reader's margin: stay on the page.
        if ($request->input('return') === 'document' && $task->source_document_id) {
            return redirect()
                ->route('documents.show', $task->source_document_id)
                ->with('status', "Task created: {$task->title}.");
        }

        return redirect()
            ->route('matters.show', ['matter' => $matter, 'tab' => 'tasks'])
            ->with('status', 'Task created.');
    }

    public function update(UpdateTaskRequest $request, Task $task): RedirectResponse
    {
        $this->tasks->update($task, $request->validated());

        if ($request->input('return') === 'back') {
            return back()->with('status', $task->status === 'done' ? "Done: {$task->title}." : "Reopened: {$task->title}.");
        }

        return redirect()
            ->route('matters.show', ['matter' => $task->matter, 'tab' => 'tasks'])
            ->with('status', 'Task updated.');
    }
}
