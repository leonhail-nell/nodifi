<?php

declare(strict_types=1);

namespace App\ReferralHubs\Rules;

class Ruleset
{
    public static function agreement(): array
    {
        return [
            'currentDate' => ['required', 'date_format:d/m/Y'],
            'referralHubEntityName' => ['required'],
            'referralHubAbn' => ['required'],
            'referralHubAddress' => ['required'],
            'referralHubEmailAddress' => ['required', 'email'],
            'referralHubState' => ['required'],
            'isReferralHubCreditLicenseHolder' => ['required'],
            'referralHubCreditRepNumber' => ['required_if:isReferralHubCreditLicenseHolder,false'],
            'referrerEntityName' => ['required'],
            'referrerLegalName' => ['required'],
            'referrerAbn' => ['required'],
            'referrerAddress' => ['required'],
            'referrerEmail' => ['required', 'email'],
            'referrerBusiness' => ['required'],
        ];
    }
}
