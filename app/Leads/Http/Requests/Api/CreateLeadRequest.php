<?php

declare(strict_types=1);

namespace App\Leads\Http\Requests\Api;

use App\Enums\Leads\Source;
use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Leads\Data\LeadData;
use App\Leads\Enum\LeadSource;
use App\Leads\Enum\State;
use App\Nodifi\Enum\Values\Form;
use App\Rules\Abn;
use App\Rules\AustralianPhone;
use App\Rules\MobilePhone;
use Illuminate\Validation\Rule;

class CreateLeadRequest extends ClientTokenRequest
{
    /**
     * @return array <string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * First name of the client
             *
             * @var string
             *
             * @example Joe
             */
            'first_name' => [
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
             * @example Bloggs
             */
            'last_name' => [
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
             * @example joe.bloggs@broker.com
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
             * Business Name of the client
             *
             * @var string
             *
             * @example Joe Bloggs Capital Pty Ltd
             */
            'business_name' => [
                'string',
                'min:2',
                'max:255',
            ],
            /**
             * Business ABN of the client
             *
             * @var string
             *
             * @example 51 824 753 556
             */
            'business_abn' => [
                new Abn(),
            ],
            /**
             * Postcode of the client
             *
             * @var int
             *
             * @example 5000
             */
            'postcode' => [
                'numeric',
                'digits:4',
            ],
            /**
             * The state of the client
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
                'numeric',
            ],
            /**
             * Lead Source
             */
            'lead_source' => [
                Rule::enum(LeadSource::class),
            ],
            /**
             * Identifies what specifically was clicked to bring the user to the site, such as a banner ad or a text link. It is often used for A/B testing and content-targeted ads.
             *
             * @var string
             *
             * @example logolink
             */
            'utm_content' => [
                'sometimes',
                'string',
            ],
            /**
             * Identifies what type of link was used, such as email or pay-per-click advertising.
             *
             * @var string
             *
             * @example ppc
             */
            'utm_medium' => [
                'sometimes',
                'string',
            ],
            /**
             * Identifies which site sent the traffic, and is a required parameter.
             *
             * @var string
             *
             * @example google
             */
            'utm_source' => [
                'sometimes',
                'string',
            ],
            /**
             * Identifies a specific product promotion or strategic campaign.
             *
             * @var string
             *
             * @example fast_approval_finance
             */
            'utm_campaign' => [
                'sometimes',
                'string',
            ],
            /**
             * Identifies search terms.
             *
             * @var string
             *
             * @example loans+with+fast+approval
             */
            'utm_term' => [
                'sometimes',
                'string',
            ],
            /**
             * Any other additional notes
             *
             * @var string
             *
             * @example The client would like to be contacted between 10am and 12pm
             */
            'notes' => [
                'string',
            ],

            /**
             * An external ID from your system, typically used to store a linked record from your own system.
             *
             * @var string
             *
             * @example 21fd0eb0-74b2-497e-9ef9-eae8bdcb2b98
             */
            'external_id' => [
                'string',
            ],

            /**
             * Introducer contact's first name
             *
             * @var string
             *
             * @example Jane
             */
            'introducer_first_name' => [
                'string',
                'required_with:introducer_last_name,introducer_business_name,introducer_email,introducer_phone',
            ],
            /**
             * Introducer contact's last name
             *
             * @var string
             *
             * @example Smith
             */
            'introducer_last_name' => [
                'string',
                'required_with:introducer_first_name,introducer_business_name,introducer_email,introducer_phone',
            ],
            /**
             * Introducer contact's email
             *
             * @var string
             *
             * @example jane@smithsaccounts.com.au
             */
            'introducer_email' => [
                'string',
                'required_with:introducer_first_name,introducer_last_name,introducer_business_name,introducer_phone',
            ],
            /**
             * Introducer contact's phone number
             *
             * @var string
             *
             * @example 0498765432
             */
            'introducer_phone' => [
                new MobilePhone(),
                'required_with:introducer_first_name,introducer_last_name,introducer_business_name,introducer_email',
            ],
            /**
             * Introducer contact's business name
             *
             * @var string
             *
             * @example Smiths Accountants
             */
            'introducer_business_name' => [
                'string',
                'required_with:introducer_first_name,introducer_last_name,introducer_email,introducer_phone',
            ],
            /**
             * Introducers contact's ABN
             *
             * @var string
             *
             * @example 51 824 753 556
             */
            'introducer_business_abn' => [
                new Abn(),
            ],
        ];
    }

    public function dto(): LeadData
    {
        return LeadData::fromCreateLeadRequest($this);
    }

    public function form(): Form
    {
        return match ($this->client()->name) {
            'embr' => Form::embr(),
            'leadify' => Form::leadify(),
            'loanoptions' => Form::loanOptions(),
            'leadbridge' => Form::leadBridge(),
            default => Form::lead()
        };
    }
}
