<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Actions;

use App\ApplicationForms\Actions\SaveAddressForBusiness;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Validation\ValidationException;

final readonly class CreateOrUpdatePrimaryEntity
{
    public function __construct(
        private SaveAddressForBusiness $saveAddressForBusiness,
    ) {}

    public function __invoke(
        UpdateBusinessData $businessData,
        UpdateAddressData $addressData,
        Application $application,
        ?Business $business = null,
        ?string $kindId = null,
    ): Business {
        throw_unless(
            is_null($business) || $business->application?->is($application),
            ApplicationException::businessNotAssociated($application)
        );

        throw_if(
            is_null($business) && $application->businesses->filter->isPrimaryBusiness()->isNotEmpty(),
            ValidationException::withMessages([
                'primaryBorrower' => 'Application can only have a single primary borrower',
            ])
        );

        $business ??= Business::create();
        $business->update([
            'kind_id' => $kindId ?? Kinds\Business::company()->value,
            ...$businessData->toArray(),
        ]);

        $this->saveAddressForBusiness->__invoke(
            business: $business,
            addressData: $addressData,
            address: $business->current_address
        );

        if (! $business->isApplicant()) {
            AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        }

        if ($business->kind_type) {
            $application->loan?->forceFill([
                'kind_id' => (string) $business->kind_type->toLoanKind(),
            ])->save();
        }

        return $business->refresh();
    }
}
