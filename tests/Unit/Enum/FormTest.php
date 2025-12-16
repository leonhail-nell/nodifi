<?php

use App\Enums\Leads\Source;
use App\Nodifi\Enum\Values\Form;
use Tests\TestCase;

uses(TestCase::class);

describe(Form::class, function () {
    /**
     * @param  (callable(): \App\Nodifi\Enum\Values\Form)  $form
     */
    it('correctly maps form type to lead source', function (callable $form, Source $source) {
        expect($form()->toLeadSource())->toBe($source);
    })->with([
        'Start Quote' => [
            fn () => Form::startQuote(),
            Source::ReferralPrivateIntroducer,
        ],
        'Tick n Flick' => [
            fn () => Form::tickNFlick(),
            Source::RepeatClientReactive,
        ],
        'Scenario' => [
            fn () => Form::scenario(),
            Source::RepeatClientEmailCampaign,
        ],
        'Price My Car' => [
            fn () => Form::priceMyCar(),
            Source::PaidNodifiCX,
        ],
        'Dealercell' => [
            fn () => Form::dealercell(),
            Source::PaidGoogle,
        ],
        'Car Buyers' => [
            fn () => Form::carBuyers(),
            Source::PaidFacebook,
        ],
        'Leadify' => [
            fn () => Form::leadify(),
            Source::Purchased,
        ],
        'Agility' => [
            fn () => Form::agilityReferral(),
            Source::PaidOther,
        ],
        'Nodifi CX' => [
            fn () => Form::nodifiCx(),
            Source::Purchased,
        ],
        'Quick Quote' => [
            fn () => Form::quickQuote(),
            Source::Other,
        ],
        'Nodifi CRM' => [
            fn () => Form::nodifiCRM(),
            Source::WebformContact,
        ],
        'Embr' => [
            fn () => Form::embr(),
            Source::Purchased,
        ],
        'Pre-Approval' => [
            fn () => Form::preApproval(),
            Source::ReferralWordOfMouth,
        ],
        'Credit Check' => [
            fn () => Form::creditCheck(),
            Source::ReferralEmployee,
        ],
        'Webform - NodifiCX' => [
            fn () => Form::loanOptions(),
            Source::WebformNodifiCX,
        ],
    ]);
});
