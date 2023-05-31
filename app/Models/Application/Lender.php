<?php

namespace App\Models\Application;

use App\Models\Application\Concerns\SupportsFeatures;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lender extends Model
{
    use HasFactory;
    use SupportsFeatures;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_id';

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'supported_loans',
    ];

    protected $table = 'lenders';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'slug' => 'string',
        'logo' => 'string',
    ];

    public static function fromQuoteAlgorithmSlug(string $slug): ?self
    {
        return static::query()
            ->whereHas('lenderQuoteAlgorithms', fn ($query) => $query->where('slug', $slug))
            ->first();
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

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function lenderQuoteAlgorithms(): HasMany
    {
        return $this->hasMany(LenderQuoteAlgorithm::class);
    }

    public function lenderSubmissions(): HasMany
    {
        return $this->hasMany(LenderSubmission::class);
    }

    public function scopeSlug($query, $slug)
    {
        return $query->firstWhere('slug', $slug);
    }
}
