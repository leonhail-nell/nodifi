<?php

namespace App\Models\Application;

use App\Data\PartMetaData;
use App\Models\Application\Concerns\InteractsWithKinds;
use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Enum\Kinds\Part as PartKind;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Part extends Model implements FamResource
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;
    use InteractsWithKinds;

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'part_id';

    // default `type`
    public $type = 'parts';

    /** @var list<string> */
    protected $fillable = [
        'priority',
        'metadata->purpose',
        'metadata->consolidatedGroupName',
        'metadata->parentKeyIndividuals',
        'metadata->childKeyIndividuals',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'parent_partable_id' => 'string',
        'child_partable_id' => 'string',
        'priority' => 'integer',
        'metadata' => PartMetaData::class.':default',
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
            'kind' => null,
            'parent' => null,
            'child' => null,
            'validations' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo<\App\Models\Application\Loan|\App\Models\Application\Business|\App\Models\Application\Person|\App\Models\Application\Reference|\App\Models\Crm\Organisation|\App\Models\Crm\Individual, $this>
     */
    public function parent(): MorphTo
    {
        return $this->morphTo(type: 'parent_partable_type', id: 'parent_partable_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphTo<\App\Models\Application\Business|\App\Models\Application\Person|\App\Models\Application\Reference|\App\Models\Crm\Organisation|\App\Models\Crm\Individual, $this>
     */
    public function child(): MorphTo
    {
        return $this->morphTo(type: 'child_partable_type', id: 'child_partable_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Validation, $this>
     */
    public function validations(): MorphMany
    {
        return $this->morphMany(Validation::class, 'validatable');
    }

    public function getKindTypeAttribute(): ?PartKind
    {
        return $this->getEnum(PartKind::class, $this->kind_id);
    }

    public function isPeople(): bool
    {
        return $this->child_partable_type === ApplicantType::person()->value;
    }

    public function isBusiness(): bool
    {
        return $this->child_partable_type === ApplicantType::business()->value;
    }

    public function isIndividualApplicant(): bool
    {
        return in_array(
            $this->kind_type,
            [
                PartKind::beneficialOwner(),
                PartKind::applicant(),
                PartKind::nonBorrowingSpouse(),
            ]
        );
    }

    public function isSpecialPurposeVehicle(): bool
    {
        return $this->kind_type === PartKind::specialPurposeVehicle();
    }

    public function isGuarantor(): bool
    {
        return $this->kind_type === PartKind::guarantor();
    }

    public function isNotGuarantor(): bool
    {
        return ! $this->isGuarantor();
    }

    public function isApplicant(): bool
    {
        return $this->kind_type === PartKind::applicant();
    }

    public function isNonBorrowingSpouse(): bool
    {
        return $this->kind_type === PartKind::nonBorrowingSpouse();
    }

    public function isKeyContact(): bool
    {
        return $this->kind_type === PartKind::keyContact();
    }

    public function isDirector(): bool
    {
        return $this->kind_type === PartKind::director();
    }

    public function isBeneficiary(): bool
    {
        return $this->kind_type === PartKind::beneficialOwner();
    }

    public function isBusinessPrimaryPerson(): bool
    {
        return in_array(
            $this->kind_type,
            [
                PartKind::director(),
                PartKind::partner(),
                PartKind::trustee(),
            ]
        );
    }

    public function isTrustee(): bool
    {
        return $this->kind_type === PartKind::trustee();
    }

    protected function metadataPurpose(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->metadata->purpose,
        );
    }

    protected function metadataConsolidatedGroupName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->metadata->consolidatedGroupName,
        );
    }
}
