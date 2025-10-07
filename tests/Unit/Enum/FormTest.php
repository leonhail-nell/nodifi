<?php

use App\Enums\LeadSource;
use App\Nodifi\Enum\Values\Form;
use Tests\TestCase;

uses(TestCase::class);

describe(Form::class, function () {
    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\Form)  $form
     */
    it('correctly maps form type to lead source', function (callable $form, LeadSource $source) {
        expect($form()->toLeadSource())->toBe($source);
    })->with([
        'Start Quote' => [
            fn () => Form::startQuote(),
            LeadSource::ReferralPrivateIntroducer,
        ],
        'Tick n Flick' => [
            fn () => Form::tickNFlick(),
            LeadSource::RepeatClientReactive,
        ],
        'Scenario' => [
            fn () => Form::scenario(),
            LeadSource::RepeatClientEmailCampaign,
        ],
        'Price My Car' => [
            fn () => Form::priceMyCar(),
            LeadSource::PaidNodifiCX,
        ],
        'Dealercell' => [
            fn () => Form::dealercell(),
            LeadSource::PaidGoogle,
        ],
        'Car Buyers' => [
            fn () => Form::carBuyers(),
            LeadSource::PaidFacebook,
        ],
        'Leadify' => [
            fn () => Form::leadify(),
            LeadSource::Purchased,
        ],
        'Agility' => [
            fn () => Form::agilityReferral(),
            LeadSource::PaidOther,
        ],
        'Nodifi CX' => [
            fn () => Form::nodifiCx(),
            LeadSource::Purchased,
        ],
        'Quick Quote' => [
            fn () => Form::quickQuote(),
            LeadSource::Other,
        ],
        'Nodifi CRM' => [
            fn () => Form::nodifiCRM(),
            LeadSource::WebformContact,
        ],
        'Embr' => [
            fn () => Form::embr(),
            LeadSource::Purchased,
        ],
        'Pre-Approval' => [
            fn () => Form::preApproval(),
            LeadSource::ReferralWordOfMouth,
        ],
        'Credit Check' => [
            fn () => Form::creditCheck(),
            LeadSource::ReferralEmployee,
        ],
        'Webform - NodifiCX' => [
            fn () => Form::loanOptions(),
            LeadSource::WebformNodifiCX,
        ],
    ]);
});
