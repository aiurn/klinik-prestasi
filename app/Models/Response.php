<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Response extends Model
{
    use SoftDeletes;

    protected $table = "responses";
    protected $primaryKey = 'response_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'post_id',
        'role_requirement_id',
        'profile_id',
        'response_date',
        'status',
    ];

    public function profile()
    {
        return $this->belongsTo(Profile::class, 'profile_id', 'profile_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    public function roleRequirement()
    {
        return $this->belongsTo(RoleRequirement::class, 'role_requirement_id', 'role_requirement_id');
    }
}
