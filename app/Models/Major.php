<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Major extends Model
{
    use SoftDeletes;

    protected $table = "majors";
    protected $primaryKey = 'major_id';

    public $incrementing = true;
    protected $keyType = 'int';
    
    protected $fillable = [
        'code',
        'name',
    ];
}
