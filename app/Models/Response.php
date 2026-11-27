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
        'user_id',
        'response_date',
        'status',
    ];
}
