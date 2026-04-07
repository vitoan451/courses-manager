<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Http\Requests\CourseRequest;

class CourseController extends Controller
{
    /**
     * Danh sách khóa học
     */
    public function index()
    {
        $courses = Course::with('lessons','enrollments')
            ->withCount('lessons')
            ->paginate(5);

        return view('courses.index', compact('courses'));
    }

    /**
     * Form thêm
     */
    public function create()
    {
        return view('courses.create');
    }

    /**
     * Lưu khóa học
     */
    public function store(CourseRequest $request)
    {
        $data = $request->validated();

        $data['slug'] = Str::slug($data['name']);

        // upload ảnh
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('courses','public');
        }

        Course::create($data);

        return redirect()->route('courses.index')
            ->with('success','Thêm khóa học thành công');
    }

    /**
     * Chi tiết
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }

    /**
     * Form sửa
     */
    public function edit(Course $course)
    {
        return view('courses.edit', compact('course'));
    }

    /**
     * Update
     */
    public function update(CourseRequest $request, Course $course)
    {
        $data = $request->validated();

        // upload ảnh mới
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('courses','public');
        }

        $course->update($data);

        return redirect()->route('courses.index')
            ->with('success','Cập nhật thành công');
    }

    /**
     * Soft delete
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return back()->with('success','Đã xóa (soft delete)');
    }

    /**
     * Danh sách đã xóa
     */
    public function trash()
    {
        $courses = Course::onlyTrashed()->paginate(5);

        return view('courses.trash', compact('courses'));
    }

    /**
     * Khôi phục
     */
    public function restore($id)
    {
        Course::withTrashed()->findOrFail($id)->restore();

        return back()->with('success','Khôi phục thành công');
    }

    /**
     * Xóa vĩnh viễn
     */
    public function forceDelete($id)
    {
        Course::withTrashed()->findOrFail($id)->forceDelete();

        return back()->with('success','Xóa vĩnh viễn');
    }
}