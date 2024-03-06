<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\Enquiry\Data\Responses;

use App\ApplicationForms\Enquiry\Data\Responses\EnquiryData;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\CommercialEnquiry;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->application = Application::factory()
        ->create();

    $this->application->businesses()->save(
        Business::factory()->primaryCompanyBusiness()->withAddress()->create()
    );
});

describe('the enquiry dto', function () {
    it('can map from application eloquent model', function () {
        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class);
    });

    it('will only map key contacts with the correct part type', function () {
        $this->application->people()->saveMany([
            ...Person::factory()->createMany(3),
            ...Person::factory()->keyContact()->createMany(3),
        ]);

        expect($this->application)
            ->people->toHaveCount(6);

        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class)
            ->keyContacts->toHaveCount(3);
    });

    it('will show the primary bank value as a commercial lender if set', function () {
        $this->application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->forPrimaryBank([
                'name' => 'Super Bank',
            ])->make()
        );

        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class)
            ->primaryBank->label->toBe('Super Bank');
    });

    it('will only show as other bank value as a commercial lender if set instead', function () {
        $this->application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->withOtherBank('Bank Super')->make()
        );

        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class)
            ->primaryBank->label->toBe('Bank Super');
    });

    it('will only show an alternative lenders array if set', function () {
        $this->application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->hasAlternativeLenders(3)->create()
        );

        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class)
            ->otherLenders->toHaveCount(3);
    });

    it('will only show as other lenders string array if set', function () {
        $this->application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->withOtherLenders([
                'One Lender', 'Two Lender', 'Three',
            ])->make()
        );

        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class)
            ->otherLenders->toHaveCount(3);
    });

    it('will combine the alternative lenders with the other lenders string array if both are set', function () {
        $this->application->commercialEnquiry()->save(
            CommercialEnquiry::factory()->hasAlternativeLenders(3)->withOtherLenders([
                'One Lender', 'Two Lender', 'Three',
            ])->create()
        );

        expect(EnquiryData::from($this->application))
            ->toBeInstanceOf(EnquiryData::class)
            ->otherLenders->toHaveCount(6);
    });
});
