<?php

namespace App\Models\Application;

use App\Enums\LenderFeature;
use App\Enums\LenderSlug;
use App\Lodata\LodataReadonly;
use App\Models\Application\Concerns\SupportsFeatures;
use App\Models\Model;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string|null $slug
 * @property-read string[] $features
 */
#[
    LodataIdentifier('Lenders'),
    LodataTypeIdentifier('Lender'),
    LodataInt64(name: 'id', key: true, computed: true),
    LodataString(name: 'name', source: 'name'),
    LodataString(name: 'slug', source: 'slug'),
]
class Lender extends Model implements LodataReadonly
{
    use HasFactory;
    use SupportsFeatures;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_id';

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'features',
        'active',
    ];

    protected $table = 'lenders';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'address_id' => 'string',
        'name' => 'string',
        'slug' => 'string',
        'logo' => 'string',
        'features' => 'integer',
        'active' => 'boolean',
    ];

    public static function fromQuoteAlgorithmSlug(string $slug): ?self
    {
        return static::query()
            ->whereHas('lenderQuoteAlgorithms', fn ($query) => $query->where('slug', $slug))
            ->first();
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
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
            'lenderQuoteAlgorithms' => 'lender-quote-algorithms',
            'lenderSubmissions' => 'lender-submissions',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function lenderQuoteAlgorithms(): HasMany
    {
        return $this->hasMany(LenderQuoteAlgorithm::class);
    }

    public function lenderSubmissions(): HasMany
    {
        return $this->hasMany(LenderSubmission::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    public function scopeSlug($query, $slug)
    {
        return $query->firstWhere('slug', $slug);
    }

    public function scopeForPrivacy(Builder $query): void
    {
        $query
            ->whereNot('website_url', '')
            ->where('active', true)
            ->orderBy('name');
    }

    public function isOtherLender(): bool
    {
        return $this->slug === LenderSlug::Other->value;
    }

    protected function features(): Attribute
    {
        return Attribute::make(
            get: fn ($features) => collect(LenderFeature::cases())
                ->filter(fn (LenderFeature $feature) => ($features & $feature->value) === $feature->value)
                ->map->name
                ->values()
                ->all()
        );
    }
}
