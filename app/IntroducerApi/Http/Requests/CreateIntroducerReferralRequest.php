<?php

declare(strict_types=1);

namespace App\IntroducerApi\Http\Requests;

use App\Enums\ReferralHubs\ReferralLoanType;
use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use App\Leads\Enum\State;
use App\Rules\AustralianPhone;
use App\Rules\MobilePhone;
use Illuminate\Validation\Rule;

final class CreateIntroducerReferralRequest extends ClientGroupFormRequest
{
    public function rules(): array
    {
        return [
            // The referral loan type
            'referralLoanType' => [
                'required',
                Rule::in(ReferralLoanType::cases()),
            ],

            /**
             * First name of the client
             *
             * @var string
             *
             * @example Bruce
             */
            'firstName' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            /**
             * Last name of the client
             *
             * @var string
             *
             * @example Wayne
             */
            'lastName' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],

            /**
             * Email of the client
             *
             * @var string
             *
             * @example bruce.wayne@broker.com
             */
            'email' => [
                'required',
                'string',
                'email',
            ],

            /**
             * Australian mobile number of the client
             *
             * @var string
             *
             * @example 0412 345 678
             */
            'mobile' => [
                'string',
                new MobilePhone(),
                'required_without:phone',
            ],

            /**
             * Australian phone number of the client
             *
             * @var string
             *
             * @example 07 4657 1544
             */
            'phone' => [
                'string',
                new AustralianPhone(),
                'required_without:mobile',
            ],

            /**
             * An external ID from your system, typically used to store a linked record from your own system.
             *
             * @var string
             *
             * @example eae8bdcb-74b2-497e-9ef9-eae821fd0eb0
             */
            'externalId' => [
                'string',
            ],

            /**
             * Whether client has given permission to be contacted
             *
             * @var bool
             *
             * @example true
             */
            'clientPermissionGiven' => [
                'boolean',
            ],

            /**
             * Australian state of the client
             *
             * @var string
             *
             * @example SA
             */
            'state' => [
                Rule::enum(State::class),
            ],

            /**
             * The loan amount in dollars and cents
             *
             * @var float
             *
             * @example 76829.35
             */
            'amount' => [
                'required',
                'numeric',
            ],

            /**
             * Any other additional notes
             *
             * @var string
             *
             * @example The client would like to be contacted between 10am and 12pm
             */
            'notes' => [
                'nullable',
                'string',
            ],
        ];
    }
}
