<?php

namespace App\Models\Central;

use App\Models\Model;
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

    protected $connection = 'central';

    public function hemLenderFamilySituation(): BelongsTo
    {
        return $this->belongsTo(HemLenderFamilySituation::class);
    }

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
        return $this->hemLenderScaleCriteria->hemScaleCategory->type;
    }
}
