<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CourseEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'user_id',
        'enrolled_at',
        'status',
        'notes'
    ];

    protected $casts = [
        'enrolled_at' => 'datetime'
    ];

    /**
     * 关联到课程
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * 关联到用户
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * 获取活跃的注册记录
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
