@extends('layouts.app')

@section('title', isset($task) ? 'ویرایش وظیفه' : 'ایجاد وظیفه جدید')

@section('content')
    <form action="{{ isset($task) ? route('tasks.update', $task->id) : route('tasks.store') }}" method="POST">
        @csrf
        @if(isset($task))
            @method('PUT')
        @endif

        <div>
            <label>عنوان:</label>
            <input type="text" name="title" value="{{ $task->title ?? '' }}" required>
        </div>
        <br>

        <div>
            <label>توضیحات:</label>
            <textarea name="description" rows="3">{{ $task->description ?? '' }}</textarea>
        </div>
        <br>

        <div>
            <label>انجام شده:</label>
            <input type="checkbox" name="is_completed" {{ isset($task) && $task->is_completed ? 'checked' : '' }}>
        </div>
        <br>

        <button type="submit" class="btn-primary">{{ isset($task) ? 'ویرایش' : 'ذخیره' }}</button>
        <a href="{{ route('tasks.index') }}" class="btn-secondary">بازگشت</a>
    </form>
@endsection
