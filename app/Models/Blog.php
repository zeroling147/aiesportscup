<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Blog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'image',
        'status',
        'descriptions',
        'tags',
        'meta'
    ];

    protected $casts = [
        'status' => 'boolean',
        'meta' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBlogs($offset, $limit, $search_string = null)
    {
        $query = $this->query();

        if ($search_string) {
            $query->where('title', 'like', '%' . $search_string . '%')
                ->orWhere('descriptions', 'like', '%' . $search_string . '%')
                ->orWhere('tags', 'like', '%' . $search_string . '%');
        }

        $blogs = $query->with('user')
                ->limit($limit)
                ->offset($offset)
                ->orderBy('created_at', 'desc')
                ->get();

        $blogs->transform(function ($blog) {
            $blog->image = getMedia($blog->image);
            return $blog;
        });

        return $blogs;
    }

    public function blogDetails($blog_id)
    {
        $blog = $this->with('user')->where('id', $blog_id)->first();
        if(!empty($blog))
        {
            $blog['image'] = getMedia($blog->image);
            return $blog;
        }
        return null;
    }
} 