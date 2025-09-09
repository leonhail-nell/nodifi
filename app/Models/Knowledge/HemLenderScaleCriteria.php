<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemLenderScaleCriteria extends Model
{
    use HasFactory;

    protected $casts = [
        'lender_id' => 'integer',
        'hem_scale_category_id' => 'integer',
        'criteria' => 'json',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Knowledge\Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Knowledge\HemScaleCategory, $this>
     */
    public function hemScaleCategory(): BelongsTo
    {
        return $this->belongsTo(HemScaleCategory::class);
    }
}
