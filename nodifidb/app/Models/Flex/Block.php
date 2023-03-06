<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Block extends FlexModel
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'block_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}blocks';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'step_id', 'omponent_id', 'space_id',  */'order'];

    protected $casts = [
        'id' => 'integer',
        'step_id' => 'integer',
        'component_id' => 'integer',
        'space_id' => 'integer',
        'order' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Block::FOREIGN_KEY_NAME;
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
            'settings' => null,
            'step' => null,
            'component' => null,
            'space' => null,
            'subscriptions' => null,
            'listeners' => null,
        ];
    }

    public function settings()
    {
        return $this->hasMany(Setting::class);
    }

    public function step()
    {
        return $this->belongsTo(Step::class);
    }

    public function component()
    {
        return $this->belongsTo(Component::class);
    }

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function subscriptions()
    {
        return $this->belongsToMany(Subscription::class, vsprintf('%s_%s', [
            $this->prefix('block'),
            $this->prefix('subscription'),
        ]));
    }

    public function listeners()
    {
        return $this->morphMany(Listener::class, 'listenerable');
    }
}
