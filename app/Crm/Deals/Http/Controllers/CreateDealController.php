<?php

declare(strict_types=1);

namespace App\Crm\Deals\Http\Controllers;

use App\Crm\Deals\Actions\CreateDeal;
use App\Crm\Deals\Data\Responses\CreateDealData;
use App\Crm\Deals\Http\Requests\CreateDealRequest;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Enums\Leads\Purpose;
use App\Enums\Leads\Source;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Support\Facades\Gate;

final readonly class CreateDealController
{
    public function __invoke(
        CreateDealRequest $request,
        CreateDeal $createDeal,
    ) {
        $user = User::whereKey($request->input('assignTo'))->firstOrFail();

        Gate::forUser($request->user())
            ->authorize('create', [
                Application::class,
                $user,
                $user->defaultGroup,
            ]);

        return CreateDealData::fromApplication(
            $createDeal(
                assignTo: $user,
                applicationType: ApplicationFormType::from($request->input('applicationType')),
                productType: $request->enum('productType', ProductType::class),
                applicant: $request->filled('individualApplicantId')
                    ? Individual::query()->findOrFail($request->string('individualApplicantId')->toString())
                    : Organisation::query()->findOrFail($request->string('organisationApplicantId')->toString()),
                leadSource: $request->enum('lead.source', Source::class),
                leadAmount: Money::makeWhen($request->input('lead.amount')),
                leadPurpose: $request->enum('lead.purpose', Purpose::class),
                introducerGroup: Group::find($request->string('lead.introducerGroupId')->value()),
                introducerUser: User::find($request->string('lead.introducerUserId')->value()),
                introducerSupportUser: User::find($request->string('lead.introducerSupportUserId')->value()),
                leadNotes: $request->input('lead.notes'),
            )
        );
    }
}
