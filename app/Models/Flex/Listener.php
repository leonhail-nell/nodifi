<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Listener extends Model
{
    protected const FOREIGN_KEY_NAME = 'listener_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_listeners';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'listenerable_id' => 'integer',
        'listenerable_type' => 'string',
        'event_id' => 'integer',
        'method_id' => 'integer',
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
            'step' => null,
            'method' => null,
            'event' => null,
            'block' => null,
            'setting' => null,
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Event, $this>
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Application\Event::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Step, $this>
     */
    public function step(): BelongsTo
    {
        return $this->belongsTo(Step::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Setting, $this>
     */
    public function setting(): BelongsTo
    {
        return $this->belongsTo(Setting::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Block, $this>
     */
    public function block(): BelongsTo
    {
        return $this->belongsTo(Block::class);
    }

    public function listenerables(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Flex\Method, $this>
     */
    public function method(): MorphMany
    {
        return $this->morphMany(Method::class, 'methodable');
    }
}
