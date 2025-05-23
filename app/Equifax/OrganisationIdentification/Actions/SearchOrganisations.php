<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Actions;

use App\Equifax\Enums\OrganisationSearchMethod;
use App\Equifax\OrganisationIdentification\SaloonRequests\OrganisationIdentificationRequest;
use App\Equifax\OrganisationIdentification\SaloonResponses\OrganisationIdentificationResponse;
use Illuminate\Cache\Repository as CacheRepository;
use Illuminate\Config\Repository as ConfigRepository;
use Illuminate\Support\Facades\Date;

final readonly class SearchOrganisations
{
    public function __construct(
        private CacheRepository $cache,
        private ConfigRepository $config,
    ) {}

    public function __invoke(OrganisationSearchMethod $method, string $term): OrganisationIdentificationResponse
    {
        return $this->cache->remember(
            sprintf('equifax.organisation-identification:%s%s', $method->value, $term),
            Date::now()->addSeconds($this->config->get('equifax.cache_ttl')),
            fn (): OrganisationIdentificationResponse => OrganisationIdentificationRequest::make($method, $term)->send()->dto()
        );
    }
}
