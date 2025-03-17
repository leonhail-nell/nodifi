<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteLenderVariable extends Model
{
    public function quoteLender()
    {
        return $this->belongsTo(QuoteLender::class);
    }
}
