<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LenderQuoteAlgorithm extends Model
{
    protected $fillable = [
        'slug',
    ];

    protected $table = 'lender_quote_algorithms';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_quote_algorithm_id';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'          => 'integer',
        'lender_id'   => 'integer',
        'slug'        => 'string',
    ];

    /**
     * These are the lender slug prefixes.
     *
     * @var array
     */
    public const SLUG_PREFIXES = [
        'nod-asset-',
        'nod-personal-',
        'api-asset-',
        'api-personal-',
    ];

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'lender' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function lenderSubmissionConnectorType(): BelongsTo
    {
        return $this->belongsTo(ConnectorType::class);
    }

    public function lender()
    {
        return $this->belongsTo('\App\Models\Application\Lender');
    }

    public function scopeSlug($query, $slug)
    {
        return $query->firstWhere('slug', $slug);
    }
}
