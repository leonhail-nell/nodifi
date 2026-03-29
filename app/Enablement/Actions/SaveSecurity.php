<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\ApplicationForms\Data\Models\UpdateAddressData;
use App\ApplicationForms\Data\Models\UpdateSecurityData;
use App\Models\Application\Application;
use App\Models\Application\Purchase;
use Illuminate\Support\Arr;

class SaveSecurity
{
    public function __construct(
        private SaveSecurityVendorAddress $saveSecurityVendorAddress,
        private SaveSecurityPropertyAddress $saveSecurityPropertyAddress,
    ) {}

    public function __invoke(
        Application $application,
        UpdateSecurityData $securityData,
        ?UpdateAddressData $addressData = null,
        ?UpdateAddressData $propertyAddressData = null,
        ?Purchase $purchase = null,
    ): Purchase {
        is_null($purchase)
            ? $application->purchases()->save($purchase = Purchase::create($securityData->toArray()))
            : $purchase->update(Arr::except($securityData->toArray(), 'kind_id'));

        $purchase->refresh()->update(Arr::except($securityData->toArray(), 'kind_id'));

        if (filled($addressData)) {
            $this->saveSecurityVendorAddress->__invoke($purchase, $addressData);
        }

        if (filled($propertyAddressData)) {
            $this->saveSecurityPropertyAddress->__invoke($purchase, $propertyAddressData);
        }

        return $purchase->refresh();
    }
}
