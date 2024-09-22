<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationQuote extends Model
{
    use HasFactory;

    public function lenderComparison(): BelongsTo
    {
        return $this->belongsTo(QuoteSetting::class)->application();
    }

    public function loanCalculator(): BelongsTo
    {
        return $this->belongsTo(Calculator::class)->amortisationSchedule();
    }

    public function isLenderComparison(): bool
    {
        return ! is_null($this->lender_comparison_id);
    }

    public function isLoanCalculator(): bool
    {
        return ! is_null($this->loan_calculator_id);
    }

    protected function balloonAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => ($amount = match (true) {
                $this->isLenderComparison() => $this->lenderComparison?->balloon_requested,
                $this->isLoanCalculator() => $this->loanCalculator?->input?->balloon?->amount,
                default => null,
            }) ? (float) $amount : null,
        );
    }

    protected function loanAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => ($amount = match (true) {
                $this->isLenderComparison() => $this->lenderComparison?->amount_required,
                $this->isLoanCalculator() => $this->loanCalculator?->input?->purchaseAmount,
                default => null,
            }) ? (float) $amount : null,
        );
    }

    protected function loanTerm(): Attribute
    {
        return Attribute::make(
            get: fn () => ($term = match (true) {
                $this->isLenderComparison() => $this->lenderComparison?->term_requested,
                $this->isLoanCalculator() => $this->loanCalculator?->input?->term,
                default => null,
            }) ? (int) $term : null,
        );
    }
}
