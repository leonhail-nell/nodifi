<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Applications\Templates;

use App\Actions\Applications\Templates\CreateCommercialLendingApplication;
use App\Enums\YesNo;
use App\Events\Application\Created as ApplicationCreated;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Nodifi\Enum\Kinds\Loan;
use App\Nodifi\Enum\Values\ApplicationType;
use App\Nodifi\Enum\Values\LoanType;
use Illuminate\Support\Facades\Event;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

describe(CreateCommercialLendingApplication::class, function () {
    it('creates the application', function () {
        Event::fake([
            ApplicationCreated::class,
        ]);

        $actor = $this->resolveActor('admin');

        $request = CreateApplicationTemplateRequest::create('/', 'POST', [
            'group_id' => $actor->groups->first()->id,
            'owner_user_id' => $actor->id,
            'template' => ApplicationType::commercialLending(),
        ])->setUserResolver(fn () => $actor);

        $application = app(CreateCommercialLendingApplication::class)->__invoke($request);

        expect($application)
            ->type->value->toBe(ApplicationType::commercialLending()->value)
            ->applicationType()->toBe(ApplicationType::commercialLending()->value)
            ->owner_user_id->toBe($actor->id)
            ->group_id->toBe($actor->groups->first()->id)
            ->loan->kind_id->toBe(Loan::company()->value)
            ->loan->loan_type->toBe(LoanType::unknown()->value)
            ->loan->finance_for_business_purposes->toBe(YesNo::Yes->value)
            ->parts->toBeEmpty();

        expect(Application::first())
            ->type->value->toBe(ApplicationType::commercialLending()->value)
            ->applicationType()->toBe(ApplicationType::commercialLending()->value);

        Event::assertDispatched(ApplicationCreated::class);
    });
});
