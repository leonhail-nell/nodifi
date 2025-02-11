<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Setting extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'setting_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_settings';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'block_id', */ 'name', 'value', 'context'];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'block_id' => 'integer',
        'name' => 'string',
        'value' => 'string',
        'context' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Setting::FOREIGN_KEY_NAME;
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
            'block' => null,
            'listeners' => null,
        ];
    }

    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function listeners(): MorphMany
    {
        return $this->morphMany(Listener::class, 'listenerable');
    }
}
