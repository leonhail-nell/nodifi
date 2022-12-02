<?php

namespace App\Nodifi\Lenders\Requests\SocietyOne;

use App\Models\Application\Person;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\MaritalStatus;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Purpose;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\ResidenceType;
use App\Nodifi\Enum\Values\Lookups\SocietyOne\Term;
use App\Nodifi\Lenders\Connectors\SocietyOneConnector;
use App\Nodifi\Lenders\Credentials\SocietyOne\Personal;
use App\Nodifi\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Nodifi\Lenders\Requests\LenderQuoteRequest;
use Illuminate\Validation\Rule;
use Sammyjo20\Saloon\Constants\Saloon;
use Sammyjo20\Saloon\Http\SaloonResponse;
use Sammyjo20\Saloon\Traits\Plugins\CastsToDto;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class RunQuoteRequest extends LenderQuoteRequest
{
    use CastsToDto;
    use HasJsonBody;

    protected ?string $connector = SocietyOneConnector::class;

    protected ?string $method = Saloon::POST;

    public function defaultHeaders(): array
    {
        $credentials = Personal::default();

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
                Rule::in(2, 3, 5, 7),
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
