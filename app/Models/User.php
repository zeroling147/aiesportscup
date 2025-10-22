<?php

namespace App\Models;

use App\Models\Portfolio;
use App\Models\UserFollower;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * The attributes that should be fillable for Google OAuth.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'google_id',
        'avatar',
        'email_verified_at',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'password' => 'hashed',
        'visibility' => 'json',
        'email_verified_at' => 'datetime',
    ];


    public function getUserCompleteDetail($userId,$loggedInUserId)
    {
        $user = User::find($userId);
        if(!empty($user))
        {
            $user['cover'] = getMedia($user->cover);
            $user['image'] = getMedia($user->image);
            $user['is_following'] = UserFollower::checkFollowing($userId,$loggedInUserId);
            $user['following_count'] = UserFollower::getfollowingCount($userId);
            $user['follower_count'] = UserFollower::getFollowerCount($userId);

            return $user;
        }
        return null;
    }
    public function getUserInfo($userId,$loggedInUserId=0)
    {
        $user = User::select(['id','username','first_name','last_name','image','user_type'])->where('id',$userId)->first();
        if(!empty($user))
        {
            $usertypes = [
                1 => "Streamer",
                2 => "Caster (Commentator)",
                3 => "Tournament Organizer",
                4 => "Tournament Moderator",
                5 => "Content creator",
                6 => "Influencer",
                7 => "Brand/Company",
                8 => "Gamer",
                9=> 'Coach'
            ];
            $user['cover'] = getMedia($user->cover);
            $user['image'] = getMedia($user->image);
            $user['user_type'] = isset($usertypes[$user->user_type]) ? $usertypes[$user->user_type] : "None";
            $user['is_following'] = UserFollower::checkFollowing($userId,$loggedInUserId);
            $user['following_count'] = UserFollower::getfollowingCount($user->id);
            $user['follower_count'] = UserFollower::getFollowerCount($user->id);

            return $user;
        }
        return null;
    }
    public function searchUser($search,$limit,$offset,$loggedInUserId,$searchtype ='api', )
    {
        $users = [];
        $query = $this->where('username', 'like', '%' . $search . '%')->orWhere('email', 'like', '%' . $search . '%');
        if($searchtype=='api')
        {
            $users = $query->offset($offset)->limit($limit)->get();
        }
        else{
            $users = $query->paginate(10);
        }
        if(!empty($users))
        {
            foreach($users as $user)
            {
                $user['image'] = getMedia($user->image);
                $user['cover'] = getMedia($user->cover);
                $user['is_following'] = UserFollower::checkFollowing($user->id,$loggedInUserId);

            }
        }
        return $users;
    }

    public function getUserCompleteInfo($loggedInUserId,$userId)
    {
        $user = $this->find($userId);
        if(!empty($user))
        {
            $user['image'] = getMedia($user->image);
            $user['cover'] = getMedia($user->cover);
            $user['user_type'] = getuser_type($user->user_type);
            $user['post_count'] =Portfolio::where('user_id',$userId)->count();
            $user['following_count'] =UserFollower::where('follower_id',$userId)->count();
            $user['follower_count'] =UserFollower::where('following_id',$userId)->count();
            $user['is_following'] = UserFollower::checkFollowing($userId,$loggedInUserId);
        }
        return $user;
    }
    public function package()
    {
        return $this->belongsTo(Package::class, 'level');
    }
    
    // Relationships for public profile
    public function portfolios()
    {
        return $this->hasMany(Portfolio::class);
    }
    
    public function teams()
    {
        return $this->hasMany(Team::class, 'captain');
    }
    
    public function teamMemberships()
    {
        return $this->hasMany(TeamMember::class);
    }
    
    public function tournaments()
    {
        return $this->belongsToMany(Tournament::class, 'tournament_users');
    }
    
    public function region()
    {
        return $this->belongsTo(Region::class);
    }
    
   
}
