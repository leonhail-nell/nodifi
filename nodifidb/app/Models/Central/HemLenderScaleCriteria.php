<?php

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemLenderScaleCriteria extends Model
{
    protected $casts = [
        'lender_id' => 'integer',
        'hem_scale_category_id' => 'integer',
        'criteria' => 'json',
    ];

    protected $connection = 'central';

    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function hemScaleCategory(): BelongsTo
    {
        return $this->belongsTo(HemScaleCategory::class);
    }
}
