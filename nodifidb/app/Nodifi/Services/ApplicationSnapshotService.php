<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\LeadRelatedDataHelpers;
use App\Nodifi\ApplicationInfoService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class ApplicationSnapshotService extends ApplicationInfoService
{
    protected $name = 'application-snapshot';

    protected function setResponseData()
    {
        $this->responseData = $this->otherDetails();

        $partnerSelection = $this->summarise($this->loan, [
            'quoted-lender-selected',
            'requested-required-loan-amount',
            'quoted-broker-fee',
            'quoted-term-months',
            'quoted-broker-commission-inc-gst',
            'quoted-monthly-payments',
            'quoted-balloon',
        ]);

        $partnerSelection = array_merge($partnerSelection, $this->totalCommission(['quoted_broker_fee','quoted_broker_commission_inc_gst']));

        $actualSelection = $this->summarise($this->loan, [
                'actual-required-loan-amount',
                'actual-broker-fee',
                'actual-term-months',
                'actual-broker-commission-inc-gst',
                'actual-monthly-payments',
                'actual-balloon',
        ]);

        $actualSelection = array_merge($this->selectedLenderLogo(), $actualSelection);

        $this->responseData = array_merge($this->responseData, [
            'partner-selection' => $partnerSelection,
            'actual-selection' => $actualSelection,
        ]);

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
