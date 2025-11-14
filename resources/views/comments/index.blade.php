@extends('layouts.app')

@section('title', 'Comments List')

@section('content')
    <a href="{{ route('comments.create') }}" class="btn-primary">Create Comment</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Content</th>
                <th>Author</th>
                <th>Post</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($comments as $comment)
                <tr>
                    <td>{{ $comment->id }}</td>
                    <td>{{ $comment->content }}</td>
                    <td>{{ $comment->user->name ?? 'N/A' }}</td>
                    <td>{{ $comment->post->title ?? 'N/A' }}</td>
                    <td>
                        <a href="{{ route('comments.edit', $comment->id) }}" class="btn-secondary">Edit</a>
                        <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No comments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
