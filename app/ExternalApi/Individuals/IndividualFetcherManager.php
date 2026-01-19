<?php

declare(strict_types=1);

namespace App\ExternalApi\Individuals;

use App\Enums\Crm;
use App\ExternalApi\Individuals\Fetchers\NewCRMIndividualFetcher;
use App\ExternalApi\Individuals\Fetchers\NodifiCRMIndividualFetcher;
use Illuminate\Support\Manager;

class IndividualFetcherManager extends Manager
{
    public function getDefaultDriver(): string
    {
        return Crm::NewCRM->value;
    }

    public function createNewcrmDriver(): NewCRMIndividualFetcher
    {
        return $this->container->make(NewCRMIndividualFetcher::class);
    }

    public function createNodificrmDriver(): NodifiCRMIndividualFetcher
    {
        return $this->container->make(NodifiCRMIndividualFetcher::class);
    }
}
