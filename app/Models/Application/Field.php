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

    /** @var list<string> */
    protected $fillable = [
        'resource',
        'name',
        'label',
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

    /**
     * @return HasMany<Validation, $this>
     */
    public function validations(): HasMany
    {
        return $this->hasMany(Validation::class);
    }

    /**
     * @return HasMany<ValidationRule, $this>
     */
    public function validationRules(): HasMany
    {
        return $this->hasMany(ValidationRule::class);
    }

    /**
     * @return BelongsToMany<Flow, $this>
     */
    public function flows(): BelongsToMany
    {
        return $this->belongsToMany(Flow::class, 'field_flx1_flow');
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
            'resource' => 'string',
            'name' => 'string',
            'label' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
