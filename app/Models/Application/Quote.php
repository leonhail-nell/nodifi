<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Quote extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // default `type`
    const TYPE = 'quotes';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'quote_id';

    public static $excludeFromSchemaAttributes = [
        'quoteable_type',
    ];

    /** @var list<string> */
    protected $fillable = [
        'results',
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
            'source' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function source(): MorphTo
    {
        return $this->morphTo('quoteable');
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
            'quoteable_id' => 'string',
            'quoteable_type' => 'integer',
            'results' => 'object',
        ];
    }
}
