<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faculty extends Model
{
    use SoftDeletes;

    protected $table = "faculties";
    protected $primaryKey = 'faculty_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'code',
        'name',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'faculty_id', 'faculty_id');
    }
    public function majors()
    {
        return $this->hasMany(Major::class, 'faculty_id', 'faculty_id');
    }
}
