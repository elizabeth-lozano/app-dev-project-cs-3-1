<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $subjects = $request->user()->subjects()
            ->withCount([
                'tasks',
                'tasks as completed_tasks_count' => fn ($q) => $q->where('is_completed', true),
            ])
            ->orderBy('name')
            ->get();

        return view('subjects.index', compact('subjects'));
    }

    public function create()
    {
        return view('subjects.create');
    }

    public function store(Request $request)
    {
        $request->user()->subjects()->create($this->validated($request));

        return redirect()->route('subjects.index')->with('success', 'Subject added.');
    }

    public function edit(Request $request, Subject $subject)
    {
        $this->authorizeOwner($request, $subject);

        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject)
    {
        $this->authorizeOwner($request, $subject);
        $subject->update($this->validated($request));

        return redirect()->route('subjects.index')->with('success', 'Subject updated.');
    }

    public function destroy(Request $request, Subject $subject)
    {
        $this->authorizeOwner($request, $subject);
        $subject->delete();

        return redirect()->route('subjects.index')->with('success', 'Subject deleted.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:100',
            'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);
    }

    // Users may only touch their own subjects
    private function authorizeOwner(Request $request, Subject $subject): void
    {
        abort_unless($subject->user_id === $request->user()->id, 403);
    }
}