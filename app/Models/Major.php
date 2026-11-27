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
        'faculty_id',
        'code',
        'name',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'major_id', 'major_id');
    }
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_id', 'faculty_id');
    }
}
