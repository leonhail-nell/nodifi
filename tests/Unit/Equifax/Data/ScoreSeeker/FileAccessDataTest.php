<?php

declare(strict_types=1);

use App\Equifax\Data\ScoreSeeker\FileAccessData;
use Tests\Fakes\Equifax\FakeScoreSeekerRequest;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('Equifax', 'Equifax-Data');

it('maps file access data correctly', function () {
    $request = new FakeScoreSeekerRequest([
        'fileNumber' => '0001',
    ]);

    expect(FileAccessData::from($request))
        ->toArray()->toMatchSnapshot()

        ->fileAccessClientReference->toBe('0001');
});
