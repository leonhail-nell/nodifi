<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Software extends Model
{
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'software_id';

    public $timestamps = false;

    protected $fillable = [
        'name',
        'description',
    ];

    protected $table = 'softwares';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id' => 'string',
        'name' => 'string',
        'description' => 'string',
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

    public function mappings(): HasMany
    {
        return $this->hasMany(Mapping::class);
    }
}
