<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;

class LessonController extends Controller
{
    /**
     * Danh sách bài học theo khóa học
     */
    public function index($course_id)
    {
        // Lấy khóa học (để hiển thị tên)
        $course = Course::findOrFail($course_id);

        // Lấy danh sách bài học
        $lessons = Lesson::where('course_id', $course_id)
            ->orderBy('order')
            ->get();

        return view('lessons.index', compact('course', 'lessons'));
    }

    /**
     * Lưu bài học
     */
    public function store(Request $request)
    {
        // Validate
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title'     => 'required',
            'order'     => 'required|integer|min:1'
        ]);

        // Tạo bài học
        Lesson::create([
    'course_id' => $request->input('course_id'),
    'title'     => $request->input('title'),
    'content'   => $request->input('content'),
    'video_url' => $request->input('video_url'),
    'order'     => $request->input('order'),
]);

        return back()->with('success', 'Thêm bài học thành công');
    }

    /**
     * Xóa bài học
     */
    public function destroy(Lesson $lesson)
    {
        $lesson->delete();

        return back()->with('success', 'Đã xóa bài học');
    }
}