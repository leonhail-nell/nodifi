<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use App\Nodifi\BrokerBible\Enums\ApplicantType;
use App\Nodifi\BrokerBible\Enums\Category;
use App\Nodifi\BrokerBible\Enums\Industry;
use App\Nodifi\BrokerBible\Enums\LoanType;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

class LenderFacet extends Model
{
    use HasFactory;

    public const APPLICANT_COMMERCIAL = 'Commercial';

    public const APPLICANT_CONSUMER = 'Consumer';

    /** @var string[] */
    public const APPENDIX_TYPES = [
        'Low Doc',
        'No Doc',
        'Other Income',
    ];

    /**
     * @return BelongsTo<Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function scopeExcludeAppendices(Builder $query): void
    {
        $query
            ->whereNull('loan_type')
            ->orWhereNotIn('loan_type', self::APPENDIX_TYPES);
    }

    /**
     * @param  array|string  $appendices
     */
    public function scopeForAppendices(Builder $query, $appendices): void
    {
        $query
            ->whereIn('loan_type', array_filter(
                Arr::wrap($appendices),
                fn ($appendix) => in_array($appendix, self::APPENDIX_TYPES)
            ));
    }

    public function scopeForClassification(Builder $query, array|string $classifications): void
    {
        $query
            ->whereIn('classification', array_filter(
                Arr::wrap($classifications),
                fn ($appendix) => in_array($appendix, Category::values())
            ));
    }

    public function scopeForIndustry(Builder $query, array|string $industries): void
    {
        $query
            ->whereIn('industry', array_filter(
                Arr::wrap($industries),
                fn ($appendix) => in_array($appendix, Industry::values())
            ));
    }

    public function scopeForApplicantType(Builder $query, array|string $applicantTypes): void
    {
        $query
            ->whereIn('applicant_type', array_filter(
                Arr::wrap($applicantTypes),
                fn ($appendix) => in_array($appendix, ApplicantType::values())
            ));
    }

    public function scopeForLoanType(Builder $query, array|string $loanTypes): void
    {
        $query
            ->whereIn('loan_type', array_filter(
                Arr::wrap($loanTypes),
                fn ($appendix) => in_array($appendix, LoanType::values())
            ));
    }

    public function isCommercial(): bool
    {
        return $this->applicant_type === static::APPLICANT_COMMERCIAL;
    }

    public function isConsumer(): bool
    {
        return $this->applicant_type === static::APPLICANT_CONSUMER;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'classification' => Category::class,
            'industry' => Industry::class,
        ];
    }
}
