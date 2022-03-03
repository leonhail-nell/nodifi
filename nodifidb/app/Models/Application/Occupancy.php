<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Occupancy extends Model
{
    public const OCCUPANCY_CURRENT = 'Current';

    public const OCCUPANCY_PREVIOUS = 'Previous';

    protected $fillable = [
        'start_date',
        'end_date',
        'residential_situation',
        'residential_category',
        'occupancy_situation',
        'estimated_term_in_months',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                         => 'integer',
        'start_date'                 => 'datetime:Y-m-d',
        'end_date'                   => 'datetime:Y-m-d',
        'residential_situation'      => 'string',
        'residential_category'       => 'string',
        'occupancy_situation'        => 'string',
        'estimated_term_in_months'   => 'integer',
        'created_at'                 => 'datetime',
        'updated_at'                 => 'datetime',
    ];

    // default `type`
    public $type = 'occupancies';
    // base `route`
    public $baseRoute = 'occupancies';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'occupancy_id';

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
            'address'     => null,
            'validations' => null,
            'person'      => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public function address()
    {
        return $this->belongsTo('\App\Models\Application\Address');
    }

    public function validations()
    {
        return $this->morphMany('\App\Models\Application\Validation', 'validatable');
    }

    public function person()
    {
        return $this->belongsTo('\App\Models\Application\Person');
    }

    public static function foreignKeyName()
    {
        return Occupancy::FOREIGN_KEY_NAME;
    }

    public function isCurrent(): bool
    {
        return $this->occupancy_situation === static::OCCUPANCY_CURRENT;
    }

    public function isPrevious(): bool
    {
        return $this->occupancy_situation === static::OCCUPANCY_PREVIOUS;
    }

    public function scopeCurrent($query): void
    {
        $query->where('occupancy_situation', static::OCCUPANCY_CURRENT);
    }

    public function scopePrevious($query): void
    {
        $query->where('occupancy_situation', static::OCCUPANCY_PREVIOUS);
    }
}
