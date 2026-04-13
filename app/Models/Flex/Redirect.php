<?php

namespace App\Models\Flex;

use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Table('flx1_redirects')]
class Redirect extends Model
{
    protected const FOREIGN_KEY_NAME = 'redirect_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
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
     * @return BelongsTo<Flow, $this>
     */
    public function flow(): BelongsTo
    {
        return $this->belongsTo(Flow::class);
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
            'on_complete_flow' => 'string',
            'on_request_completed_flow' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'on_event_flow' => 'array',
        ];
    }
}
