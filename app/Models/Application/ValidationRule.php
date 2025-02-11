<?php

namespace App\Models\Application;

use App\Models\Flex\Flow;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ValidationRule extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'validation_rule_id';

    public $incrementing = false;

    // No mass assignment.
    protected $fillable = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'field_id' => 'string',
        'resource' => 'string',
        'strict' => 'boolean',
        'level' => 'string',
        'name' => 'string',
        'value' => 'string',
        'validator' => 'string',
        'data' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return ValidationRule::FOREIGN_KEY_NAME;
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
            'field' => null,
            'flows' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function validations(): HasMany
    {
        return $this->hasMany(Validation::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function flows(): BelongsToMany
    {
        return $this->belongsToMany(Flow::class, 'flx1_flow_validation_rule');
    }

    public function isLaravel(): bool
    {
        return $this->validator === 'Laravel';
    }

    public function isRule(): bool
    {
        return $this->validator === 'Rule';
    }

    public function getValidationFieldNameAttribute(): ?string
    {
        return str_replace('_', '-', $this->field->name ?? null);
    }

    public function scopeStrictRules($query, $resourceType)
    {
        $query
            ->with('field')
            ->where([
                'resource' => $resourceType,
                'strict' => 1,
                'active' => 1,
            ]);
    }
}
