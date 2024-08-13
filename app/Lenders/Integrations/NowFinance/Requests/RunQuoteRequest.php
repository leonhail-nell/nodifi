<?php

namespace App\Lenders\Integrations\NowFinance\Requests;

use App\Lenders\Contracts\ShouldTraceRequest;
use App\Lenders\Credentials\Credentials;
use App\Lenders\DataTransferObjects\RunQuoteResponse;
use App\Lenders\Integrations\NowFinance\Connectors\NowFinanceConnector;
use App\Lenders\Requests\LenderQuoteRequest;
use App\Models\Application\ConnectorType;
use App\Nodifi\Enum\Values\Lookups\NowFinance\BillingFrequency;
use Illuminate\Validation\Rule;
use Saloon\Contracts\Authenticator;
use Saloon\Contracts\Body\HasBody;
use Saloon\Contracts\Response;
use Saloon\Enums\Method;
use Saloon\Http\Auth\TokenAuthenticator;
use Saloon\Traits\Body\HasJsonBody;

class RunQuoteRequest extends LenderQuoteRequest implements HasBody, ShouldTraceRequest
{
    use HasJsonBody;

    protected ?string $connector = NowFinanceConnector::class;

    protected Method $method = Method::POST;

    public function defaultAuth(): ?Authenticator
    {
        $credentials = Credentials::forApplicationQuote(
            $this->application,
            ConnectorType::firstWhere('slug', ConnectorType::NOW_FINANCE)
        );

        return new TokenAuthenticator($credentials->tokenKey);
    }

    public function resolveEndpoint(): string
    {
        return '/getCustomerRate';
    }

    public function createDtoFromResponse(Response $response): mixed
    {
        return RunQuoteResponse::fromNowFinance($response->json());
    }

    protected function originationFee(): float
    {
        switch ($amount = $this->application->loan->requested_required_loan_amount) {
            case $amount >= 5000 && $amount <= 7999:
                $criteriaBasedFee = 550;

                break;

            case $amount >= 8000 && $amount <= 9999:
                $criteriaBasedFee = 880;

                break;

            case $amount >= 10000 && $amount <= 19999:
                $criteriaBasedFee = 990;

                break;

            case $amount >= 20000 && $amount <= 50000:
                $criteriaBasedFee = 1650;

                break;

            default:
                $criteriaBasedFee = 1990;

                break;
        }

        return min($this->application->loan->requested_broker_fee ?: 0, $criteriaBasedFee);
    }

    protected function defaultBody(): array
    {
        return [
            'score' => $this->application->primaryApplicant()->comprehensive_credit_score,
            'loan_amount' => $this->application->loan->requested_required_loan_amount,
            'term_in_months' => $this->application->loan->requested_term_months,
            'billing_frequency' => BillingFrequency::fromNodifi($this->application->loan->requested_payment_frequency)->label ?? null,
            'origination_fee' => $this->originationFee(),
        ];
    }

    protected function rules(): array
    {
        return [
            'score' => [
                'required',
                'integer',
            ],
            'loan_amount' => [
                'required',
                'integer',
                'min:8000',
                'max:40000',
            ],
            'term_in_months' => [
                'required',
                Rule::in([
                    18,
                    24,
                    36,
                    48,
                    60,
                    72,
                    84,
                ]),
            ],
            'billing_frequency' => [
                'required',
                Rule::in([
                    'weekly',
                    'fortnightly',
                ]),
            ],
        ];
    }
}
