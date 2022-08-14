<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Lender extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'logo',
    ];

    protected $table = 'lenders';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lender_id';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'          => 'integer',
        'name'        => 'string',
        'slug'        => 'string',
        'logo'        => 'string',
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

    public function lenderQuoteAlgorithms()
    {
        return $this->hasMany('\App\Models\Application\LenderQuoteAlgorithm');
    }

    public function lenderSubmissions()
    {
        return $this->hasMany('\App\Models\Application\LenderSubmission');
    }

    public function scopeSlug($query, $slug)
    {
        return $query->firstWhere('slug', $slug);
    }
}
