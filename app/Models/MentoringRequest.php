<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MentoringRequest extends Model
{
    use SoftDeletes;

    protected $table = "mentoring_requests";
    protected $primaryKey = 'mentoring_request_id';

    public $incrementing = true;
    protected $keyType = 'int';

    // Nilai ini harus sama dengan enum pada migration mentoring_requests.
    public const STATUS_SUBMITTED = 'Diajukan';
    public const STATUS_SEARCHING = 'Sedang dicarikan mentor';
    public const STATUS_CLOSED = 'Closed';

    public const STATUSES = [
        self::STATUS_SUBMITTED,
        self::STATUS_SEARCHING,
        self::STATUS_CLOSED,
    ];

    public const TYPE_BRAINSTORMING = 'Brainstorming';
    public const TYPE_WORK_REVIEW = 'Work Review';

    protected $fillable = [
        'team_id',
        'mentor_id',
        'batch_id',
        'deadline',
        'competition_stage',
        'mentoring_status',
        'notes',
    ];

    public function team()
    {
        return $this->belongsTo(Team::class, 'team_id', 'team_id');
    }

    public function mentor()
    {
        return $this->belongsTo(Mentor::class, 'mentor_id', 'mentor_id');
    }

    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id', 'batch_id');
    }

    public function brainstorming()
    {
        return $this->hasOne(Brainstorming::class, 'mentoring_request_id', 'mentoring_request_id');
    }

    public function workReview()
    {
        return $this->hasOne(WorkReview::class, 'mentoring_request_id', 'mentoring_request_id');
    }

    /**
     * Jenis layanan: Work Review, Brainstorming, atau null bila belum ada.
     * (Relasi workReview / brainstorming sebaiknya sudah di-eager-load.)
     */
    public function getMentoringTypeAttribute(): ?string
    {
        if ($this->workReview) {
            return self::TYPE_WORK_REVIEW;
        }

        if ($this->brainstorming) {
            return self::TYPE_BRAINSTORMING;
        }

        return null;
    }
}
