<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MentoringRequest extends Model
{
    use SoftDeletes;

    protected $table = "mentoring_requests";
    protected $primaryKey = 'mentoring_request_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'team_id',
        'mentor_id',
        'batch_id',
        'deadline',
        'competition_stage',
        'mentoring_status',
        'notes',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id', 'team_id');
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'mentor_id', 'mentor_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'batch_id');
    }

    public function brainstorming()
    {
        return $this->hasOne(Brainstorming::class, 'mentoring_request_id', 'mentoring_request_id');
    }

    public function workReview()
    {
        return $this->hasOne(WorkReview::class, 'mentoring_request_id', 'mentoring_request_id');
    }
}
