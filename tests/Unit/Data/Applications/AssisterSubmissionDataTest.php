<?php

declare(strict_types=1);

use App\Data\Applications\AssisterSubmissionData;
use App\Models\Application\Assister;
use App\Models\Application\AssisterSubmission;
use App\Nodifi\Enum\Values\Assister as ValuesAssister;
use Tests\TestCase;

uses(TestCase::class)
    ->group('Data');

it('creates from assister submissions', function ($attributes) {
    $assisterSubmission = new AssisterSubmission();
    $assisterSubmission->forceFill($attributes);
    $assisterSubmission->setRelation('assister', Assister::make([
        'name' => 'foo',
        'slug' => ValuesAssister::nodifiReferralHub(),
    ]));

    $data = AssisterSubmissionData::from($assisterSubmission);

    $this->assertInstanceOf(AssisterSubmissionData::class, $data);
})->with('assisterSubmissionProvider');

dataset('assisterSubmissionProvider', function () {
    yield [
        [
            'id' => 1,
            'application_id' => 1,
            'assister_id' => 1,
            'active' => 0,
            'external_data' => [],
        ],
    ];
});
