<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'cover_image',
        'teacher_name',
        'teacher_title',
        'teacher_avatar',
        'duration',
        'level',
        'price',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'price' => 'decimal:2'
    ];

    /**
     * 关联到课程注册记录
     */
    public function enrollments()
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    /**
     * 获取已注册的用户
     */
    public function enrolledUsers()
    {
        return $this->belongsToMany(User::class, 'course_enrollments')
                    ->withPivot('enrolled_at', 'status', 'notes')
                    ->withTimestamps();
    }

    /**
     * 获取活跃课程
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * 检查用户是否已注册此课程
     */
    public function isEnrolledBy($userId)
    {
        return $this->enrollments()
                    ->where('user_id', $userId)
                    ->where('status', 'active')
                    ->exists();
    }
}
