<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Requests;

use App\DocumentCollection\Data\Requests\RecipientType;
use App\DocumentCollection\Rules\Ruleset;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Rules\AustralianPhone;
use Illuminate\Validation\Rule;
use RuntimeException;

/**
 * @property-read Application $application
 */
final class CreateDocumentCollectionRequestsRequest extends PersistDocumentCollectionRequestsRequest
{
    public function rules(): array
    {
        return [
            'recipient' => [
                'required',
                'string',
                Rule::when($this->hasRecipientPerson(), [
                    Rule::exists(Person::class, 'id')->where('application_id', $this->application->id),
                ]),
                Rule::when($this->hasRecipientEmail(), [
                    'email:strict',
                ]),
                Rule::when($this->hasRecipientPhone(), [
                    new AustralianPhone(),
                ]),
            ],
            'isExternal' => [
                'required',
                'bool',
            ],
            'sendToPhone' => [
                'required',
                'bool',
            ],
            ...Ruleset::subjects($this->application),
        ];
    }

    public function hasRecipientPerson(): bool
    {
        return ! $this->boolean('isExternal');
    }

    public function hasRecipientEmail(): bool
    {
        return $this->boolean('isExternal') && ! $this->boolean('sendToPhone');
    }

    public function hasRecipientPhone(): bool
    {
        return $this->boolean('isExternal') && $this->boolean('sendToPhone');
    }

    public function recipientType(): RecipientType
    {
        return match (true) {
            $this->hasRecipientPerson() => RecipientType::Person,
            $this->hasRecipientEmail() => RecipientType::Email,
            $this->hasRecipientPhone() => RecipientType::Phone,
            default => throw new RuntimeException('Invalid recipient type specified.'),
        };
    }
}
