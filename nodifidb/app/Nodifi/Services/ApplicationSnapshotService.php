<?php

namespace App\Nodifi\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Arr;
use Illuminate\Database\Eloquent\Model;
use App\Nodifi\ApplicationInfoService;
use App\Http\Helpers\LeadRelatedDataHelpers;

class ApplicationSnapshotService extends ApplicationInfoService
{
    protected $name = 'application-snapshot';

    protected function setResponseData()
    {
        $this->responseData = array_merge(
            $this->otherDetails(),[
                'partner-selection' => $this->getSelectionInfo('quoted'),
                'actual-selection' => $this->getSelectionInfo('actual'),
            ]
        );

        if ($this->application->isConsumer()) {
            $this->responseData['finance-position'] = $this->getFinancePosition();
        } else {
            $this->responseData['role-tree'] = $this->getRoleTree();
        }
    }

    private function otherDetails(): array
    {
        return[
            'primary-applicant' => data_get($this->application, 'calculation.application_name'),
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
            $fields = array_merge(['quoted-lender-selected', 'requested-required-loan-amount'],$fields);
            $selectionSummary = $this->summarise($this->loan, $fields);
        } else {
            $selectionSummary = array_merge(
                $this->selectedLenderLogo(),
                $this->summarise($this->loan, $fields)
            );
        }
        
        return array_merge(
            $selectionSummary,
            $this->totalCommission([$prefix.'_broker_fee', $prefix.'_broker_commission_inc_gst'], $prefix)
        );
    }

    private function getRoleTree(): array
    {
        $primaryApplicant = data_get($this->application, 'calculation.primary_applicant_type');
        $relations = ['kind', 'parentParts', 'childParts'];

        if ($primaryApplicant == 'people') {
            array_pop($relations);
        }

        return [
            'data' => $this->getResourceData($this->application->{$primaryApplicant}, $relations),
            'included' => $this->getResourceData($this->application->parts, ['kind', 'parent', 'child']),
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
        $relationships = [];
        foreach ($relations as $relation) {
            array_push($relationships, [
                Str::kebab($relation) => [
                    'data' => $this->getRelationData($resource->{$relation}),
                ],
            ]);
        }

        return $relationships;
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
        switch ($resource->type) {
            case 'people':
                return [
                    'first_name' => $resource->first_name,
                    'last_name' => $resource->last_name,
                ];
            break;
            case 'parts':
                return ['priority' => $resource->priority];
            break;
            case 'businesses':
                return ['business_legal_name' => $resource->business_legal_name];
            break;
            default:
                return [];
            break;
        }
    }
}
