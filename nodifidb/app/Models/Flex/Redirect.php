<?php

namespace App\Models\Flex;

class Redirect extends FlexModel
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = '{prefix}redirects';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    protected $casts = [
        'id'                     => 'integer',
        'flow_id'                => 'integer',
        'on_complete_flow'       => 'string',
        'on_request_completed_flow' => 'string',
        'created_at'             => 'datetime',
        'updated_at'             => 'datetime',
        'on_event_flow'          => 'array',
    ];

    protected const FOREIGN_KEY_NAME = 'redirect_id';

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

    public function flow()
    {
        return $this->belongsTo("$this->modelPath\Flow");
    }
}
