<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FineSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'max_loan_days',
        'grace_period_days',
        'fine_per_day',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'max_loan_days' => 'integer',
            'grace_period_days' => 'integer',
            'fine_per_day' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return self::query()->where('is_active', true)->latest()->first()
            ?? self::query()->create([
                'max_loan_days' => 7,
                'grace_period_days' => 0,
                'fine_per_day' => 2000,
                'is_active' => true,
            ]);
    }
}
