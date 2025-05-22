<?php

declare(strict_types=1);

namespace App\ReferralHubs\Http\Requests;

use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;

final class CreateNoteRequest extends ClientGroupFormRequest
{
    public function rules(): array
    {
        return [
            /**
             * The note to send to the system
             *
             * @var string
             *
             * @example The client would like to be contacted between 10am and 12pm
             */
            'content' => [
                'required',
                'string',
            ],

            /**
             * The subject of the note (Optional)
             *
             * @var string
             *
             * @example Client Contacted
             */
            'subject' => [
                'sometimes',
                'nullable',
                'string',
            ],
        ];
    }
}
