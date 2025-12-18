<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Data\Responses;

use App\Data\Data;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Values\Abn;
use App\Values\Acn;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ApplicableEntityData extends Data
{
    public function __construct(
        public string $id,
        public string $title,
        /** @var string[] */
        public array $subtitles,
    ) {}

    public static function fromIndividual(Individual $individual): self
    {
        return new self(
            id: (string) $individual->id,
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
            title: $organisation->display_name,
            subtitles: collect([
                $organisation->display_type,
            ])
                ->pushWhen(filled($abn = $organisation->abn), sprintf('ABN %s', filled($abn) ? new Abn($abn)->toString(true) : ''))
                ->pushWhen(filled($acn = $organisation->acn), sprintf('ACN %s', filled($acn) ? new Acn($acn)->toString(true) : ''))
                ->all(),
        );
    }
}
