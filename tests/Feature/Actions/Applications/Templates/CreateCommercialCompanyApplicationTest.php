<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications\Templates;

use App\Actions\Applications\Templates\CreateCommercialCompanyApplication;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Kinds\Part;
use Illuminate\Support\Facades\Event;
use Tests\Concerns\AssertsApplications;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class, AssertsApplications::class);

describe(CreateCommercialCompanyApplication::class, function () {
    it('creates the application', function () {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('admin');

        $application = app(CreateCommercialCompanyApplication::class)
            ->__invoke($actor->groups->first()->id, $actor->id);

        /** @var Application $application */
        $application = Application::first();

        $partOne = $application->parts->get(0);

        $this->assertSame(Loan::company()->value, $application->loan->kind_id);
        $this->assertSame(YesNo::Yes->value, $application->loan->finance_for_business_purposes);
        $this->assertCount(1, $application->parts);
        $this->assertPart(
            $application,
            $partOne,
            'loans',
            $application->loan->id,
            'businesses',
            $application->businesses->get(0)->id,
            Part::applicant(),
            1
        );

        Event::assertDispatched(ApplicationCreated::class);
    });
});
