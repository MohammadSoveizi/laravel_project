@extends('layouts.app')

@section('title', 'Task Management')

@section('content')
    <a href="{{ route('tasks.create') }}" class="btn-primary">Create New Task</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->id }}</td>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->is_completed ? 'Completed' : 'Pending' }}</td>
                    <td>
                        <a href="{{ route('tasks.show', $task->id) }}" class="btn-info">View</a>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn-secondary">Edit</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No tasks available.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
