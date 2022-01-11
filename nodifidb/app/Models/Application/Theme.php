<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Theme extends Model
{
    public $incrementing = false;

    // No mass assignment.
    protected $fillable = [];

    // The 'data' field is json data.
    protected $casts = [
        'id'              => 'integer',
        'organisation_id' => 'integer',
        'name'            => 'string',
        'slug'            => 'string',
        'created_at'      => 'datetime',
        'updated_at'      => 'datetime',
    ];

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'active_theme_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'organisation'    => null,
            'groups'    => null,
        ];
    }

    public function organisation()
    {
        return $this->belongsTo('\App\Models\Application\Organisation');
    }

    public function groups()
    {
        return $this->belongsToMany('\App\Models\Application\Group', 'group_theme');
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return Theme::FOREIGN_KEY_NAME;
    }
}
