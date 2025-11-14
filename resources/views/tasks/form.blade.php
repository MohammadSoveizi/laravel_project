@extends('layouts.app')

@section('title', isset($task) ? 'Edit Task' : 'Create Task')

@section('content')
    <form action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}" method="POST">
        @csrf
        @if(isset($task))
            @method('PUT')
        @endif

        <div>
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{{ old('title', $task->title ?? '') }}" required>
        </div>

        <div>
            <label for="is_completed">Status</label>
            <select name="is_completed" id="is_completed">
                <option value="0" {{ isset($task) && !$task->is_completed ? 'selected' : '' }}>Pending</option>
                <option value="1" {{ isset($task) && $task->is_completed ? 'selected' : '' }}>Completed</option>
            </select>
        </div>

        <button type="submit" class="btn-primary">Save</button>
        <a href="{{ route('tasks.index') }}" class="btn-secondary">Cancel</a>
    </form>
@endsection
