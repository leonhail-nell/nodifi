<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ConnectorType extends Model
{
    public const NOW_FINANCE = 'connector-now-finance';

    public const PLENTI_ASSET = 'connector-plenti-asset';

    public const PLENTI_PERSONAL = 'connector-plenti-personal';

    public const SOCIETY_ONE = 'connector-society-one';

    protected $fillable = [
        'description',
        'lender_quote_algorithm_slug',
        'name',
        'slug',
    ];

    protected $casts = [
        'id' => 'integer',
        'active' => 'boolean',
        'description' => 'string',
        'name' => 'string',
        'slug' => 'string',
    ];

    /**
     * @param \App\Models\Application\LenderQuoteAlgorithm|string $lenderQuoteAlgorithm
     */
    public static function forLenderQuoteAlgorithm($lenderQuoteAlgorithm): ?self
    {
        $lenderQuoteAlgorithm = $lenderQuoteAlgorithm instanceof LenderQuoteAlgorithm
            ? $lenderQuoteAlgorithm
            : LenderQuoteAlgorithm::make(['slug' => $lenderQuoteAlgorithm]);

        return static::firstWhere('lender_quote_algorithm_slug', $lenderQuoteAlgorithm->slug);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }
}
