<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Models\CourseEnrollment;
use Illuminate\Support\Facades\Auth;

class LearningController extends Controller
{
    /**
     * 显示学习页面
     */
    public function index()
    {
        $courses = Course::where('is_active', true)
                        ->orderBy('sort_order', 'asc')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('learning.index', compact('courses'));
    }

    /**
     * 显示课程详情
     */
    public function show($id)
    {
        $course = Course::findOrFail($id);
        
        // 检查用户是否已登录以及是否已注册此课程
        $isEnrolled = false;
        if (Auth::check()) {
            $isEnrolled = $course->isEnrolledBy(Auth::id());
        }
        
        return view('learning.show', compact('course', 'isEnrolled'));
    }

    /**
     * 用户注册课程
     */
    public function enroll(Request $request, $id)
    {
        // 确保用户已登录
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', '请先登录后再注册课程');
        }

        $course = Course::findOrFail($id);
        $userId = Auth::id();

        // 检查课程是否激活
        if (!$course->is_active) {
            return back()->with('error', '该课程暂时不可注册');
        }

        // 检查用户是否已经注册过此课程
        if ($course->isEnrolledBy($userId)) {
            return back()->with('warning', '您已经注册过此课程了');
        }

        try {
            // 创建课程注册记录
            CourseEnrollment::create([
                'course_id' => $course->id,
                'user_id' => $userId,
                'enrolled_at' => now(),
                'status' => 'active',
                'notes' => $request->input('notes', '')
            ]);

            return back()->with('success', '课程注册成功！您可以在个人中心查看已注册的课程。');
        } catch (\Exception $e) {
            return back()->with('error', '注册失败，请稍后重试');
        }
    }
}
