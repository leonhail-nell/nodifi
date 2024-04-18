<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Data\CreditPapers\CreditPaperReportData;
use App\Models\Application\CreditPaper;
use Illuminate\Support\Facades\Auth;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreditPaper::class, function () {
    it('has relationships', function () {
        $creditPaper = CreditPaper::factory()
            ->withReportData()
            ->create();

        expect($creditPaper)
            ->id->not->toBeNull()
            ->application->id->not->toBeNull()
            ->user->id->not->toBeNull();
    });

    it('checks if a report has been generated', function () {
        expect(CreditPaper::factory()->make())
            ->isPublished()->toBeFalse()
            ->isDraft()->toBeTrue();

        expect(CreditPaper::factory()->withReportData()->make())
            ->isPublished()->toBeFalse()
            ->isDraft()->toBeTrue();
    });

    it('persists the updating user on update', function () {
        $user = $this->resolveActor('user');

        $creditPaper = CreditPaper::factory()
            ->withReportData()
            ->create();

        expect($creditPaper->user->id)->not->toBe($user->id);

        $creditPaper->update([
            'name' => 'some name',
        ]);

        expect($creditPaper->user->id)->not->toBe($user->id);

        Auth::setUser($user);

        $creditPaper->update([
            'name' => 'some other name',
        ]);

        expect($creditPaper->user->id)->toBe($user->id);
        expect($creditPaper->refresh()->user->id)->toBe($user->id);
    });

    it('serialises report data', function () {
        $paper = CreditPaper::factory()
            ->withReportData()
            ->create();

        expect($paper->report_data)->toBeInstanceOf(CreditPaperReportData::class);
    });
});
