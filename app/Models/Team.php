<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Team extends Model
{
    use SoftDeletes;

    protected $table = "teams";
    protected $primaryKey = 'team_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'competition_id',
        'post_id'
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class, 'competition_id', 'competition_id');
    }

    public function post()
    {
        return $this->belongsTo(Post::class, 'post_id', 'post_id');
    }

    public function mentoringRequests()
    {
        return $this->hasMany(MentoringRequest::class, 'team_id', 'team_id');
    }
    public function teamMembers()
    {
        return $this->hasMany(TeamMember::class, 'team_id', 'team_id');
    }
}
