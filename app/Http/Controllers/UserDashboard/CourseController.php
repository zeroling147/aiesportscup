<?php

namespace App\Http\Controllers\UserDashboard;

use App\Http\Controllers\Controller;
use App\Models\CourseEnrollment;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    /**
     * 显示用户已注册的课程列表
     */
    public function index()
    {
        $user = Auth::user();
        
        // 获取用户已注册的课程（分页）
        $enrollments = CourseEnrollment::with(['course'])
            ->where('user_id', $user->id)
            ->orderBy('enrolled_at', 'desc')
            ->paginate(12);
        
        // 获取统计数据（不分页）
        $allEnrollments = CourseEnrollment::with(['course'])
            ->where('user_id', $user->id)
            ->get();
        
        $stats = [
            'total' => $allEnrollments->count(),
            'active' => $allEnrollments->where('status', 'active')->count(),
            'completed' => $allEnrollments->where('status', 'completed')->count(),
            'total_hours' => $allEnrollments->sum(function($enrollment) {
                return $enrollment->course ? (int)$enrollment->course->duration : 0;
            })
        ];
        
        return view('user_dashboard.courses.index', compact('enrollments', 'stats'));
    }
    
    /**
     * 显示课程详情
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // 检查用户是否已注册此课程
        $enrollment = CourseEnrollment::with(['course'])
            ->where('user_id', $user->id)
            ->where('course_id', $id)
            ->first();
            
        if (!$enrollment) {
            return redirect()->route('dashboard.courses.index')
                ->with('error', '您尚未注册此课程');
        }
        
        return view('user_dashboard.courses.show', compact('enrollment'));
    }
    
    /**
     * 取消课程注册
     */
    public function unenroll($id)
    {
        $user = Auth::user();
        
        $enrollment = CourseEnrollment::where('user_id', $user->id)
            ->where('course_id', $id)
            ->first();
            
        if (!$enrollment) {
            return redirect()->route('dashboard.courses.index')
                ->with('error', '未找到课程注册记录');
        }
        
        $enrollment->delete();
        
        return redirect()->route('dashboard.courses.index')
            ->with('success', '已成功取消课程注册');
    }
}
