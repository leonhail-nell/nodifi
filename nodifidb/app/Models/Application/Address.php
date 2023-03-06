<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Address extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'address_id';

    // default `type`
    public $type = 'addresses';

    // base `route`
    public $baseRoute = 'addresses';

    protected $fillable = [
        'street_number',
        'street_name',
        'street_type',
        'suburb',
        'state',
        'postcode',
        'country',
        'location_id',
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
        'id' => 'integer',
        'street_number' => 'string',
        'street_name' => 'string',
        'street_type' => 'string',
        'suburb' => 'string',
        'state' => 'string',
        'postcode' => 'string',
        'country' => 'string',
        'location_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
            'location' => null,
            'businesses' => null,
            'references' => null,
            'assets' => null,
            'expenses' => null,
            'incomes' => null,
            'occupancies' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo(Application::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function businesses()
    {
        return $this->morphedByMany(Business::class, 'addressable'); // dave note: businesses dont need the pivot data
    }

    public function references()
    {
        return $this->hasMany(Reference::class);
    }

    public function assets()
    {
        return $this->hasMany(Asset::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function incomes()
    {
        return $this->hasMany(Income::class);
    }

    public function occupancies()
    {
        return $this->hasMany(Occupancy::class);
    }

    /**
     * Return validations attached.
     */
    public function validations()
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public static function foreignKeyName()
    {
        return Address::FOREIGN_KEY_NAME;
    }

    public function getStreetAttribute(): string
    {
        return trim(vsprintf('%s %s', [
            $this->street_name,
            $this->street_type,
        ]));
    }

    public function getAddressLine1Attribute(): string
    {
        return sprintf('%s %s %s', $this->street_number, $this->street_name, $this->street_type);
    }
}
