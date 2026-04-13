<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Table('flx1_methods')]
class Method extends Model
{
    protected const FOREIGN_KEY_NAME = 'method_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'arguments',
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
     * @return BelongsTo<MethodType, $this>
     */
    public function methodType(): BelongsTo
    {
        return $this->belongsTo(MethodType::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'methodable_id' => 'integer',
            'methodable_type' => 'string',
            'method_type_id' => 'integer',
            'arguments' => 'object',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
