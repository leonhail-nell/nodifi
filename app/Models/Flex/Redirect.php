<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Redirect extends Model
{
    protected const FOREIGN_KEY_NAME = 'redirect_id';

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'flx1_redirects';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'flow_id' => 'integer',
        'on_complete_flow' => 'string',
        'on_request_completed_flow' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'on_event_flow' => 'array',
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
            'flow' => null,
        ];
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Flex\Flow, $this>
     */
    public function flow(): BelongsTo
    {
        return $this->belongsTo(Flow::class);
    }
}
