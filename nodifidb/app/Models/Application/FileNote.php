<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class FileNote extends Model
{
    protected $fillable = [
        'sf_comment_body',
        'sf_file_note',
        'sf_lead',
        'sf_opportunity',
        'sf_is_published',
        'sf_created_date',
        'sf_last_modified_date',
        'sf_created_by',
        'sf_creator_name',
        'sf_last_modified_by',
        'sf_last_modified_by_name',
    ];

    /**
     * Primary key type.
     *
     * @var string
     */
    protected $keyType = 'bigInteger';

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                       => 'integer',
        'application_id'           => 'integer',
        'sf_comment_body'          => 'string',
        'sf_file_note'             => 'string',
        'sf_lead'                  => 'string',
        'sf_opportunity'           => 'string',
        'sf_is_published'          => 'integer ',
        'sf_created_date'          => 'datetime',
        'sf_last_modified_date'    => 'datetime',
        'sf_created_by'            => 'string',
        'sf_creator_name'          => 'string',
        'sf_last_modified_by'      => 'string',
        'sf_last_modified_by_name' => 'string',
        'created_at'               => 'datetime',
        'updated_at'               => 'datetime',
    ];

    // default `type`
    public $type = 'messages';
    // base `route`
    public $baseRoute = 'messages';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'message_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'applications' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application()
    {
        return $this->belongsTo('\App\Models\Application\Application');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }
}
