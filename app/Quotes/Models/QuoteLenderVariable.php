<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteLenderVariable extends Model
{
    protected $connection = 'quotes';

    protected $guarded = [];

    public function quoteLender()
    {
        return $this->belongsTo(QuoteLender::class);
    }
}
