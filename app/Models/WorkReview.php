<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class WorkReview extends Model
{
    use SoftDeletes;

    protected $table = "work_reviews";
    protected $primaryKey = 'mentoring_request_id';

    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'work_link',
    ];
}
