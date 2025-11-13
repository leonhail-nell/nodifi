<?php

declare(strict_types=1);

namespace App\DocumentCollection\Http\Requests;

use App\DocumentCollection\Rules\Ruleset;

/**
 * @property-read \App\Models\Application\Application $application
 */
final class UpdateDocumentCollectionRequestsRequest extends PersistDocumentCollectionRequestsRequest
{
    public function rules(): array
    {
        return [
            'notifyRecipient' => [
                'required',
                'boolean',
            ],
            'sendToPhone' => [
                'required',
                'bool',
            ],
            ...Ruleset::subjects($this->application),
        ];
    }
}
