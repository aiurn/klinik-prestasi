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
}
