@extends('layouts.app')
@section('title', 'Edit Subject')
@section('content')
<div class="max-w-md bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-4">Edit subject</h1>
    <form method="POST" action="{{ route('subjects.update', $subject) }}">
        @csrf
        @method('PUT')
        @include('subjects._form')
    </form>
</div>
@endsection