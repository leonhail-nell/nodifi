<?php

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Theme extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'active_theme_id';

    public $incrementing = false;

    // No mass assignment.
    protected $fillable = [];

    // The 'data' field is json data.
    protected $casts = [
        'id' => 'integer',
        'organisation_id' => 'integer',
        'name' => 'string',
        'slug' => 'string',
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
            'organisation' => null,
            'groups' => null,
        ];
    }

    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_theme');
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
