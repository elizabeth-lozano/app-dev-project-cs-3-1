@extends('layouts.app')
@section('title', 'Add Subject')
@section('content')
<div class="max-w-md bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Add subject</h1>
    <form method="POST" action="{{ route('subjects.store') }}">
        @csrf
        @include('subjects._form')
    </form>
</div>
@endsection