<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\ApplicableEntityType;
use App\Models\Application\Business;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Values\Abn;
use App\Values\Acn;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use stdClass;

#[TypeScript]
class ApplicableEntityData extends Data
{
    public function __construct(
        public string $id,
        public ApplicableEntityType $type,
        public string $title,
        /** @var string[] */
        public array $subtitles,
        public ?string $linkedCrmId = null,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: $individual->id,
            type: ApplicableEntityType::Individual,
            title: $individual->display_name,
            subtitles: collect([])
                ->pushWhen(filled($individual->phone), $individual->phone?->formatted())
                ->pushWhen(filled($individual->email), $individual->email)
                ->all(),
            linkedCrmId: $individual->id,
        );
    }

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: $organisation->id,
            type: ApplicableEntityType::Organisation,
            title: $organisation->display_name,
            subtitles: collect([
                $organisation->display_type,
            ])
                ->pushWhen(filled($abn = $organisation->abn), sprintf('ABN %s', filled($abn) ? new Abn($abn)->toString(true) : ''))
                ->pushWhen(filled($acn = $organisation->acn), sprintf('ACN %s', filled($acn) ? new Acn($acn)->toString(true) : ''))
                ->all(),
            linkedCrmId: $organisation->id,
        );
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            type: ApplicableEntityType::Person,
            title: $person->display_name,
            subtitles: collect([])
                ->pushWhen(filled($person->mobile_phone), $person->mobile_phone)
                ->pushWhen(filled($person->email), $person->email)
                ->all(),
            linkedCrmId: $person->individual_id
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: $business->id,
            type: ApplicableEntityType::Business,
            title: $business->business_legal_name ?: $business->registered_business_name ?: '',
            subtitles: collect([])
                ->pushWhen(filled($business->abn_number), sprintf('ABN %s', $business->abn_number))
                ->pushWhen(filled($business->acn_number), sprintf('ACN %s', $business->acn_number))
                ->all(),
            linkedCrmId: $business->organisation_id
        );
    }

    public static function fromPersonOrRow(Person|stdClass $personOrRow): self
    {
        return match (true) {
            $personOrRow instanceof Person => self::fromPerson($personOrRow),
            $personOrRow instanceof stdClass => self::fromContactRow($personOrRow),
        };
    }

    public static function fromBusinessOrRow(Business|stdClass $businessOrRow): self
    {
        return match (true) {
            $businessOrRow instanceof Business => self::fromBusiness($businessOrRow),
            $businessOrRow instanceof stdClass => self::fromOrganisationRow($businessOrRow),
        };
    }

    /**
     * Maps a stdClass row from the contacts union query.
     * Row columns: id, contact_type, first_name, last_name, email, phone, crm_id
     */
    private static function fromContactRow(stdClass $row): self
    {
        $name = collect([$row->first_name ?? '', $row->last_name ?? ''])
            ->filter()
            ->implode(' ');

        return new self(
            id: (string) $row->id,
            type: ApplicableEntityType::from($row->contact_type),
            title: $name ?: '',
            subtitles: collect([])
                ->pushWhen(filled($row->phone), $row->phone ?? '')
                ->pushWhen(filled($row->email), $row->email ?? '')
                ->all(),
            linkedCrmId: isset($row->crm_id) ? (string) $row->crm_id : null
        );
    }

    /**
     * Maps a stdClass row from the organisations union query.
     * Row columns: id, entity_type, name, abn, acn, kind_id, crm_id
     *
     * Note: Organisations take precedence over the company counter part
     */
    private static function fromOrganisationRow(stdClass $row): self
    {
        return new self(
            id: (string) $row->id,
            type: ApplicableEntityType::from($row->entity_type),
            title: $row->name ?? '',
            subtitles: collect([])
                ->pushWhen(filled($row->abn), sprintf('ABN %s', $row->abn))
                ->pushWhen(filled($row->acn), sprintf('ACN %s', $row->acn))
                ->all(),
            linkedCrmId: isset($row->crm_id) ? (string) $row->crm_id : null
        );
    }
}
