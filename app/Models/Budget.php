<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budget extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'month', 'year', 'budget_amount', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'month'         => 'integer',
            'year'          => 'integer',
            'budget_amount' => 'decimal:2',
        ];
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    /** Total money already spent against this budget. */
    public function getSpentAmountAttribute(): float
    {
        // Use the loaded relation sum if present to avoid an extra query.
        if ($this->relationLoaded('expenses')) {
            return (float) $this->expenses->sum('amount');
        }

        return (float) $this->expenses()->sum('amount');
    }

    /** Money still available in the budget (never negative-locked, can be < 0 if overspent). */
    public function getRemainingAmountAttribute(): float
    {
        return round((float) $this->budget_amount - $this->spent_amount, 2);
    }

    /** Percentage of budget consumed (0–100+, capped only for display purposes). */
    public function getUtilizationPercentageAttribute(): float
    {
        if ((float) $this->budget_amount <= 0) {
            return 0.0;
        }

        return round(($this->spent_amount / (float) $this->budget_amount) * 100, 2);
    }

    public function getPeriodLabelAttribute(): string
    {
        return \Carbon\Carbon::createFromDate($this->year, $this->month, 1)->format('F Y');
    }

    public function scopeForPeriod(Builder $query, int $month, int $year): Builder
    {
        return $query->where('month', $month)->where('year', $year);
    }
}
