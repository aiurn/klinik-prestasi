<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Batch extends Model
{
    use SoftDeletes;

    protected $table = "batches";
    protected $primaryKey = 'batch_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'year',
        'cabinet',
        'schedule_open',
        'schedule_close'
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'batch_id', 'batch_id');
    }

    public function mentoringRequests()
    {
        return $this->hasMany(MentoringRequest::class, 'batch_id', 'batch_id');
    }
}
