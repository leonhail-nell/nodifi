<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemLenderScaleCriteria extends Model
{
    use HasFactory;

    /**
     * @return BelongsTo<Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @return BelongsTo<HemScaleCategory, $this>
     */
    public function hemScaleCategory(): BelongsTo
    {
        return $this->belongsTo(HemScaleCategory::class);
    }

    protected function casts(): array
    {
        return [
            'lender_id' => 'integer',
            'hem_scale_category_id' => 'integer',
            'criteria' => 'json',
        ];
    }
}
