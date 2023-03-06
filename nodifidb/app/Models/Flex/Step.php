<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Step extends FlexModel
{
    use HasFactory;

    protected const FOREIGN_KEY_NAME = 'step_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}steps';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [/* 'flow_id', 'layout_id',  */'index', 'name', 'css_class'];

    protected $casts = [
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

    public function blocks()
    {
        return $this->hasMany(Block::class);
    }

    public function flow()
    {
        return $this->belongsTo(Flow::class);
    }

    public function layout()
    {
        return $this->belongsTo(Layout::class);
    }

    public function statuses()
    {
        return $this->hasMany(StepStatus::class);
    }

    public function states()
    {
        return $this->hasMany(State::class);
    }

    public function listeners()
    {
        return $this->morphMany(Listener::class, 'listenerable');
    }
}
