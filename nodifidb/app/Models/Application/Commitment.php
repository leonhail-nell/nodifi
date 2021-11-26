<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Commitment extends Model
{
    protected $fillable = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                       => 'integer',
        'committer_user_id'        => 'integer',
        'application_id'           => 'integer',
        'created_at'               => 'datetime',
        'updated_at'               => 'datetime',
    ];

    static $excludeFromSchemaAttributes = [
        'commitmentable_type'
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'commitment_id';

    const EVENTS = [
        'created'   => 'commitments.created'
    ];

    /*
     * ****************************************
     ! ADD RELATIONSHIPS IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'application'     => null,
            'terms'           => null,
            'people'          => null,
            'businesses'      => null,
            'users'           => null,
            'committeds'      => null,
            'committer'       => null
        ];
    }

    // Relationships

    public function users()
    {
        return $this->morphedByMany('\App\User', 'commitmentable');
    }

    public function businesses()
    {
        return $this->morphedByMany('\App\Models\Application\Business', 'commitmentable');
    }

    public function people()
    {
        return $this->morphedByMany('\App\Models\Application\Person', 'commitmentable');
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }
    public function terms()
    {
        return $this->belongsToMany('\App\Models\Application\Term', 'commitment_term');
    }

     public function committeds()
     {
        $committeds = $this->belongsToMany(SELF::class, 'commitmentables')->withPivot(['commitmentable_type'])->get();
        
        $collectionModel = array();
        
        foreach ($committeds as $commitment) {
            
            $relationship = $commitment->pivot->commitmentable_type;
            $relData = $commitment->{$relationship}()->first();
            
            array_push($collectionModel,$relData);
            
        }   
        
        $collection = new Collection($collectionModel);
        
        return $collection;
        
     }


    public function committer()
    {
        return $this->belongsTo('\App\User', 'committer_user_id', 'id');
    }

    // ---------------------------------------------

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return SELF::FOREIGN_KEY_NAME;
    }
}
