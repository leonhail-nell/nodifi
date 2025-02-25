<?php

declare(strict_types=1);

namespace Tests\Unit\Lead\Data;

use App\Leads\Data\UtmData;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Data');

it('can format as a notes string', function () {
    $utm = new UtmData(
        content: 'Here is some content',
        source: 'the internet'
    );

    expect($utm->asNotesString())->toBe("UTM Content: Here is some content\nUTM Source: the internet");
});
