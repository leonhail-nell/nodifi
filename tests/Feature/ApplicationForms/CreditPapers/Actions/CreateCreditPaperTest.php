<?php

declare(strict_types=1);

use App\ApplicationForms\CreditPapers\Actions\CreateCreditPaper;
use App\Models\Application\Application;
use Database\Seeders\Tests\Applications\CommercialLendingSeeder;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->seed(CommercialLendingSeeder::class);

    $this->application = Application::first();

    $this->user = $this->application->owner;

    $this->action = app(CreateCreditPaper::class);
});

describe(CreateCreditPaper::class, function () {
    it('creates a initial credit paper state with data from the enquiry step', function () {
        $commercialEnquiry = $this->application->commercialEnquiry;

        expect($this->action->__invoke($this->application, $this->user)->report_data)
            ->introduction->text->toBe($commercialEnquiry->initial_requirements)
            ->businessBackground->text->toBe($commercialEnquiry->customer_background)
            ->businessStrategy->text->toBe($commercialEnquiry->business_strategy)
            ->managementExperience->text->toBe($commercialEnquiry->management_experience);
    });

    it('handles creating an empty report if no enquiry data present', function () {
        $this->application->commercialEnquiry()->delete();

        expect($this->action->__invoke($this->application, $this->user)->report_data)
            ->introduction->text->toBe('')
            ->businessBackground->text->toBe('')
            ->businessStrategy->text->toBe('')
            ->managementExperience->text->toBe('');
    });
});
