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
             * The note to send to the system - this field only accepts plain text and will remove any special characters or html.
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
             * The subject of the note
             *
             * @var string
             *
             * @example Client Contacted
             */
            'subject' => [
                'required',
                'string',
            ],
        ];
    }
}
