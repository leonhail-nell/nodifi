<?php

namespace App\Models\Application;

use App\Models\Flex\Flow;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Field extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'field_id';

    public $incrementing = false;

    protected $keyType = 'string';

    // No mass assignment.
    protected $fillable = [
        'resource',
        'name',
        'label',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'resource' => 'string',
        'name' => 'string',
        'label' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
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
            'validations' => null,
            'validationRules' => 'validation-rules',
            'flows' => null,
        ];
    }

    public function validations(): HasMany
    {
        return $this->hasMany(Validation::class);
    }

    public function validationRules(): HasMany
    {
        return $this->hasMany(ValidationRule::class);
    }

    public function flows(): BelongsToMany
    {
        return $this->belongsToMany(Flow::class, 'field_flx1_flow');
    }
}
