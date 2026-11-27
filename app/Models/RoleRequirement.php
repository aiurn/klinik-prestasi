<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RoleRequirement extends Model
{
    use SoftDeletes;

    protected $table = "role_requirements";
    protected $primaryKey = 'role_requirement_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'post_id',
        'required_role',
        'required_skill',
        'slot_status',
        'portfolio_requirement',
    ];

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'role_requirement_id', 'role_requirement_id');
    }
}
