<?php

namespace App\Nodifi\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Database\Eloquent\Model;
use App\Traits\FinancialObjectsTotalCalculation;
use App\Nodifi\Service;
use App\Models\Application\Loan;
use App\Models\Application\Lender;
use App\Models\Application\Application;
use App\Http\Helpers\LeadRelatedDataHelpers;

class ApplicationSnapshotService extends Service
{
    use FinancialObjectsTotalCalculation;

    protected $name = 'application-snapshot';

    public ?Application $application;
    public ?Loan $loan;

    protected function runService()
    {
        $this->application = Application::where('guid', $this->data('data.application'))->firstOrFail();
        $this->loan = $this->application->loan;

        abort_unless(
            $this->application->accessible('update'),
            403,
            'Forbidden Access. You cannot run this service. You do not own nor have access to this application.'
        );

        $this->responseData = $this->otherDetails();

        $partnerSelection = $this->getResourceSummary($this->loan, [
            'quoted-lender-selected',
            'requested-required-loan-amount',
            'quoted-broker-fee',
            'quoted-term-months',
            'quoted-broker-commission-inc-gst',
            'quoted-monthly-payments',
            'quoted-balloon',
        ]);

        $partnerSelection = array_merge($partnerSelection, ['total-commission' => $this->getTotalCommission($this->loan)]);

        $actualSelection = $this->getResourceSummary($this->loan, [
                'actual-required-loan-amount',
                'actual-broker-fee',
                'actual-term-months',
                'actual-broker-commission-inc-gst',
                'actual-monthly-payments',
                'actual-balloon',
        ]);

        $lender = Lender::fromQuoteAlgorithmSlug(data_get($this->loan, 'selected_lender_quote_algorithm_slug'));

        $actualSelection = array_merge(['selected-lender-logo' => data_get($lender, 'logo')], $actualSelection);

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

    private function totalGeneralExpenses()
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')->doesnthave('liabilities')->get());
    }

    private function totalFinancialExpenses()
    {
        return $this->getTotalExpenses($this->application->expenses()->has('kind')
                                            ->whereHas('liabilities', fn ($query) => $query->has('kind'))
                                            ->get());
    }

    private function otherDetails(): array
    {
        return[
            'primary-applicant' => data_get($this->application, 'calculation.application_name'),
            'application-type' => data_get($this->application, 'calculation.application_type'),
            'app-loan-type' => data_get($this->application, 'calculation.app_loan_type'),
            'app-submission-type' => LeadRelatedDataHelpers::setSubmissionType($this->application),
        ];
    }
    
    private function getFinancePosition(): array
    {
        $totalIncome = $this->application->people()->get()->mapWithKeys(function ($item) {
            return [$item->first_name.' '.$item->last_name => $this->getTotalIncome($item->incomes()->has('kind')->get())];
        })->slice(0, 2)->toArray();
        
        return [
            'servicing' => [
                'total-income' => $totalIncome,
                'total-expenses' => [
                    'general-expense' => $this->totalGeneralExpenses(),
                    'financial-expense' => $this->totalFinancialExpenses(),
                ],
                'total-surplus' => data_get($this->application, 'loan.actual_monthly_payments') ?: 0,
            ],
            'asset-position' => [
                'total-assets' => $this->getTotalAssets($this->application->assets()->has('kind')->get()),
                'total-liabilities' => $this->getTotalLiabilities($this->application->liabilities()->has('kind')->get()),
            ],
        ];
    }

    private function getRoleTree(): array
    {
        $primaryApplicant = data_get($this->application, 'calculation.primary_applicant_type');
        $relations = ['kind', 'parentParts', 'childParts'];
        
        if($primaryApplicant == "people"){
            array_pop($relations);
        }
        
        return [
            'data' => $this->getResourceData($this->application->{$primaryApplicant}, $relations),
            'included' => $this->getResourceData($this->application->parts, ['kind', 'parent', 'child'])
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
        switch($resource->type){
            case 'people':
                return [
                    'first_name' => $resource->first_name,
                    'last_name' => $resource->last_name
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
