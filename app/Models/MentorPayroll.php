<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MentorPayroll extends Model
{
    protected $fillable = [
        'slip_code',
        'mentor_id',
        'period_label',
        'total_sessions',
        'rate_per_session',
        'base_amount',
        'bonus_amount',
        'deduction_amount',
        'net_amount',
        'bank_name',
        'account_number',
        'account_holder',
        'status',
        'disbursed_at',
        'disbursement_reference',
        'disbursed_by',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'disbursed_at' => 'datetime',
        ];
    }

    public function mentor(): BelongsTo
    {
        return $this->belongsTo(Mentor::class);
    }

    public function disburser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disbursed_by');
    }
}