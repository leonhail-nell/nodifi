<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Location extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'location_id';

    // default `type`
    public $type = 'locations';

    // base `route`
    public $baseRoute = 'locations';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'postcode',
        'locality',
        'state_abr',
        'country',
    ];

    public static function foreignKeyName()
    {
        return Location::FOREIGN_KEY_NAME;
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
        ];
    }

    public function getCasts()
    {
        return $this->casts;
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
            'name' => 'string',
            'postcode' => 'string',
            'locality' => 'string',
            'state_abr' => 'string',
            'country' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
