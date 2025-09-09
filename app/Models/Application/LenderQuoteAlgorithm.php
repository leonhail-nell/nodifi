<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LenderQuoteAlgorithm extends Model
{
    use HasFactory;
    use HasSnowflakes;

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

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_quote_algorithm_id';

    /** @var list<string> */
    protected $fillable = [
        'slug',
    ];

    protected $table = 'lender_quote_algorithms';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'lender_id' => 'string',
        'lender_submission_connector_type_id' => 'string',
        'slug' => 'string',
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function fromLenderSlug(string $slug): Collection
    {
        return static::whereHas('lender', fn ($query) => $query->where('slug', $slug))->get();
    }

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

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ConnectorType, $this>
     */
    public function lenderSubmissionConnectorType(): BelongsTo
    {
        return $this->belongsTo(ConnectorType::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function scopeSlug($query, $slug)
    {
        return $query->firstWhere('slug', $slug);
    }
}
