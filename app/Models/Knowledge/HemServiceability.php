<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use App\Nodifi\Money\Money;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemServiceability extends Model
{
    use HasFactory;

    protected $casts = [
        'lender_id' => 'integer',
        'hem_lender_family_situation_id' => 'integer',
        'hem_lender_scale_criteria_id' => 'integer',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Knowledge\HemLenderFamilySituation, $this>
     */
    public function hemLenderFamilySituation(): BelongsTo
    {
        return $this->belongsTo(HemLenderFamilySituation::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Knowledge\HemLenderScaleCriteria, $this>
     */
    public function hemLenderScaleCriteria(): BelongsTo
    {
        return $this->belongsTo(HemLenderScaleCriteria::class);
    }

    public function getApplicableHemsAttribute(): Money
    {
        return Money::make($this->attributes['applicable_hems']);
    }

    public function getFormattedApplicableHemsAttribute(): string
    {
        return $this->applicableHems->toDollars();
    }

    /**
     * @return class-string<\App\Nodifi\Serviceability\Calculator\Hems\Scales\Lookup>
     */
    public function getHemsScale(): string
    {
        throw_if(
            is_null($type = $this->hemLenderScaleCriteria?->hemScaleCategory?->type),
            'Category is not configured for HEMS scale'
        );

        return $type;
    }
}
