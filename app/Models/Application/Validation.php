<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Validation extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'validation_id';

    public static $excludeFromSchemaAttributes = [
        'validatable_type',
    ];

    /** @var list<string> */
    protected $fillable = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'field_id' => 'string',
        'validatable_type' => 'string',
        'validatable_id' => 'string',
        'application_id' => 'string',
        'validation_rule_id' => 'string',
        'rule_resource' => 'string',
        'rule_name' => 'string',
        'rule_level' => 'string',
        'status' => 'string',
        'passed' => 'boolean',
        'message' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Validation::FOREIGN_KEY_NAME;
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
            'application' => null,
            'validationRule' => 'validation-rule',
            'field' => null,
            'validatable' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ValidationRule, $this>
     */
    public function validationRule(): BelongsTo
    {
        return $this->belongsTo(ValidationRule::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Field, $this>
     */
    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function validatable(): MorphTo
    {
        return $this->morphTo();
    }
}
