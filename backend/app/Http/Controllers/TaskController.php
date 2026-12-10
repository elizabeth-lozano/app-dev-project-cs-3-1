<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->user()->tasks()->with('subject');

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        if ($request->status === 'pending') {
            $query->where('is_completed', false);
        } elseif ($request->status === 'completed') {
            $query->where('is_completed', true);
        }

        $tasks = $query->orderBy('is_completed')->orderBy('due_at')->get();
        $subjects = $request->user()->subjects()->orderBy('name')->get();

        return view('tasks.index', compact('tasks', 'subjects'));
    }

    public function create(Request $request)
    {
        $subjects = $request->user()->subjects()->orderBy('name')->get();

        return view('tasks.create', compact('subjects'));
    }

    public function store(Request $request)
    {
        $request->user()->tasks()->create($this->validated($request));

        return redirect()->route('tasks.index')->with('success', 'Task added.');
    }

    public function edit(Request $request, Task $task)
    {
        $this->authorizeOwner($request, $task);
        $subjects = $request->user()->subjects()->orderBy('name')->get();

        return view('tasks.edit', compact('task', 'subjects'));
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeOwner($request, $task);
        $task->update($this->validated($request));

        return redirect()->route('tasks.index')->with('success', 'Task updated.');
    }

    public function destroy(Request $request, Task $task)
    {
        $this->authorizeOwner($request, $task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted.');
    }

    // Mark a task complete or pending again
    public function toggle(Request $request, Task $task)
    {
        $this->authorizeOwner($request, $task);

        $task->is_completed = ! $task->is_completed;
        $task->completed_at = $task->is_completed ? now() : null;
        $task->save();

        return back()->with('success', $task->is_completed ? 'Task marked as completed.' : 'Task marked as pending.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'subject_id' => [
                'required',
                // the subject must exist AND belong to the logged-in user
                Rule::exists('subjects', 'id')->where('user_id', $request->user()->id),
            ],
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'type' => 'required|in:assignment,exam,activity',
            'due_at' => 'required|date',
        ]);
    }

    private function authorizeOwner(Request $request, Task $task): void
    {
        abort_unless($task->user_id === $request->user()->id, 403);
    }
}