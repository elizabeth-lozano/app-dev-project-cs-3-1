@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Tasks</h1>
    <a href="{{ route('tasks.create') }}" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Add task</a>
</div>

<form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap gap-3 mb-6 bg-white rounded-lg shadow p-4">
    <select name="subject_id" onchange="this.form.submit()" class="border rounded px-3 py-2">
        <option value="">All subjects</option>
        @foreach ($subjects as $subject)
            <option value="{{ $subject->id }}" @selected(request('subject_id') == $subject->id)>{{ $subject->name }}</option>
        @endforeach
    </select>
    <select name="status" onchange="this.form.submit()" class="border rounded px-3 py-2">
        <option value="">All statuses</option>
        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
    </select>
    <a href="{{ route('tasks.index') }}" class="px-3 py-2 text-gray-600 hover:underline">Clear filters</a>
</form>

@forelse ($tasks as $task)
    <div class="bg-white rounded-lg shadow p-4 mb-3 flex items-center justify-between gap-4">
        <div class="flex items-start gap-3">
            <form method="POST" action="{{ route('tasks.toggle', $task) }}">
                @csrf
                @method('PATCH')
                <button title="Toggle completion"
                        class="mt-1 w-6 h-6 rounded border-2 flex items-center justify-center
                               {{ $task->is_completed ? 'bg-green-500 border-green-500 text-white' : 'border-gray-400' }}">
                    {{ $task->is_completed ? '✓' : '' }}
                </button>
            </form>
            <div>
                <div class="font-semibold {{ $task->is_completed ? 'line-through text-gray-400' : '' }}">{{ $task->title }}</div>
                <div class="text-sm text-gray-500 flex flex-wrap items-center gap-2">
                    <span class="inline-flex items-center gap-1">
                        <span class="inline-block w-2.5 h-2.5 rounded-full" style="background: {{ $task->subject->color }}"></span>
                        {{ $task->subject->name }}
                    </span>
                    <span class="px-2 rounded bg-gray-100 capitalize">{{ $task->type }}</span>
                    <span>Due {{ $task->due_at->format('M d, Y g:i A') }}</span>
                    @if (! $task->is_completed && $task->due_at->isPast())
                        <span class="px-2 rounded bg-red-100 text-red-700">Overdue</span>
                    @endif
                </div>
                @if ($task->description)
                    <div class="text-sm text-gray-600 mt-1">{{ $task->description }}</div>
                @endif
            </div>
        </div>
        <div class="flex items-center gap-4 text-sm shrink-0">
            <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:underline">Edit</a>
            <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">
                @csrf
                @method('DELETE')
                <button class="text-red-600 hover:underline">Delete</button>
            </form>
        </div>
    </div>
@empty
    <p class="text-gray-500">No tasks found.</p>
@endforelse
@endsection