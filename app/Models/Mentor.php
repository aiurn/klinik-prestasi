<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mentor extends Model
{
    use SoftDeletes;

    protected $table = "mentors";
    protected $primaryKey = 'mentor_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'name',
        'phone_number',
        'email',
    ];

    public function mentoringRequests()
    {
        return $this->hasMany(MentoringRequest::class, 'mentor_id', 'mentor_id');
    }
}
