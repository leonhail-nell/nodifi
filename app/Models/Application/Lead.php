<?php

namespace App\Models\Application;

use App\Enums\Leads;
use App\Exceptions\ApplicationException;
use App\Models\Application\Contracts\FamResource;
use App\Models\Concerns\CastsEnums;
use App\Models\Concerns\StoresFiles;
use App\Models\Model;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Enum\Values\LeadType;
use App\Observers\Application\LeadObserver;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string $lead_name
 */
#[ObservedBy([LeadObserver::class])]
class Lead extends Model implements FamResource
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;
    use StoresFiles;

    const EVENTS = [
        'created' => 'leads.created',
        'expand' => 'run.expand',
    ];

    // default `type`
    // public $type = 'leads';
    // base `route`
    // public $baseRoute = 'leads';
    // foreign key name
    protected const FOREIGN_KEY_NAME = 'lead_id';

    public static $excludeFromSchemaAttributes = [
        'contact_attempts',
    ];

    /** @var list<string> */
    protected $fillable = [
        'nodifi_crm_reference',
        'application_type',
        'loan_type',
        'best_time_to_contact',
        'contact_attempts',
        'purpose',
        'source',
        'form',
        'form_version',
        'expanded',
        'should_expand',
        'finance_for_business_purposes',
        'financials_available',
        'person_1_first_name',
        'person_1_middle_name',
        'person_1_last_name',
        'person_1_email',
        'person_1_mobile',
        'person_1_other_phone',
        'person_1_address_1_street_number',
        'person_1_address_1_street_name',
        'person_1_address_1_street_type',
        'person_1_address_1_suburb',
        'person_1_address_1_state',
        'person_1_address_1_postcode',
        'person_1_address_1_country',
        'person_1_part',
        'business_1_name',
        'business_1_abn_number',
        'business_1_gst_registered',
        'purchase_1_purchase_price',
        'purchase_1_nvic',
        'purchase_1_year_of_manufacture',
        'purchase_1_make',
        'purchase_1_model',
        'purchase_1_variant',
        'purchase_1_kind',
        'notes',
        'name',
        'description',
        'strengths',
        'concerns',
        'lead_type',
        'employer_name',
        'client_permission_given',
        'external_id',
        'introducer',
        'utm_source',
        'utm_content',
        'utm_medium',
        'utm_term',
        'utm_campaign',
        'gclid',
        'fbclid',
        'msclkid',
        'li_fat_id',
        'introducer_first_name',
        'introducer_last_name',
        'introducer_email',
        'introducer_phone',
        'introducer_business_name',
        'introducer_business_abn',
    ];

    public static function foreignKeyName()
    {
        return Lead::FOREIGN_KEY_NAME;
    }

    public static function createdEvent()
    {
        return 'leads.created';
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
     * Return Application attached.
     *
     * @return BelongsTo<Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function scopeForm($query, ?Form $form): void
    {
        $query->unless(is_null($form), fn ($q) => $q->where('form', $form->value));
    }

    public function getFormAttribute(): ?Form
    {
        return $this->getEnum(Form::class, $this->attributes['form']);
    }

    /**
     * @param  LeadType|string|null  $leadType
     *
     * @throws \BadMethodCallException
     */
    public function setLeadTypeAttribute($leadType)
    {
        $this->attributes['lead_type'] = $this->setEnum(LeadType::class, $leadType);
    }

    /**
     * @throws \BadMethodCallException
     */
    public function getLeadTypeAttribute(): ?LeadType
    {
        return $this->getEnum(LeadType::class, data_get($this->attributes, 'lead_type'));
    }

    public function getApplicationTypeAttribute(): ?ApplicationType
    {
        return $this->getEnum(ApplicationType::class, data_get($this->attributes, 'application_type'));
    }

    /**
     * @throws ApplicationException
     */
    public function applicationOrFail(): Application
    {
        return filled($this->application)
            ? $this->application
            : throw ApplicationException::noApplication($this);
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
            'best_time_to_contact' => Leads\BestTimeToContact::class,
            'contact_attempts' => 'integer',
            'purpose' => Leads\Purpose::class,
            'source' => Leads\Source::class,
            'form_version' => 'integer',
            'expanded' => 'integer',
            'should_expand' => 'boolean',
            'finance_for_business_purposes' => 'string',
            'financials_available' => 'string',
            'person_1_first_name' => 'string',
            'person_1_middle_name' => 'string',
            'person_1_last_name' => 'string',
            'person_1_email' => 'string',
            'person_1_mobile' => 'string',
            'person_1_other_phone' => 'string',
            'person_1_address_1_street_number' => 'string',
            'person_1_address_1_street_name' => 'string',
            'person_1_address_1_street_type' => 'string',
            'person_1_address_1_suburb' => 'string',
            'person_1_address_1_state' => 'string',
            'person_1_address_1_postcode' => 'string',
            'person_1_address_1_country' => 'string',
            'person_1_part' => 'string',
            'business_1_abn_number' => 'string',
            'business_1_gst_registered' => 'string',
            'purchase_1_purchase_price' => 'double',
            'purchase_1_nvic' => 'string',
            'purchase_1_year_of_manufacture' => 'string',
            'purchase_1_make' => 'string',
            'purchase_1_model' => 'string',
            'purchase_1_variant' => 'string',
            'purchase_1_kind' => 'string',
            'notes' => 'string',
            'name' => 'string',
            'description' => 'string',
            'strengths' => 'string',
            'employer_name' => 'string',
            'client_permission_given' => 'boolean',
            'concerns' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function leadName(): Attribute
    {
        return Attribute::make(
            get: fn () => trim(sprintf('%s %s', $this->person_1_first_name, $this->person_1_last_name))
        );
    }
}
