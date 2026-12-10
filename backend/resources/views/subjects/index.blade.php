@extends('layouts.app')
@section('title', 'Subjects')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Subjects</h1>
    <a href="{{ route('subjects.create') }}" class="bg-blue-600 text-white rounded px-4 py-2 hover:bg-blue-700">Add subject</a>
</div>

@forelse ($subjects as $subject)
    <div class="bg-white rounded-lg shadow p-4 mb-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <span class="inline-block w-4 h-4 rounded-full" style="background: {{ $subject->color }}"></span>
            <div>
                <div class="font-semibold">{{ $subject->name }}</div>
                <div class="text-sm text-gray-500">
                    {{ $subject->completed_tasks_count }} of {{ $subject->tasks_count }} tasks completed
                </div>
            </div>
        </div>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('subjects.edit', $subject) }}" class="text-blue-600 hover:underline">Edit</a>
            <form method="POST" action="{{ route('subjects.destroy', $subject) }}"
                  onsubmit="return confirm('Delete this subject and all its tasks?')">
                @csrf
                @method('DELETE')
                <button class="text-red-600 hover:underline">Delete</button>
            </form>
        </div>
    </div>
@empty
    <p class="text-gray-500">No subjects yet. Add your first one.</p>
@endforelse
@endsection