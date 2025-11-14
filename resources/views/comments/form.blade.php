@extends('layouts.app')

@section('title', isset($comment) ? 'Edit Comment' : 'Create Comment')

@section('content')
    <form action="{{ isset($comment) ? route('comments.update', $comment->id) : route('comments.store') }}" method="POST">
        @csrf
        @if(isset($comment))
            @method('PUT')
        @endif

        <div>
            <label>Content</label>
            <textarea name="content" required>{{ $comment->content ?? '' }}</textarea>
        </div>

        <div>
            <label>Author</label>
            <select name="user_id" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ (isset($comment) && $comment->user_id == $user->id) ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Post</label>
            <select name="post_id" required>
                @foreach($posts as $post)
                    <option value="{{ $post->id }}" {{ (isset($comment) && $comment->post_id == $post->id) ? 'selected' : '' }}>{{ $post->title }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit">Save</button>
        <a href="{{ route('comments.index') }}">Cancel</a>
    </form>
@endsection
