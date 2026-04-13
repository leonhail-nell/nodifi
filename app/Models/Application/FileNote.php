<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FileNote extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'message_id';

    // default `type`
    public $type = 'messages';

    // base `route`
    public $baseRoute = 'messages';

    /** @var list<string> */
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
            'application' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'application_id' => 'string',
            'sf_comment_body' => 'string',
            'sf_file_note' => 'string',
            'sf_lead' => 'string',
            'sf_opportunity' => 'string',
            'sf_is_published' => 'integer',
            'sf_created_date' => 'datetime',
            'sf_last_modified_date' => 'datetime',
            'sf_created_by' => 'string',
            'sf_creator_name' => 'string',
            'sf_last_modified_by' => 'string',
            'sf_last_modified_by_name' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }
}
