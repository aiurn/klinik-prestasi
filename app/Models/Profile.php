<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Profile extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = "profiles";
    protected $primaryKey = 'profile_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'user_id',
        'batch_id',
        'faculty_id',
        'major_id',
        'code',
        'name',
        'nim',
        'portfolio',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'batch_id');
    }
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id', 'faculty_id');
    }
    public function major()
    {
        return $this->belongsTo(Major::class, 'major_id', 'major_id');
    }
    public function posts()
    {
        return $this->hasMany(Post::class, 'user_id', 'user_id');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'user_id', 'user_id');
    }
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'profile_id', 'profile_id');
    }
}
