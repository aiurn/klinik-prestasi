<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use SoftDeletes;

    protected $table = "posts";
    protected $primaryKey = 'post_id';

    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'user_id',
        'competition_id',
        'quota',
        'filled_quota',
        'deadline',
        'post_date',
        'description',
    ];
}
