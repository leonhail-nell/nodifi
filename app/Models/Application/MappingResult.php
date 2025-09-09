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

    /** @var list<string> */
    protected $fillable = [
        'output',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'mapping_id' => 'string',
        'output' => 'string',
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
            'application' => null,
            'mappings' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Mapping, $this>
     */
    public function mapping(): BelongsTo
    {
        return $this->belongsTo(Mapping::class);
    }
}
