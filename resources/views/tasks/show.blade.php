@extends('layouts.app')

@section('title', 'Task Details')

@section('content')
    <h2>{{ $task->title }}</h2>
    <p>Status: {{ $task->is_completed ? 'Completed' : 'Pending' }}</p>

    <a href="{{ route('tasks.edit', $task->id) }}" class="btn-secondary">Edit</a>
    <a href="{{ route('tasks.index') }}" class="btn-primary">Back to List</a>
@endsection
