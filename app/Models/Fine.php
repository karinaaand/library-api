<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fine extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'member_id',
        'overdue_days',
        'grace_period_days',
        'charged_days',
        'fine_per_day',
        'amount',
        'status',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'overdue_days' => 'integer',
            'grace_period_days' => 'integer',
            'charged_days' => 'integer',
            'fine_per_day' => 'decimal:2',
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }
}
