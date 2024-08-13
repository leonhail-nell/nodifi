<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Nodifi\ApplicationInfoService;
use App\Nodifi\Enum\Values\ApplicationType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ApplicationSnapshotService extends ApplicationInfoService
{
    protected $name = 'application-snapshot';

    protected function setResponseData()
    {
        $this->responseData = [
            'data' => array_merge(
                $this->otherDetails(), [
                    'partner-selection' => array_merge(
                        ['quoted-lender-selected' => $this->loan->selected_lender_quote_algorithm_slug],
                        $this->getSelectionInfo('quoted')
                    ),
                    'actual-selection' => $this->getSelectionInfo('actual'),
                ]
            ),
        ];

        if ($this->application->isConsumer() || $this->isCommercialIndividualType()) {
            data_fill($this->responseData, 'data.finance-position', $this->getFinancePosition());
        } else {
            if (! $this->isCommercialIndividualType()) {
                data_fill($this->responseData, 'data.role-tree', $this->getRoleTree());
            }
        }
    }

    private function isCommercialIndividualType()
    {
        return in_array(data_get($this->application, 'calculation.application_type'), [
            ApplicationType::commercialPAYGChattelMortgage()->value,
            ApplicationType::commercialSoleTrader()->value,
        ]);
    }

    private function otherDetails(): array
    {
        return [
            'primary-applicant' => $this->application->applicationName(),
            'partner-name' => data_get($this->application, 'group.name'),
            'application-type' => data_get($this->application, 'calculation.application_type'),
            'app-loan-type' => data_get($this->application, 'calculation.app_loan_type'),
            'app-submission-type' => LeadRelatedDataHelpers::setSubmissionType($this->application),
        ];
    }

    private function getSelectionInfo(string $prefix): array
    {
        $fields = [
            $prefix.'-required-loan-amount',
            $prefix.'-broker-fee',
            $prefix.'-term-months',
            $prefix.'-broker-commission-inc-gst',
            $prefix.'-monthly-payments',
            $prefix.'-balloon',
        ];

        if ($prefix == 'quoted') {
            array_shift($fields);
            $fields = array_merge(['requested-required-loan-amount'], $fields);
        } else {
            $fields = array_merge(['actual-lender-quote-algorithm-slug'], $fields);
        }

        return array_merge(
            $this->summarise($this->loan, $fields),
            $this->totalCommission([$prefix.'_broker_fee', $prefix.'_broker_commission_inc_gst'], $prefix)
        );
    }

    private function getRoleTree(): array
    {
        $includedBusinesses = $this->getResourceData(
            $this->application->businesses()->has('parentParts')->get(),
            ['kind', 'parentParts', 'childParts']
        );

        $includedPeople = $this->getResourceData(
            $this->application->people()->has('parentParts')->get(),
            ['kind', 'parentParts']
        );

        $includedParts = $this->getResourceData(
            $this->application->parts,
            ['kind', 'parent', 'child']
        );

        return [
            'data' => [
                'type' => 'applications',
                'id' => $this->application->id,
                'attributes' => [
                    'guid' => data_get($this->application, 'guid'),
                ],
                'relationships' => $this->getRelationships($this->application, ['businesses', 'loan', 'people']),
            ],
            'included' => array_merge($includedBusinesses, $includedPeople, $includedParts),
        ];
    }

    private function getResourceData(Collection $resource, array $relations): array
    {
        return $resource->map(function ($item) use ($relations) {
            return [
                'type' => $item->type,
                'id' => $item->id,
                'attributes' => $this->getAttributes($item),
                'relationships' => $this->getRelationships($item, $relations),
            ];
        })->toArray();
    }

    private function getRelationships(Model $resource, array $relations): array
    {
        foreach ($relations as $relation) {
            $collectData = $resource->{$relation};

            if ($relation == 'people' || $relation == 'businesses') {
                $collectData = $resource->{$relation}()->has('parentParts')->get();
            }

            $relationships[Str::kebab($relation)] = [
                'data' => $this->getRelationData($collectData),
            ];
        }

        return $relationships ?? [];
    }

    private function getRelationData($relation): array
    {
        if ($relation instanceof Collection) {
            return $relation->map(function ($item) {
                return [
                    'type' => $item->type,
                    'id' => $item->id,
                ];
            })->toArray();
        }

        return [
            'type' => $relation->type,
            'id' => $relation->id,
        ];
    }

    private function getAttributes(Model $resource): array
    {
        switch (data_get($resource, 'type')) {
            case 'people':
                return [
                    'first-name' => data_get($resource, 'first_name'),
                    'last-name' => data_get($resource, 'last_name'),
                ];

                break;

            case 'parts':
                return ['priority' => data_get($resource, 'priority')];

                break;

            case 'businesses':
                return ['business-legal-name' => data_get($resource, 'business_legal_name')];

                break;

            default:
                return [];

                break;
        }
    }
}
