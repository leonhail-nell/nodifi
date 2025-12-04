<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Http\Controllers;

use App\Crm\Jobs\CreateBoxFolderForCrmEntity;
use App\Crm\Organisations\Actions\CheckForDuplicates;
use App\Crm\Organisations\Http\Requests\SaveOrganisationRequest;
use App\Enums\TrustType;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class CreateOrganisationController
{
    public function __invoke(
        SaveOrganisationRequest $request,
        CheckForDuplicates $checkForDuplicates,
    ) {
        throw_if(
            is_null($request->authenticatedUser()->defaultGroup),
            new RuntimeException()
        );

        $hasAllowableDuplicates = $checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroup,
                abn: $request->input('abn'),
                acn: $request->input('acn'),
                legalName: $request->input('legalName'),
                businessName: $request->input('businessName'),
            )
            ->isNotEmpty();

        $hasDuplicates = $checkForDuplicates
            ->__invoke(
                ownedByBrokerGroup: $request->authenticatedUser()->defaultGroup,
                abn: $request->input('abn'),
                acn: $request->input('acn'),
            )
            ->isNotEmpty();

        throw_if(
            condition: $hasDuplicates || ($hasAllowableDuplicates && ! $request->boolean('duplicatedChecked')),
            exception: ValidationException::withMessages([
                'duplicatedChecked' => 'The duplicates checked field must be accepted as this organisation has duplicates.',
            ])
        );

        $organisation = Organisation::create([
            'owning_broker_group_id' => $request->authenticatedUser()->defaultGroup->id,
            'kind_id' => Kinds\Business::from($request->input('entityType')),
            'trust_type' => TrustType::tryFromNull($request->input('trustType')),
            'abn' => $request->input('abn'),
            'acn' => $request->input('acn'),
            'legal_name' => $request->input('legalName'),
            'business_name' => $request->input('businessName'),
        ]);

        CreateBoxFolderForCrmEntity::dispatch($organisation);

        return response()->noContent();
    }
}
