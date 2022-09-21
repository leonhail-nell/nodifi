<?php

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

class LenderFacet extends Model
{
    /** @var string[] */
    public const APPENDIX_TYPES = [
        'Low Doc',
        'No Doc',
        'Other Income',
    ];

    protected $connection = 'central';

    protected $guarded = [];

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
}
