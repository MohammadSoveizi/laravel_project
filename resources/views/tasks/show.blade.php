@extends('layouts.app')

@section('title', 'نمایش جزئیات وظیفه')

@section('content')
    <p><strong>شناسه:</strong> {{ $task->id }}</p>
    <p><strong>عنوان:</strong> {{ $task->title }}</p>
    <p><strong>توضیحات:</strong> {{ $task->description ?? 'ندارد' }}</p>
    <p><strong>وضعیت:</strong> {{ $task->is_completed ? 'انجام شده' : 'در انتظار انجام' }}</p>

    <a href="{{ route('tasks.index') }}" class="btn-secondary">بازگشت</a>
@endsection
