<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Plenti\Requests;

use App\Http\Helpers\Nodifi\Api\ProxyHelpers;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Credentials\Exceptions\CredentialsException;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\Integrations\Plenti\Credentials\Unsecured;
use App\Nodifi\Enum\Values\Lookups\Plenti\EmploymentType;
use App\Nodifi\Enum\Values\Lookups\Plenti\OwnershipStatus;
use App\Nodifi\Enum\Values\Lookups\Plenti\Purpose;
use App\Nodifi\Support\OriginationFee;
use Illuminate\Validation\Rule;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class RunQuoteRequest extends \App\Lenders\Requests\LenderQuoteRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = PlentiConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultData(): array
    {
        return $this->payload();
    }

    public function defaultHeaders(): array
    {
        try {
            $credentials = Credentials::forApplication($this->application);
        } catch(CredentialsException $e) {
            $credentials = Unsecured::default();
        } finally {
            return [
                'partnerId' => $credentials->partnerId,
            ];
        }
    }

    public function defineEndpoint(): string
    {
        return '/FinanceQuote/application/quote';
    }

    protected function castToDto(SaloonResponse $response): RunQuoteResponse
    {
        return RunQuoteResponse::fromPlenti($response->json(), [
            'term' => $this->application->loan->requested_term_months,
        ]);
    }

    protected function payload(): array
    {
        $primaryApplicant = $this->application->primaryApplicant();
        $income = $primaryApplicant->incomes()->firstWhere('income_situation', 'Current');
        $occupancy = $this->occupancy($primaryApplicant);

        return [
            'experience' => 'Standard',
            'applicant' => [
                'creditScore' => $primaryApplicant->comprehensive_credit_score,
            ],
            'loan' => [
                'amount' => $this->application->loan->requested_required_loan_amount,
                'purpose' => Purpose::fromNodifi($this->application->loan->personal_loan_reason)->label ?? null,
                'securedLoan' => false,
            ],
            'employment' => [
                'employmentType' => EmploymentType::fromNodifi($income->employment_job_status)->label ?? null,
                'years' => round(ProxyHelpers::getTimeInEmploymentMonths($income) / 12),
                'months' => round(ProxyHelpers::getTimeInEmploymentMonths($income)),
                'isCurrent' => true,
            ],
            'housing' => [
                'ownershipStatus' => OwnershipStatus::fromNodifi($occupancy->residential_situation)->label ?? null,
            ],
            'extraFields' => [
                'brokerage' => OriginationFee::make(
                    $this->application->loan->requested_required_loan_amount,
                    $this->application->loan->requested_broker_fee,
                )->originationFee(),
            ],
            'platform' => 'Retail',
        ];
    }

    protected function rules(): array
    {
        return [
            'experience' => [
                'required',
                Rule::in([
                    'Standard',
                    'Green',
                    'InterestOnly',
                    'FixedCapital',
                    'Bullet',
                    'LightTouchMinorPurchase',
                    'BusinessFinance',
                    'LegalLoan',
                    'SARenewableEnergy',
                ]),
            ],
            'applicant' => [
                'required',
                'array:creditScore',
            ],
            'applicant.creditScore' => [
                'required',
                'integer',
            ],
            'loan' => [
                'required',
                'array:amount,purpose,securedLoan',
            ],
            'loan.amount' => [
                'required',
                'numeric',
            ],
            'loan.purpose' => [
                'required',
                Rule::in([
                    'DebtConsolidation',
                    'Car',
                    'HomeImprovement',
                    'Holiday',
                    'Wedding',
                    'ProfessionalServiceFees',
                    'Business',
                    'Investment',
                    'FuneralExpenses',
                    'SolarBattery',
                    'MedicalDental',
                    'Boat',
                    'Other',
                ]),
            ],
            'loan.securedLoan' => [
                'required',
                'boolean',
            ],
            'employment' => [
                'required',
                'array:employmentType,years,months,isCurrent',
            ],
            'employment.employmentType' => [
                'required',
                'string',
            ],
            'employment.years' => [
                'required',
                'integer',
            ],
            'employment.months' => [
                'required',
                'integer',
            ],
            'employment.isCurrent' => [
                'required',
                'boolean',
            ],
            'housing' => [
                'required',
                'array:ownershipStatus',
            ],
            'housing.ownershipStatus' => [
                'required',
                'string',
            ],
            'extraFields' => [
                'required',
                'array:brokerage',
            ],
            'extraFields.brokerage' => [
                'required',
                'numeric',
            ],
            'platform' => [
                'required',
                Rule::in([
                    'Retail',
                    'Wholesale',
                ]),
            ],
        ];
    }
}
