<?php

namespace App\Http\Controllers\Admin;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Yajra\DataTables\DataTables;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    public function index()
    {
        $data['pageTitle'] = 'All Courses';
        return view('admin.courses.index', $data);
    }

    public function list(Request $request)
    {
        $this->authorize('view-courses');
        
        if ($request->ajax()) {
            $courses = Course::query();
            
            return DataTables::of($courses)
                ->addIndexColumn()
                ->editColumn('cover_image', function($course) {
                    if ($course->cover_image) {
                        return '<img src="' . getMedia($course->cover_image) . '" alt="Course Image" height="50" width="50" class="rounded" />';
                    }
                    return '<span class="text-muted">No Image</span>';
                })
                ->editColumn('is_active', function($course) {
                    return $course->is_active 
                        ? '<span class="badge badge-success">Active</span>' 
                        : '<span class="badge badge-danger">Inactive</span>';
                })
                ->addColumn('action', function($course) {
                    $actions = '';
                    
                    if (auth()->user()->can('edit-courses')) {
                        $actions .= '<a href="' . route('admin.courses.edit', $course->id) . '" class="btn btn-sm btn-primary me-1">
                                        <i class="fa fa-edit"></i> Edit
                                    </a>';
                    }
                    
                    if (auth()->user()->can('delete-courses')) {
                        $actions .= '<button type="button" class="btn btn-sm btn-danger" onclick="deleteCourse(' . $course->id . ')">
                                        <i class="fa fa-trash"></i> Delete
                                    </button>';
                    }
                    
                    return $actions;
                })
                ->rawColumns(['cover_image', 'is_active', 'action'])
                ->make(true);
        }
        
        return response()->json(['error' => 'Invalid request'], 400);
    }

    public function create()
    {
        $data['page_title'] = 'Add a new Course';
        return view('admin.courses.create', $data);
    }

    public function store(Request $request)
    {
        $this->authorize('add-course');
        
        $request->validate([
            'title' => 'required|string|max:255',
            'teacher_name' => 'required|string|max:255',
            'teacher_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'teacher_avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration' => 'nullable|string|max:255',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $data = $request->only(['title', 'teacher_name', 'teacher_title', 'description', 'duration', 'level', 'price', 'is_active', 'sort_order']);
        
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = uploadFile($request->file('cover_image'), 'courses');
        }
        
        if ($request->hasFile('teacher_avatar')) {
            $data['teacher_avatar'] = uploadFile($request->file('teacher_avatar'), 'courses/avatars');
        }

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course created successfully.');
    }

    public function edit($id)
    {
        $data['page_title'] = 'Edit Course';
        $data['course'] = Course::find($id);
        
        if (!$data['course']) {
            session()->flash('error', 'Course not found');
            return redirect()->route('admin.courses.index');
        }
        
        return view('admin.courses.edit', $data);
    }

    public function update(Request $request, $id)
    {
        $this->authorize('edit-courses');
        
        $course = Course::findOrFail($id);
        
        $request->validate([
            'title' => 'required|string|max:255',
            'teacher_title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'teacher_avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'duration' => 'nullable|string|max:255',
            'level' => 'nullable|in:beginner,intermediate,advanced',
            'price' => 'nullable|numeric|min:0',
            'is_active' => 'required|boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $data = $request->only(['title', 'teacher_title', 'description', 'duration', 'level', 'price', 'is_active', 'sort_order']);
        
        if ($request->hasFile('cover_image')) {
            // Delete old image if exists
            if ($course->cover_image) {
                deleteFile($course->cover_image);
            }
            $data['cover_image'] = uploadFile($request->file('cover_image'), 'courses');
        }
        
        if ($request->hasFile('teacher_avatar')) {
            // Delete old avatar if exists
            if ($course->teacher_avatar) {
                deleteFile($course->teacher_avatar);
            }
            $data['teacher_avatar'] = uploadFile($request->file('teacher_avatar'), 'courses/avatars');
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', 'Course updated successfully.');
    }

    public function delete($id)
    {
        $course = Course::find($id);
        
        if (!$course) {
            session()->flash('error', 'Course not found');
            return redirect()->route('admin.courses.index');
        }

        $res = Course::where('id', $id)->delete();
        if($res)
        {
            session()->flash('message', 'Course is deleted successfully');
            return redirect()->route('admin.courses.index');
        }
    }

    /**
     * 显示课程注册情况
     */
    public function enrollments()
    {
        $data['pageTitle'] = 'Course Enrollments';
        
        // 获取所有课程及其注册统计
        $courses = Course::withCount([
            'enrollments',
            'enrollments as active_enrollments_count' => function ($query) {
                $query->where('status', 'active');
            },
            'enrollments as completed_enrollments_count' => function ($query) {
                $query->where('status', 'completed');
            },
            'enrollments as cancelled_enrollments_count' => function ($query) {
                $query->where('status', 'cancelled');
            }
        ])->get();
        
        // 总体统计
        $totalEnrollments = CourseEnrollment::count();
        $activeEnrollments = CourseEnrollment::where('status', 'active')->count();
        $completedEnrollments = CourseEnrollment::where('status', 'completed')->count();
        $cancelledEnrollments = CourseEnrollment::where('status', 'cancelled')->count();
        
        $data['courses'] = $courses;
        $data['stats'] = [
            'total' => $totalEnrollments,
            'active' => $activeEnrollments,
            'completed' => $completedEnrollments,
            'cancelled' => $cancelledEnrollments
        ];
        
        return view('admin.courses.enrollments', $data);
    }

    /**
     * 获取课程注册数据
     */
    public function enrollmentsList(Request $request)
    {
        $this->authorize('view-courses');
        
        if ($request->ajax()) {
            $enrollments = CourseEnrollment::with(['course', 'user'])
                ->select(['course_enrollments.*']);
            
            return DataTables::of($enrollments)
                ->addIndexColumn()
                ->addColumn('course_title', function($enrollment) {
                    return $enrollment->course ? $enrollment->course->title : 'N/A';
                })
                ->addColumn('student_name', function($enrollment) {
                    return $enrollment->user ? $enrollment->user->name : 'N/A';
                })
                ->addColumn('student_email', function($enrollment) {
                    return $enrollment->user ? $enrollment->user->email : 'N/A';
                })
                ->editColumn('status', function($enrollment) {
                    $statusClass = '';
                    switch($enrollment->status) {
                        case 'active':
                            $statusClass = 'success';
                            break;
                        case 'completed':
                            $statusClass = 'primary';
                            break;
                        case 'cancelled':
                            $statusClass = 'danger';
                            break;
                        default:
                            $statusClass = 'secondary';
                    }
                    return '<span class="badge badge-' . $statusClass . '">' . ucfirst($enrollment->status) . '</span>';
                })
                ->editColumn('enrolled_at', function($enrollment) {
                    return $enrollment->enrolled_at ? $enrollment->enrolled_at->format('M d, Y g:i A') : 'N/A';
                })
                ->addColumn('notes', function($enrollment) {
                    return $enrollment->notes ? 
                        '<span class="text-truncate" title="' . htmlspecialchars($enrollment->notes) . '">' . 
                        Str::limit($enrollment->notes, 50) . '</span>' : 
                        '<span class="text-muted">No notes</span>';
                })
                ->addColumn('action', function($enrollment) {
                    $actions = '';
                    
                    if (auth()->user()->can('edit-courses')) {
                        $actions .= '<button type="button" class="btn btn-sm btn-info me-1" onclick="viewEnrollmentDetails(' . $enrollment->id . ')">
                                        <i class="fa fa-eye"></i> View
                                    </button>';
                        
                        if ($enrollment->status == 'active') {
                            $actions .= '<button type="button" class="btn btn-sm btn-success me-1" onclick="markAsCompleted(' . $enrollment->id . ')">
                                            <i class="fa fa-check"></i> Complete
                                        </button>';
                        }
                        
                        $actions .= '<button type="button" class="btn btn-sm btn-danger" onclick="cancelEnrollment(' . $enrollment->id . ')">
                                        <i class="fa fa-times"></i> Cancel
                                    </button>';
                    }
                    
                    return $actions;
                })
                ->rawColumns(['status', 'notes', 'action'])
                ->make(true);
        }
        
        return response()->json(['error' => 'Invalid request'], 400);
    }

    /**
     * 获取课程注册详情
     */
    public function enrollmentDetails($id)
    {
        $enrollment = CourseEnrollment::with(['course', 'user'])->findOrFail($id);
        
        return response()->json([
            'enrollment' => $enrollment,
            'course' => $enrollment->course,
            'user' => $enrollment->user
        ]);
    }

    /**
     * 获取特定课程的学生列表
     */
    public function courseStudents($courseId)
    {
        $course = Course::findOrFail($courseId);
        $enrollments = CourseEnrollment::with(['user'])
            ->where('course_id', $courseId)
            ->orderBy('enrolled_at', 'desc')
            ->get();
        
        return response()->json([
            'course' => $course,
            'enrollments' => $enrollments
        ]);
    }

    /**
     * 更新注册状态
     */
    public function updateEnrollmentStatus(Request $request, $id)
    {
        $this->authorize('edit-courses');
        
        $enrollment = CourseEnrollment::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:active,completed,cancelled'
        ]);
        
        $enrollment->update([
            'status' => $request->status
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Enrollment status updated successfully'
        ]);
    }

    /**
     * Show the course students management page
     */
    public function manageStudents($courseId)
    {
        $course = Course::with(['enrollments.user'])->findOrFail($courseId);
        
        return view('admin.courses.manage-students', compact('course'));
    }

    /**
     * Get available users for enrollment (AJAX endpoint)
     */
    public function getAvailableUsers($courseId)
    {
        $course = Course::findOrFail($courseId);
        
        // Get users who are not already enrolled in this course
        $enrolledUserIds = CourseEnrollment::where('course_id', $courseId)
            ->pluck('user_id')
            ->toArray();
            
        $availableUsers = User::whereNotIn('id', $enrolledUserIds)
            ->where('role', '!=', 'admin') // Exclude admin users
            ->select('id', 'name', 'email')
            ->orderBy('name')
            ->get();
            
        return response()->json($availableUsers);
    }

    /**
     * Add a new student to the course
     */
    public function addStudent(Request $request, $courseId)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $course = Course::findOrFail($courseId);
        
        // Check if user is already enrolled
        $existingEnrollment = CourseEnrollment::where('course_id', $courseId)
            ->where('user_id', $request->user_id)
            ->first();
            
        if ($existingEnrollment) {
            return redirect()->back()->with('error', 'User is already enrolled in this course.');
        }

        CourseEnrollment::create([
            'course_id' => $courseId,
            'user_id' => $request->user_id,
            'status' => $request->status,
            'enrolled_at' => now(),
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('message', 'Student added successfully.');
    }

    /**
     * Update student enrollment information
     */
    public function updateStudent(Request $request, $enrollmentId)
    {
        $request->validate([
            'status' => 'required|in:active,completed,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        $enrollment = CourseEnrollment::findOrFail($enrollmentId);
        
        $enrollment->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        return redirect()->back()->with('message', 'Student information updated successfully.');
    }

    /**
     * Remove student from course
     */
    public function removeStudent($enrollmentId)
    {
        $enrollment = CourseEnrollment::findOrFail($enrollmentId);
        $enrollment->delete();

        return redirect()->back()->with('message', 'Student removed from course successfully.');
    }
}