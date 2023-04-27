<?php

namespace App\Models\Application;

use App\Box\Box as BoxApi;
use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Box extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'box_id';

    // default `type`
    public $type = 'boxes';

    // base `route`
    public $baseRoute = 'boxes';

    protected $fillable = [
        'folder',
        'iframe_url',
        'folder',
        'b2c_folder',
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
        'id' => 'integer',
        'application_id' => 'string',
        'folder' => 'integer',
        'b2c_folder' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * Return validations attached.
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public static function foreignKeyName()
    {
        return Box::FOREIGN_KEY_NAME;
    }

    public function token(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => app(BoxApi::class)->token()
        );
    }
}
