<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mapping extends Model
{
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'mapping_id';

    /** @var list<string> */
    protected $fillable = [
        'method',
        'description',
    ];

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
            'software' => null,
            'mappingResults' => 'mapping-results',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsTo<Software, $this>
     */
    public function software(): BelongsTo
    {
        return $this->belongsTo(Software::class);
    }

    /**
     * @return HasMany<MappingResult, $this>
     */
    public function mappingResults(): HasMany
    {
        return $this->hasMany(MappingResult::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'software_id' => 'integer',
            'method' => 'string',
            'description' => 'string',
        ];
    }
}
