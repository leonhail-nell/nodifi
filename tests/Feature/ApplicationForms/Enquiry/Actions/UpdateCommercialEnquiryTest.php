<?php

declare(strict_types=1);

use App\ApplicationForms\Enquiry\Actions\UpdateCommercialEnquiry;
use App\ApplicationForms\Enquiry\Requests\UpdateEnquiryRequest;
use App\Enums\CommercialLending\ConductRating;
use App\Models\Application\Application;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\Lender;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->action = app(UpdateCommercialEnquiry::class);
});

describe('the update commercial enquiry action', function () {
    it('creates a commercial enquiry if not yet persisted', function () {
        $application = Application::factory()->create();
        $lender = Lender::first();

        $request = UpdateEnquiryRequest::create('/', parameters: [
            'questionBlock' => [
                'initialRequirements' => 'my cool requirements',
                'customerBackground' => 'I have a shady background',
                'businessStrategy' => 'Go for the win',
                'managementExperience' => 'This guy is good',
                'numberOfEmployees' => 25,
            ],
            'lendersBanking' => [
                'primaryBank' => [
                    'label' => 'My Cool Bank',
                    'value' => 'other',
                ],
                'otherLenders' => [
                    [
                        'label' => 'My Other Lender',
                        'value' => 'other',
                    ], [
                        'label' => $lender->name,
                        'value' => $lender->id,
                    ],
                ],
                'financialConduct' => ConductRating::Good->value,
                'atoConduct' => ConductRating::Poor->value,
                'yearsWithPrimaryBank' => 5,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application
        );

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->initial_requirements->toBe('my cool requirements')
            ->customer_background->toBe('I have a shady background')
            ->business_strategy->toBe('Go for the win')
            ->management_experience->toBe('This guy is good')
            ->number_of_employees->toBe(25)
            ->other_bank->toBe('My Cool Bank')
            ->other_lenders->toMatchArray(['My Other Lender'])
            ->financial_conduct->toBe(ConductRating::Good)
            ->ato_conduct->toBe(ConductRating::Poor)
            ->tenure_with_primary_bank->toBe(5)
            ->alternativeLenders->toHaveCount(1);
    });

    it('updates a commercial enquiry if already persisted', function () {
        $application = Application::factory()->withCommercialEnquiry()->create();
        $lender = Lender::first();

        $request = UpdateEnquiryRequest::create('/', parameters: [
            'questionBlock' => [
                'initialRequirements' => 'my cool requirements',
                'customerBackground' => 'I have a shady background',
                'businessStrategy' => 'Go for the win',
                'managementExperience' => '',
                'numberOfEmployees' => 25,
            ],
            'lendersBanking' => [
                'primaryBank' => [
                    'label' => $lender->name,
                    'value' => $lender->id,
                ],
                'otherLenders' => [
                    [
                        'label' => 'First Lender',
                        'value' => 'other',
                    ], [
                        'label' => 'Second Lender',
                        'value' => 'other',
                    ],
                ],
                'financialConduct' => ConductRating::Good->value,
                'atoConduct' => ConductRating::Poor->value,
                'yearsWithPrimaryBank' => 5,
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application
        );

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->initial_requirements->toBe('my cool requirements')
            ->customer_background->toBe('I have a shady background')
            ->business_strategy->toBe('Go for the win')
            ->management_experience->toBe('')
            ->number_of_employees->toBe(25)
            ->primary_bank_id->toBe((string) $lender->id)
            ->other_lenders->toMatchArray(['First Lender', 'Second Lender'])
            ->financial_conduct->toBe(ConductRating::Good)
            ->ato_conduct->toBe(ConductRating::Poor)
            ->tenure_with_primary_bank->toBe(5)
            ->alternativeLenders->toHaveCount(0);
    });

    it('will persist attach other lenders when different ones already persisted', function () {
        $application = Application::factory()->create();

        $application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->withOtherLenders([
                'First Lender',
                'Second Lender',
            ])->make()
        );

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->other_lenders->toHaveCount(2)
            ->other_lenders->toMatchArray(['First Lender', 'Second Lender']);

        $request = UpdateEnquiryRequest::create('/', parameters: [
            'lendersBanking' => [
                'otherLenders' => [
                    [
                        'label' => 'New Cool Lender',
                        'value' => 'other',
                    ], [
                        'label' => 'Secondary Lender',
                        'value' => 'other',
                    ], [
                        'label' => 'Third Lender',
                        'value' => 'other',
                    ],
                ],
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application
        );

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->other_lenders->toHaveCount(3)
            ->other_lenders->toMatchArray(['New Cool Lender', 'Secondary Lender', 'Third Lender']);
    });

    it('will will remove existing lenders if the request provided is empty', function () {
        $application = Application::factory()->create();

        $application->commercialEnquiry()->save(
            $enquiry = CommercialEnquiry::factory()
                ->forPrimaryBank()
                ->withOtherLenders([
                    'First Lender',
                    'Second Lender',
                ])->make()
        );

        $enquiry->alternativeLenders()->attach(Lender::first());

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->primaryBank->not->toBeNull()
            ->alternativeLenders->toHaveCount(1)
            ->other_lenders->toHaveCount(2)
            ->other_lenders->toMatchArray(['First Lender', 'Second Lender']);

        $request = UpdateEnquiryRequest::create('/', parameters: [
            'lendersBanking' => [
                'primaryBank' => null,
                'otherLenders' => [],
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application
        );

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->primaryBank->toBeNull()
            ->alternativeLenders->toHaveCount(0)
            ->other_lenders->toHaveCount(0);
    });

    it('separates a selection of existing lenders and custom ones', function () {
        $application = Application::factory()->withCommercialEnquiry()->create();
        $lender = Lender::first();
        $lenders = Lender::factory()->createMany(5);

        $request = UpdateEnquiryRequest::create('/', parameters: [
            'lendersBanking' => [
                'primaryBank' => [
                    'label' => $lender->name,
                    'value' => $lender->id,
                ],
                'otherLenders' => [
                    [
                        'label' => 'Fake Lender',
                        'value' => 'other',
                    ], [
                        'label' => 'Another Fake One',
                        'value' => 'other',
                    ], [
                        'label' => 'Third One',
                        'value' => 'other',
                    ],
                    ...$lenders->map(fn ($l) => [
                        'label' => $l->name,
                        'value' => $l->id,
                    ])->all(),
                ],
            ],
        ]);

        $this->action->__invoke(
            $request,
            $application
        );

        expect($application->commercialEnquiry)
            ->not->toBeNull()
            ->primary_bank_id->toBe((string) $lender->id)
            ->other_lenders->toHaveCount(3)
            ->alternativeLenders->toHaveCount(5);
    });
});
