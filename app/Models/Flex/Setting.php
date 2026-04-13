<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property string $name
 * @property string $value
 * @property string $context
 */
#[Table('flx1_settings')]
class Setting extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'setting_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'value',
        'context',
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

    /**
     * @return BelongsTo<Block, $this>
     */
    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    /**
     * @return MorphMany<Listener, $this>
     */
    public function listeners(): MorphMany
    {
        return $this->morphMany(Listener::class, 'listenerable');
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
            'block_id' => 'integer',
            'name' => 'string',
            'value' => 'string',
            'context' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
