<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $table = "posts";
    protected $primaryKey = 'post_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'profile_id',
        'competition_id',
        'quota',
        'filled_quota',
        'deadline',
        'post_date',
        'description',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id', 'profile_id');
    }

    public function competition()
    {
        return $this->belongsTo(Competition::class, 'competition_id', 'competition_id');
    }

    public function roleRequirements()
    {
        return $this->hasMany(RoleRequirement::class, 'post_id', 'post_id');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'post_id', 'post_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'post_id', 'post_id');
    }

    // public function teamMembers()
    // {
    //     return $this->hasMany(TeamMember::class, 'post_id', 'post_id');
    // }
}
