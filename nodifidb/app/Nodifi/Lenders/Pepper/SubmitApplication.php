<?php

namespace App\Nodifi\Lenders\Pepper;

use App\Http\Helpers\DataHelpers;
use App\Nodifi\Enum\Values\Lookups\Pepper\SupplierType;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\Pepper\Pepper as PepperCredentials;
use App\Nodifi\Lenders\Traits\Pepper;
use Exception;
use Illuminate\Support\Arr;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use Pepper;

    public string $endpoint = 'applications/consumer';

    protected PepperCredentials $credentials;

    protected ?string $connector = PepperConnector::class;

    private $request;

    private string $termGroup = 'pepper-asset-submission';

    protected function runLender()
    {
        try {
            $this->credentials = Credentials::forApplication($this->application);

            $this->setPayload();

            $this->setRequest();

            $response = $this->post($this->request, $this->endpoint);

            $response = is_array($response) ? $response : json_decode($response, true);

            if (blank(data_get($response, 'application.applicationNo'))) {
                $this->failed(json_encode(data_get($response, 'message')));

                return;
            }

            $this->saveResponse($response, data_get($response, 'application.applicationNo'));
        } catch (Exception $exception) {
            $this->failed(DataHelpers::makePrettyException($exception));
        }
    }

    protected function setRequest(): void
    {
        $this->request = [
            'headers' => [
                'Authorization' => 'Basic '.base64_encode(vsprintf('%s:%s', [
                    $this->credentials->clientId,
                    $this->credentials->clientSecret,
                ])),
                'Content-Type' => 'application/json',
            ],
            'json' => $this->payload,
        ];
    }

    protected function setPayload(): void
    {
        $this->loadApplicationResources();

        $loan = $this->application->loan;
        $incomes = $this->application->incomes->filter->isCurrent();
        $expense = $this->application->expenses->first->isLivingExpenses();
        $expensesLiability = $this->application->expenses->reject->isLivingExpenses();

        $termSlugs = data_get($this->enums, "terms.{$this->loanType}");

        $appInfo = [
            'loanWriter' => $this->credentials->loanWriter,
            'merchant' => $this->credentials->merchant,
            'riskTier' => $loan->lender_pepper_risk_tier,

            'supplierType' => optional(SupplierType::fromNodifi($loan->sale_type))->value,
            'messageToCreditAnalyst' => $loan->submission_comments,

            'serviceability' => [
                'income' => $this->getIncome($incomes),
                'basicExpenses' => $this->getBasicExpenses($expense),
                'otherExpenses' => $this->getOtherExpenses($expense, $expensesLiability),
                'applicantAssets' => $this->getApplicantAssets($this->application->assets),
                'liabilities' => $this->getLiabilities($this->application->liabilities),
            ],

            'financialDetails' => $this->getFinancialDetails($loan),
            'assets' => $this->getAssets($this->application->purchases),
        ];

        $applicantsInfo = $this->getApplicants($this->application->people);
        $termsAndCondition = $this->commit($this->application, $this->termGroup, $termSlugs);

        $privacyFlagTerm = data_get($termsAndCondition, 'privacyFlag');

        data_fill(
            $applicantsInfo, 'primaryIndividualApplicant.privacyFlag',
            $privacyFlagTerm
        );

        if (! is_null(data_get($applicantsInfo, 'additionalIndividualApplicant'))) {
            data_fill(
                $applicantsInfo, 'additionalIndividualApplicant.privacyFlag',
                $privacyFlagTerm
            );
        }

        if (! is_null($applicationNo = $this->getApplicationNo($this->application->lenderSubmissions))) {
            data_fill($appInfo, 'applicationNo', $applicationNo);
        }

        $this->payload = array_merge(
            Arr::except($termsAndCondition, 'privacyFlag'),
            $appInfo,
            $applicantsInfo,
        );
    }

    private function loadApplicationResources()
    {
        $this->application->with([
            'loan',
            'lenderSubmissions',
            'people',
            'incomes',
            'expenses' => fn ($query) => $query->with(['liabilities', 'kind']),
            'liabilities' => fn ($query) => $query->with(['expenses', 'kind']),
            'assets',
        ])->first();
    }
}
