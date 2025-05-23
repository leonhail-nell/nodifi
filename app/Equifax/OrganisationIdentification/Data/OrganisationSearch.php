<?php

declare(strict_types=1);

namespace App\Equifax\OrganisationIdentification\Data;

use App\Equifax\Enums\OrganisationSearchMethod;
use Illuminate\Contracts\Support\Arrayable;

final readonly class OrganisationSearch implements Arrayable
{
    public function __construct(
        public OrganisationSearchConfig $config,
        public OrganisationSearchMethod $searchMethod,
        public string $keyword,
        public string $clientReference = '',
    ) {}

    public static function make(OrganisationSearchConfig $config, OrganisationSearchMethod $searchMethod, string $keyword): self
    {
        return new self(
            config: $config,
            searchMethod: $searchMethod,
            keyword: $keyword
        );
    }

    public function toArray(): array
    {
        return [
            'BCAaccess' => [
                'BCAaccess-code' => $this->config->username,
                'BCAaccess-pwd' => $this->config->password,
            ],
            'BCAservice' => [
                'BCAservice-client-ref' => $this->clientReference,
                'BCAservice-code' => 'BCA020',
                'BCAservice-code-version' => 'V00',
                'BCAservice-data' => [
                    'request' => [
                        '_attributes' => [
                            'version' => '2.0',
                            'mode' => $this->config->mode,
                            'transaction-reference' => 'String',
                        ],
                        'subscriber-details' => [
                            'subscriber-identifier' => sprintf('%s%s', $this->config->clientCode, $this->config->businessUnitCode),
                            'security' => $this->config->securityCode,
                        ],
                        'product' => [
                            '_attributes' => [
                                'name' => 'organisation-identification-v2',
                            ],
                        ],
                        'working-with-organisation' => [
                            '_attributes' => [
                                'search-type' => 'registered-companies-businesses',
                            ],
                            $this->searchMethod->value => $this->keyword,
                        ],
                    ],
                ],
            ],
        ];
    }
}
