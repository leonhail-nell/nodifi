<?php

namespace App\Models\Application;

use App\Box\Box as BoxApi;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Box extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'box_id';

    // default `type`
    public $type = 'boxes';

    // base `route`
    public $baseRoute = 'boxes';

    /** @var list<string> */
    protected $fillable = [
        'folder',
        'iframe_url',
        'folder',
        'b2c_folder',
    ];

    public static function foreignKeyName()
    {
        return Box::FOREIGN_KEY_NAME;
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
            'validations' => null,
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
     * Return validations attached.
     *
     * @return MorphMany<Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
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
            'folder' => 'integer',
            'b2c_folder' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function token(): Attribute
    {
        return Attribute::make(
            get: fn ($value, $attributes) => app(BoxApi::class)->token()
        );
    }
}
