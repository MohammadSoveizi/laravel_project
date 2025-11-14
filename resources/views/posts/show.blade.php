@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $post->title }}</h1>
    <p><strong>Author:</strong> {{ optional($post->user)->name }}</p>
    <p>{{ $post->content }}</p>
    <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-warning">Edit</a>
</div>
@endsection
