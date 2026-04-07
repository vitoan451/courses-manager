@extends('layouts.master')

@section('content')

<h2>Danh sách khóa học</h2>

<a href="{{ route('courses.create') }}" class="btn btn-primary mb-3">+ Thêm</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Ảnh</th>
            <th>Tên</th>
            <th>Giá</th>
            <th>Trạng thái</th>
            <th>Số bài học</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($courses as $course)
        <tr>
            <td>
                @if($course->image)
                    <img src="{{ asset('storage/'.$course->image) }}" width="80">
                @endif
            </td>

            <td>{{ $course->name }}</td>
            <td>{{ $course->price }}</td>

            <td>
                @include('components.badge',['status'=>$course->status])
            </td>

            <td>{{ $course->lessons_count }}</td>

            <td>
                <a href="{{ route('courses.edit',$course->id) }}" class="btn btn-warning btn-sm">Sửa</a>

                <form action="{{ route('courses.destroy',$course->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $courses->links() }}

@endsection