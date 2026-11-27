<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use SoftDeletes;

    protected $table = "team_members";
    protected $primaryKey = 'team_member_id';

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
}
