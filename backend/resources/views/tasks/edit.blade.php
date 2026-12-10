@extends('layouts.app')
@section('title', 'Edit Task')
@section('content')
<div class="max-w-lg bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Edit task</h1>
    <form method="POST" action="{{ route('tasks.update', $task) }}">
        @csrf
        @method('PUT')
        @include('tasks._form')
    </form>
</div>
@endsection