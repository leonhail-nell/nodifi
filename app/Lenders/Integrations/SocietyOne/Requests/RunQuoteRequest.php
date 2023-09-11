<?php

namespace App\Lenders\Integrations\SocietyOne\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\Integrations\SocietyOne\Connectors\SocietyOneConnector;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\MaritalStatus;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\Purpose;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\ResidenceType;
use App\Lenders\Integrations\SocietyOne\Enum\Lookups\Term;
use App\Lenders\Requests\LenderQuoteRequest;
use App\Models\Application\ConnectorType;
use App\Models\Application\Person;
use Illuminate\Validation\Rule;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class RunQuoteRequest extends LenderQuoteRequest implements ShouldTraceRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultHeaders(): array
    {
        $credentials = Credentials::forApplicationQuote(
            $this->application,
            ConnectorType::firstWhere('slug', ConnectorType::SOCIETY_ONE)
        );

        return [
            'x-aggregator-id' => $credentials->aggregatorId,
            'x-broker-id' => $credentials->brokerId,
            'x-api-key' => $credentials->apiKey,
        ];
    }

    public function defaultData(): array
    {
        return $this->payload();
    }

    public function defineEndpoint(): string
    {
        return '/get-rate-estimate';
    }

    protected function castToDto(SaloonResponse $response): RunQuoteResponse
    {
        return RunQuoteResponse::fromSocietyOne($response->json());
    }

    protected function originationFee(?float $requestedBrokerFee): float
    {
        return (float) min(990, $requestedBrokerFee ?: 0);
    }

    protected function payload(): array
    {
        $applicant = $this->applicant();
        $occupancy = $this->occupancy($applicant);
        $income = $this->income($applicant);

        return [
            'loan' => [
                'amount' => $this->application->loan->requested_required_loan_amount,
                'purpose' => Purpose::fromNodifi($this->application->loan->personal_loan_reason)->label ?? null,
                'term' => (int) (Term::fromNodifi($this->application->loan->requested_term_months)->label ?? null),
                'repaymentFrequency' => 'Monthly',
                'brokerServiceFee' => $this->originationFee($this->application->loan->requested_broker_fee),
            ],
            'applicant' => [
                'creditScore' => $applicant->comprehensive_credit_score,
                'relationshipStatus' => MaritalStatus::fromNodifi($applicant->marital_status)->label ?? null,
            ],
            'residential' => [
                'residenceType' => ResidenceType::fromNodifi($occupancy->residential_situation)->label ?? null,
                'timeAtAddressMonths' => $this->inMonths($occupancy->estimated_term_in_months, $occupancy->start_date),
                'timeAtAddressYears' => $this->inYears($occupancy->estimated_term_in_months, $occupancy->start_date),
            ],
            'employment' => [
                'occupation' => 'Manager',
                'currentEmploymentTimeMonths' => $this->inMonths(null, $income->start_date),
                'currentEmploymentTimeYears' => $this->inYears(null, $income->start_date),
            ],
        ];
    }

    protected function rules(): array
    {
        return [
            'loan.amount' => [
                'required',
                'gte:5000',
                'lte:50000',
            ],
            'loan.purpose' => [
                'required',
            ],
            'loan.term' => [
                'required',
                Rule::in([2, 3, 5, 7]),
            ],
            'loan.repaymentFrequency' => [
                'required',
            ],
            'applicant.creditScore' => [
                'required',
            ],
            'applicant.relationshipStatus' => [
                'required',
            ],
            'residential.residenceType' => [
                'required',
            ],
            'residential.timeAtAddressMonths' => [
                'required',
            ],
            'residential.timeAtAddressYears' => [
                'required',
            ],
            'employment.currentEmploymentTimeMonths' => [
                'required',
            ],
            'employment.currentEmploymentTimeYears' => [
                'required',
            ],
        ];
    }

    private function applicant(): Person
    {
        return $this->application->primaryApplicant();
    }
}
