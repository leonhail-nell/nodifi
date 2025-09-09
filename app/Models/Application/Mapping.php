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

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'software_id' => 'integer',
        'method' => 'string',
        'description' => 'string',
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
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Software, $this>
     */
    public function software(): BelongsTo
    {
        return $this->belongsTo(Software::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\MappingResult, $this>
     */
    public function mappingResults(): HasMany
    {
        return $this->hasMany(MappingResult::class);
    }
}
