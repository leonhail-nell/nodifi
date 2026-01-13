<?php

declare(strict_types=1);

namespace App\Crm\Concerns;

use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Values\Abn;
use App\Values\Acn;

trait GeneratesSubtitles
{
    private static function subtitles(Individual|Organisation $entity): array
    {
        return match (true) {
            $entity instanceof Individual => self::subtitlesForIndividual($entity),
            $entity instanceof Organisation => self::subtitlesForOrganisation($entity),
        };
    }

    private static function subtitlesForOrganisation(Organisation $organisation): array
    {
        return collect([
            $organisation->display_type,
        ])
            ->pushWhen(filled($acn = $organisation->acn), sprintf('ACN %s', filled($acn) ? new Acn($acn)->toString(true) : ''))
            ->pushWhen(filled($abn = $organisation->abn), sprintf('ABN %s', filled($abn) ? new Abn($abn)->toString(true) : ''))
            ->all();
    }

    private static function subtitlesForIndividual(Individual $individual): array
    {
        return collect([])
            ->pushWhen(filled($individual->phone), $individual->phone?->formatted())
            ->pushWhen(filled($individual->email), $individual->email)
            ->all();
    }
}
