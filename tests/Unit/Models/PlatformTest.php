<?php

declare(strict_types=1);

use App\Enums;
use App\Models\Application\Platform;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('Platform');

describe(Platform::class, function () {
    it('identifies configured platforms', function (Enums\Platform $platform, bool $isNodifi, bool $isAfx, bool $isIntroducer) {
        expect(Platform::make([
            'id' => $platform->id(),
        ]))
            ->isNodifi()->toBe($isNodifi)
            ->isAfx()->toBe($isAfx)
            ->isIntroducer()->toBe($isIntroducer)
            ->type->toBe($platform);
    })->with([
        'Nodifi' => [Enums\Platform::Nodifi, true, false, false],
        'AFX' => [Enums\Platform::Afx, false, true, false],
        'Introducer Portal' => [Enums\Platform::IntroducerPortal, false, false, true],
    ]);
});
