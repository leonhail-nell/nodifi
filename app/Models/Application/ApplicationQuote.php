<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enablement\Quotes\NullQuoteDetails;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

class ApplicationQuote extends Model
{
    use HasFactory;
    use HasSnowflakes;

    /** @var array<string, string> */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'loan_calculator_id' => 'string',
        'lender_comparison_id' => 'string',
        'lender_id' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\QuoteSetting, $this>
     */
    public function lenderComparison(): BelongsTo
    {
        return $this->belongsTo(QuoteSetting::class)->application();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Calculator, $this>
     */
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

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<never, \App\Enablement\Quotes\Contracts\DetailsQuote>
     *
     * @throws \RuntimeException When this quote has neither a lender comparison nor loan calculator attached.
     */
    protected function details(): Attribute
    {
        return Attribute::make(
            get: fn () => match (true) {
                $this->isLenderComparison() => $this->lenderComparison,
                $this->isLoanCalculator() && ! is_null($this->loanCalculator?->input) => $this->loanCalculator->input,
                // We have a loan calculator, but details have not yet been filled
                $this->isLoanCalculator() && is_null($this->loanCalculator?->input) => new NullQuoteDetails(),
                default => throw new RuntimeException('Invalid state. Unable to resolve quote details.'),
            }
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<never, float|null>
     */
    protected function balloonAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->details->BalloonAmount(),
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<never, float|null>
     */
    protected function loanAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->details->loanAmount(),
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<never, int|null>
     */
    protected function loanTerm(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->details->loanTerm(),
        );
    }
}
