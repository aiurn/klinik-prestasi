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
}
