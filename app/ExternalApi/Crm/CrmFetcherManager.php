<?php

declare(strict_types=1);

namespace App\ExternalApi\Crm;

use App\Enums\Crm;
use App\ExternalApi\Crm\Fetchers\NewCRMFetcher;
use App\ExternalApi\Crm\Fetchers\NodifiCRMFetcher;
use Illuminate\Support\Manager;

class CrmFetcherManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return Crm::NewCRM->value;
    }

    public function createNewcrmDriver(): NewCRMFetcher
    {
        return $this->container->make(NewCRMFetcher::class);
    }

    public function createNodificrmDriver(): NodifiCRMFetcher
    {
        return $this->container->make(NodifiCRMFetcher::class);
    }
}
