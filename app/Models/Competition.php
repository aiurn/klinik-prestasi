<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Competition extends Model
{
    use SoftDeletes;

    protected $table = "competitions";
    protected $primaryKey = 'competition_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'competition_name',
        'year',
        'organizing_institution',
        'cluster',
        'guidebook_link',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class, 'competition_id', 'competition_id');
    }

    public function teams()
    {
        return $this->hasMany(Team::class, 'competition_id', 'competition_id');
    }
}
