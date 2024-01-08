<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MappingResult extends Model
{
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'mapping_result_id';

    protected $fillable = [
        'output',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'mapping_id' => 'string',
        'output' => 'string',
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
            'application' => null,
            'mappings' => null,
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

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function mapping(): BelongsTo
    {
        return $this->belongsTo(Mapping::class);
    }
}
