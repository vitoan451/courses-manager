@extends('layouts.master')

@section('content')

<h2>Bài học của: {{ $course->name }}</h2>

<form action="{{ url('lessons') }}" method="POST">
    @csrf

    <input type="hidden" name="course_id" value="{{ $course->id }}">

    <input type="text" name="title" placeholder="Tiêu đề" class="form-control mb-2">

    <textarea name="content" class="form-control mb-2"></textarea>

    <input type="text" name="video_url" placeholder="Video URL" class="form-control mb-2">

    <input type="number" name="order" placeholder="Thứ tự" class="form-control mb-2">

    <button class="btn btn-success">Thêm bài học</button>
</form>

<hr>

<table class="table">
    <tr>
        <th>Tiêu đề</th>
        <th>Thứ tự</th>
        <th>Action</th>
    </tr>

    @foreach($lessons as $lesson)
    <tr>
        <td>{{ $lesson->title }}</td>
        <td>{{ $lesson->order }}</td>
        <td>
            <form action="{{ url('lessons/'.$lesson->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Xóa</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection