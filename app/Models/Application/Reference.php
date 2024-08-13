<?php

namespace App\Models\Application;

use App\Models\Model;
use App\Nodifi\Enum\Kinds\Reference as ReferenceKind;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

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
     * The attributes that should be cast to native types.
     *
     * @var array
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

    public function isAccountant(): bool
    {
        return ReferenceKind::tryFrom($this->kind_id)?->equals(ReferenceKind::accountant()) ?: false;
    }

    public function isLandlord(): bool
    {
        return ReferenceKind::tryFrom($this->kind_id)?->equals(ReferenceKind::landlord()) ?: false;
    }
}
