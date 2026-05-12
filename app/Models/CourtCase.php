<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Traits\Auditable;

class CourtCase extends Model
{
    /** @use HasFactory<\Database\Factories\CourtCaseFactory> */
    use HasFactory, Auditable;

    protected $table = 'cases';

    protected $fillable = [
        'case_number',
        'title',
        'type',
        'description',
        'status',
        'judge_id',
        'registered_by',
    ];

    public function judge()
    {
        return $this->belongsTo(User::class, 'judge_id');
    }

    public function registrar()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function hearings()
    {
        return $this->hasMany(Hearing::class, 'case_id');
    }

    public function documents()
    {
        return $this->hasMany(Document::class, 'case_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'case_id');
    }

    public function notices()
    {
        return $this->hasMany(Notice::class, 'case_id');
    }
}
