<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class SessionNote extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'class_session_id',
        'student_id',
        'mentor_id',
        'materi_dikuasai',
        'area_perbaikan',
        'skor_pemahaman',
        'need_remedial',
        'remedial_note',
    ];

    protected function casts(): array
    {
        return [
            'skor_pemahaman' => 'integer',
            'need_remedial' => 'boolean',
        ];
    }

    // ── Relationships ───────────────────────────────────────

    public function classSession(): BelongsTo
    {
        return $this->belongsTo(ClassSession::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }
}
