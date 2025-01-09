<?php

declare(strict_types=1);

namespace App\ReferralHubs\Rules;

class Ruleset
{
    public static function agreement(): array
    {
        return [
            'currentDate' => ['required', 'date_format:d/m/Y'],
            'brokerEntityName' => ['required'],
            'brokerAbn' => ['required'],
            'brokerAddress' => ['required'],
            'brokerEmailAddress' => ['required', 'email'],
            'brokerState' => ['required'],
            'isBrokerCreditLicenseHolder' => ['required'],
            'brokerCreditRepNumber' => ['required_if:isBrokerCreditLicenseHolder,true'],
            'referrerEntityName' => ['required'],
            'referrerLegalName' => ['required'],
            'referrerAbn' => ['required'],
            'referrerAddress' => ['required'],
            'referrerEmail' => ['required', 'email'],
            'referrerBusiness' => ['required'],
        ];
    }
}
