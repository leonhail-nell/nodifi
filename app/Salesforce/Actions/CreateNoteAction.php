<?php

declare(strict_types=1);

namespace App\Salesforce\Actions;

use App\Salesforce\Data\NoteData;
use App\Salesforce\Enums\SalesforceObject;

class CreateNoteAction extends SalesforceAction
{
    protected SalesforceObject $object = SalesforceObject::Note;

    public function __invoke(array $attributes): NoteData
    {
        $result = $this->salesforce->getStandardObjectApi()->createRecord('Note', $attributes);

        return NoteData::fromArray([
            'Id' => $result['id'],
            ...$attributes,
        ]);
    }
}
