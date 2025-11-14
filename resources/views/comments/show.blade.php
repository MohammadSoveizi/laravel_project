@extends('layouts.app')

@section('title', 'Comment Details')

@section('content')
    <h2>Comment Details</h2>

    <p><strong>ID:</strong> {{ $comment->id }}</p>
    <p><strong>Content:</strong> {{ $comment->content }}</p>
    <p><strong>Author:</strong> {{ $comment->user->name ?? 'N/A' }}</p>
    <p><strong>Post:</strong> {{ $comment->post->title ?? 'N/A' }}</p>

    <a href="{{ route('comments.edit', $comment->id) }}" class="btn-secondary">Edit</a>
    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
    </form>
    <a href="{{ route('comments.index') }}" class="btn-primary">Back</a>
@endsection
