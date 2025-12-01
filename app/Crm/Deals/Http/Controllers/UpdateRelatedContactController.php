<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Data\Responses\RelatedContactData;
use App\Crm\Deals\Http\Requests\UpdateRelatedContactRequest;
use App\Models\Application\Application;
use App\Models\Crm\RelatedContact;

final readonly class UpdateRelatedContactController
{
    public function __invoke(
        UpdateRelatedContactRequest $request,
        Application $application,
        RelatedContact $relatedContact,
    ) {
        $relatedContact->update([
            'roles' => $request->array('dealRoles'),
        ]);

        return RelatedContactData::fromRelatedContact($relatedContact);
    }
}
