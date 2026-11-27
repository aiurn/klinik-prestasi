<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brainstorming extends Model
{
    use SoftDeletes;

    protected $table = "brainstormings";
    protected $primaryKey = 'mentoring_request_id';

    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'mentoring_request_id',
        'topics',
    ];
}
