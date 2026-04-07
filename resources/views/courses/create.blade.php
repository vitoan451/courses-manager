@extends('layouts.master')

@section('content')

<h2>Thêm khóa học</h2>

<form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <input type="text" name="name" placeholder="Tên" class="form-control mb-2">

    <input type="number" name="price" placeholder="Giá" class="form-control mb-2">

    <textarea name="description" class="form-control mb-2" placeholder="Mô tả"></textarea>

    <input type="file" name="image" class="form-control mb-2">

    <select name="status" class="form-control mb-2">
        <option value="draft">Draft</option>
        <option value="published">Published</option>
    </select>

    <button class="btn btn-success">Lưu</button>
</form>

@endsection