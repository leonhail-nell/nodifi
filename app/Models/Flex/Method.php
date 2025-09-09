<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Method extends Model
{
    protected const FOREIGN_KEY_NAME = 'method_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_methods';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'arguments',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'methodable_id' => 'integer',
        'methodable_type' => 'string',
        'method_type_id' => 'integer',
        'arguments' => 'object',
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
            'methodType' => 'method-type',
        ];
    }

    public function methodable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\MethodType, $this>
     */
    public function methodType(): BelongsTo
    {
        return $this->belongsTo(MethodType::class);
    }
}
