<?php

namespace App\Models\Application;

use App\Models\Model;
use App\Nodifi\Enum\Kinds\Reference as ReferenceKind;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Reference extends Model
{
    use HasFactory;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'reference_id';

    // default `type`
    public $type = 'references';

    // base `route`
    public $baseRoute = 'references';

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
        'application_id' => 'integer',
        'kind_id' => 'string',
        'address_id' => 'integer',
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
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function address(): BelongsTo
    {
        return $this->belongsTo(Address::class);
    }

    /**
     * Return kind attached.
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * Return validations attached.
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function parentParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'child_partable');
    }

    public static function foreignKeyName()
    {
        return Reference::FOREIGN_KEY_NAME;
    }

    public function isAccountant(): bool
    {
        return ReferenceKind::tryFrom($this->kind_id)?->equals(ReferenceKind::accountant()) ?: false;
    }

    public function isLandlord(): bool
    {
        return ReferenceKind::tryFrom($this->kind_id)?->equals(ReferenceKind::landlord()) ?: false;
    }
}
