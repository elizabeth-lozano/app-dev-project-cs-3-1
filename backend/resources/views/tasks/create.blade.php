@extends('layouts.app')
@section('title', 'Add Task')
@section('content')
<div class="max-w-lg bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Add task</h1>
    @if ($subjects->isEmpty())
        <p class="text-gray-600">You need a subject first.
            <a href="{{ route('subjects.create') }}" class="text-blue-600 hover:underline">Add a subject</a>
        </p>
    @else
        <form method="POST" action="{{ route('tasks.store') }}">
            @csrf
            @include('tasks._form')
        </form>
    @endif
</div>
@endsection