<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layout extends FlexModel
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'layout_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}layouts';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    protected $casts = [
        'id' => 'integer',
        'name' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Layout::FOREIGN_KEY_NAME;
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
            'steps' => null,
            'spaces' => null,
        ];
    }

    public function steps(): HasMany
    {
        return $this->hasMany(Step::class);
    }

    public function spaces(): BelongsToMany
    {
        return $this->belongsToMany(Space::class, $this->prefix('layout_space'));
    }
}
