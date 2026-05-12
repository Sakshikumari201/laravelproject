<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\Auditable;

class Hearing extends Model
{
    /** @use HasFactory<\Database\Factories\HearingFactory> */
    use HasFactory, Auditable;

    protected $fillable = [
        'case_id',
        'hearing_date',
        'start_time',
        'end_time',
        'hearing_type',
        'meeting_link',
        'notes',
        'status',
    ];

    public function case()
    {
        return $this->belongsTo(CourtCase::class, 'case_id');
    }
}
