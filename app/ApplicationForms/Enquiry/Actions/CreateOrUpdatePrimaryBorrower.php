<?php

declare(strict_types=1);

namespace App\ApplicationForms\Enquiry\Actions;

use App\ApplicationForms\Actions\SaveAddressForBusiness;
use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateBusinessData;
use App\ApplicationForms\Enquiry\Requests\CreatePrimaryBorrowerRequest;
use App\ApplicationForms\Enquiry\Requests\UpdatePrimaryBorrowerRequest;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Illuminate\Validation\ValidationException;

class CreateOrUpdatePrimaryBorrower
{
    public function __construct(
        private SaveAddressForBusiness $saveAddressForBusiness,
    ) {}

    public function __invoke(
        UpdatePrimaryBorrowerRequest|CreatePrimaryBorrowerRequest $request,
        Application $application,
        ?Business $business = null,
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

        throw_if(
            filled($business) && ! $business->isPrimaryBusiness(),
            ValidationException::withMessages([
                'business' => 'Business is not a primary borrower',
            ]),
        );

        $business ??= Business::create();

        $business->update(UpdateBusinessData::from($request)->toArray());

        $this->saveAddressForBusiness->__invoke(
            $business,
            UpdateAddressData::from($request),
            $business->current_address
        );

        if (! $business->isApplicant()) {
            AddApplicationPart::make($application)
                ->add($business)
                ->toLoan()
                ->asPrimaryApplicant()
                ->save();
        }

        return $business->refresh();
    }
}
