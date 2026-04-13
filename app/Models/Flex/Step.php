<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property string $name
 * @property string $css_class
 * @property string|null $icon
 * @property int $can_bypass
 */
#[Table('flx1_steps')]
class Step extends Model
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'step_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'index',
        'name',
        'css_class',
    ];

    public static function foreignKeyName()
    {
        return Step::FOREIGN_KEY_NAME;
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
            'blocks' => null,
            'flow' => null,
            'layout' => null,
            'statuses' => null,
            'states' => null,
            'listeners' => null,
        ];
    }

    /**
     * @return HasMany<Block, $this>
     */
    public function blocks(): HasMany
    {
        return $this->hasMany(Block::class);
    }

    /**
     * @return BelongsTo<Flow, $this>
     */
    public function flow(): BelongsTo
    {
        return $this->belongsTo(Flow::class);
    }

    /**
     * @return BelongsTo<Layout, $this>
     */
    public function layout(): BelongsTo
    {
        return $this->belongsTo(Layout::class);
    }

    /**
     * @return HasMany<StepStatus, $this>
     */
    public function statuses(): HasMany
    {
        return $this->hasMany(StepStatus::class);
    }

    /**
     * @return HasMany<State, $this>
     */
    public function states(): HasMany
    {
        return $this->hasMany(State::class);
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
            'flow_id' => 'integer',
            'layout_id' => 'integer',
            'index' => 'integer',
            'name' => 'string',
            'css_class' => 'string',
            'can_bypass' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
