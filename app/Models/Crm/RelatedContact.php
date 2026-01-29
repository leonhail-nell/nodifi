<?php

declare(strict_types=1);

namespace App\Models\Crm;

use App\Crm\Deals\Enum\DealRole;
use App\Models\Application\Application;
use App\Models\Application\Contracts\FamResource;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use RuntimeException;

/**
 * @property-read \App\Models\Application\Application $application
 * @property-read \App\Models\Crm\Individual|null $individual
 * @property-read \App\Models\Crm\Organisation|null $organisation
 * @property-read \App\Models\Crm\Individual|\App\Models\Crm\Organisation $contact
 * @property-read \Illuminate\Support\Collection<\App\Crm\Deals\Enum\DealRole> $roles
 * @property-read \App\Values\AustralianPhoneNumber|null $phone
 * @property-read string|null $email
 */
class RelatedContact extends Model implements FamResource
{
    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'individual_id' => 'string',
        'organisation_id' => 'string',
        'roles' => AsEnumCollection::class.':'.DealRole::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Crm\Individual, $this>
     */
    public function individual(): BelongsTo
    {
        return $this->belongsTo(Individual::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Crm\Organisation, $this>
     */
    public function organisation(): BelongsTo
    {
        return $this->belongsTo(Organisation::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    public function isIndividual(): Attribute
    {
        return Attribute::get(fn () => filled($this->individual));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    public function isOrganisation(): Attribute
    {
        return Attribute::get(fn () => filled($this->organisation));
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<\App\Models\Crm\Individual|\App\Models\Crm\Organisation, never>
     */
    public function contact(): Attribute
    {
        return Attribute::get(function () {
            if (filled($this->individual)) {
                return $this->individual;
            }

            if (filled($this->organisation)) {
                return $this->organisation;
            }

            throw new RuntimeException('No individual or organisation found for this related contact.');
        });
    }

    protected function phone(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            filled($this->individual) => $this->individual->phone,
            filled($this->organisation) => $this->organisation->phone,
            default => null,
        }
        );
    }

    protected function email(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            filled($this->individual) => $this->individual->email,
            default => null,
        }
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string|null, never>
     */
    protected function abn(): Attribute
    {
        return Attribute::get(fn () => filled($this->organisation)
            ? $this->organisation->abn
            : null
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string|null, never>
     */
    protected function acn(): Attribute
    {
        return Attribute::get(fn () => filled($this->organisation)
            ? $this->organisation->acn
            : null
        );
    }
}
