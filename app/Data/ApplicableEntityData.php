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
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: (string) $individual->id,
            type: ApplicableEntityType::Individual,
            title: $individual->display_name,
            subtitles: collect([])
                ->pushWhen(filled($individual->phone), $individual->phone?->formatted())
                ->pushWhen(filled($individual->email), $individual->email)
                ->all(),
        );
    }

    public static function fromOrganisation(Organisation $organisation): self
    {
        return new self(
            id: (string) $organisation->id,
            type: ApplicableEntityType::Organisation,
            title: $organisation->display_name,
            subtitles: collect([
                $organisation->display_type,
            ])
                ->pushWhen(filled($abn = $organisation->abn), sprintf('ABN %s', filled($abn) ? new Abn($abn)->toString(true) : ''))
                ->pushWhen(filled($acn = $organisation->acn), sprintf('ACN %s', filled($acn) ? new Acn($acn)->toString(true) : ''))
                ->all(),
        );
    }

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: (string) $person->id,
            type: ApplicableEntityType::Person,
            title: $person->display_name,
            subtitles: collect([])
                ->pushWhen(filled($person->mobile_phone), $person->mobile_phone)
                ->pushWhen(filled($person->email), $person->email)
                ->all(),
        );
    }

    public static function fromBusiness(Business $business): self
    {
        return new self(
            id: (string) $business->id,
            type: ApplicableEntityType::Business,
            title: $business->business_legal_name ?: $business->registered_business_name ?: '',
            subtitles: collect([])
                ->pushWhen(filled($business->abn_number), sprintf('ABN %s', $business->abn_number))
                ->pushWhen(filled($business->acn_number), sprintf('ACN %s', $business->acn_number))
                ->all(),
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
     * Row columns: id, contact_type, first_name, last_name, middle_name, email, phone
     */
    private static function fromContactRow(stdClass $row): self
    {
        $name = collect([$row->first_name ?? '', $row->middle_name ?? '', $row->last_name ?? ''])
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
        );
    }

    /**
     * Maps a stdClass row from the organisations union query.
     * Row columns: id, entity_type, name, abn, acn, kind_id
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
        );
    }
}
