<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'tag_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_tags';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'step_id', 'omponent_id', 'space_id', */ 'name', 'order'];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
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
            'flows' => null,
        ];
    }

    public function flows(): BelongsToMany
    {
        return $this->belongsToMany(Flow::class, vsprintf('%s_%s', [
            'flx1_flows',
            'flx1_tags',
        ]));
    }
}
