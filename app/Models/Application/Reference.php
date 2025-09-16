<?php

namespace App\Models\Application;

use App\Enums\YesNo;
use App\Models\Model;
use App\Nodifi\Enum\Kinds\Reference as ReferenceKind;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * @property-read string $display_name
 */
class Reference extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'reference_id';

    // default `type`
    public $type = 'references';

    // base `route`
    public $baseRoute = 'references';

    /** @var list<string> */
    protected $fillable = [
        'kind_id',
        'name',
        'business_name',
        'email',
        'is_business',
        'phone',
        'date',
        'relationship',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'kind_id' => 'string',
        'address_id' => 'string',
        'name' => 'string',
        'business_name' => 'string',
        'email' => 'string',
        'is_business' => 'string',
        'phone' => 'string',
        'date' => 'datetime:Y-m-d',
        'relationship' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function foreignKeyName()
    {
        return Reference::FOREIGN_KEY_NAME;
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
            // ! [FLEX1-569]
            // 'parentLoans'  => 'parent-loans',
            'address' => null,
            'kind' => null,
            'validations' => null,
            'parentParts' => 'parent-parts',
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * Return Application attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Address, $this>
     */
    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Return kind attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * Return validations attached.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Part, $this>
     */
    public function parentParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'child_partable');
    }

    public function isAccountant(): bool
    {
        return ReferenceKind::tryFrom($this->kind_id)?->equals(ReferenceKind::accountant()) ?: false;
    }

    public function isLandlord(): bool
    {
        return ReferenceKind::tryFrom($this->kind_id)?->equals(ReferenceKind::landlord()) ?: false;
    }

    public function displayName(): Attribute
    {
        return Attribute::get(fn () => trim(match (true) {
            YesNo::tryFromNull($this->is_business)?->toBoolean() && filled($this->business_name) => $this->business_name,
            (! YesNo::tryFromNull($this->is_business)?->toBoolean()) && filled($this->name) => $this->name,
            default => "Reference {$this->getKey()}",
        }));
    }
}
