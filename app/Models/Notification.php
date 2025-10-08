<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notification extends Model
{
    use HasFactory,SoftDeletes;
    protected $guarded = [];

    public function compileNotification($notification)
    {
        $userModel = New User;
        $notification['created_at'] = formatUserSpecificTime($notification->created_at);
        $notification['notifier'] =$userModel->getUserInfo($notification->from_user_id);
        return $notification;
    }
}
