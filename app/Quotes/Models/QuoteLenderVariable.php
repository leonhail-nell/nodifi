<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteLenderVariable extends Model
{
    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Quotes\Models\QuoteLender, $this>
     */
    public function quoteLender(): BelongsTo
    {
        return $this->belongsTo(QuoteLender::class);
    }
}
