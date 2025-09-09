<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Software extends Model
{
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'software_id';

    public $timestamps = false;

    /** @var list<string> */
    protected $fillable = [
        'name',
        'description',
    ];

    protected $table = 'softwares';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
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
            'mappings' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\Mapping, $this>
     */
    public function mappings(): HasMany
    {
        return $this->hasMany(Mapping::class);
    }
}
