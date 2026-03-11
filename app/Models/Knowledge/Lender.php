<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Date;

class Lender extends Model
{
    use HasFactory;

    public const LATITUDE = 15;

    public const MACQUARIE = 7;

    public const PEPPER = 4;

    public const PLENTI = 5;

    public const WISR = 6;

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'categories' => 'array',
        'centrelink_only' => 'boolean',
        'applicant_types' => 'array',
        'loan_types' => 'array',
        'show_in_knowledge' => 'boolean',
        'show_in_lender_hub' => 'boolean',
        'active_from' => 'datetime',
        'active_to' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Knowledge\LenderFacet, $this>
     */
    public function facets(): HasMany
    {
        return $this->hasMany(LenderFacet::class)->orderBy('type');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Knowledge\LenderContact, $this>
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(LenderContact::class)->orderBy('type');
    }

    public function isActive(): bool
    {
        if (is_null($this->active_from)) {
            return false;
        }

        if (is_null($this->active_to)) {
            return $this->active_from->isPast();
        }

        return Date::now()->between($this->active_from, $this->active_to);
    }

    public function isInactive(): bool
    {
        return ! $this->isActive();
    }

    public function isMidPrime(): bool
    {
        return Arr::get($this->categories ?? [], 'midprime') === true;
    }

    public function isPrime(): bool
    {
        return Arr::get($this->categories ?? [], 'prime') === true;
    }

    public function isSubPrime(): bool
    {
        return Arr::get($this->categories ?? [], 'subprime') === true;
    }

    public function scopeActive(Builder $query): void
    {
        $query
            ->whereNotNull('active_from')
            ->where(function (Builder $query) {
                $query
                    ->where(function (Builder $query) {
                        $query
                            ->where('active_from', '<', Date::now())
                            ->whereNull('active_to');
                    })
                    ->orWhere(function (Builder $query) {
                        $query->whereRaw('? between `active_from` and `active_to`', [Date::now()]);
                    });
            });
    }

    public function scopeFilterFor(Builder $query, ?string $for = null): void
    {
        $query
            ->when($for === 'knowledge', fn ($query) => $query->where('show_in_knowledge', true))
            ->when($for === 'lender_hub', fn ($query) => $query->where('show_in_lender_hub', true))
            ->when(
                is_null($for),
                fn ($query) => $query->where('show_in_knowledge', true)->orWhere('show_in_lender_hub', true),
            );
    }

    public function scopeForAppendices(Builder $query, ?string $appendix = null): void
    {
        $appendix = $this->mapAppendix($appendix);

        $query
            ->when(
                $appendix,
                fn ($query) => $query->whereHas('facets', fn ($query) => $query->forAppendices($appendix)),
                function ($query) {
                    $query
                        ->whereDoesntHave('facets')
                        ->orWhereHas('facets', fn ($query) => $query->excludeAppendices());
                })
            ->with([
                'facets' => function ($query) use ($appendix) {
                    $query
                        ->when(
                            $appendix,
                            fn ($query) => $query->forAppendices($appendix),
                            fn ($query) => $query->excludeAppendices()
                        )
                        ->orderBy('type');
                },
            ]);
    }

    public function scopeForClassification(Builder $query, array|string|null $classifications = null): void
    {
        $classifications = Arr::wrap($classifications);

        $query
            ->when($classifications)
            ->withWhereHas('facets', function ($query) use ($classifications) {
                $query->forClassification($classifications);
            });
    }

    public function scopeForIndustry(Builder $query, array|string|null $industries = null): void
    {
        $industries = Arr::wrap($industries);

        $query
            ->when($industries)
            ->withWhereHas('facets', function ($query) use ($industries) {
                $query->forIndustry($industries);
            });
    }

    public function scopeForApplicantType(Builder $query, array|string|null $applicantTypes = null): void
    {
        $applicantTypes = Arr::wrap($applicantTypes);

        $query
            ->when($applicantTypes)
            ->withWhereHas('facets', function ($query) use ($applicantTypes) {
                $query->forApplicantType($applicantTypes);
            });
    }

    public function scopeForLoanType(Builder $query, array|string|null $loanTypes = null): void
    {
        $loanTypes = Arr::wrap($loanTypes);

        $query
            ->when($loanTypes)
            ->withWhereHas('facets', function ($query) use ($loanTypes) {
                $query->forLoanType($loanTypes);
            });
    }

    private function mapAppendix(?string $appendix): ?string
    {
        return [
            'other-income' => 'Other Income',
            'low-doc' => 'Low Doc',
            'no-doc' => 'No Doc',
        ][$appendix] ?? null;
    }
}
