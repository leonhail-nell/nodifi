<?php

namespace App\Lenders\Integrations\Morris;

use App\Box\Box;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\GeneratePDFController;
use App\Http\Helpers\DataHelpers;
use App\Lenders\CommonHelper;
use App\Lenders\Contracts\SubmitsApplications;
use App\Lenders\Credentials\Credentials;
use App\Lenders\Integrations\Morris\Credentials\Morris;
use App\Lenders\SubmitApplication as BaseSubmitApplication;
use App\Models\Application\Business;
use App\Models\Application\Lender;
use App\Models\Application\Person;
use App\Models\Application\Purchase;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\MakeFile\pdf\ApplicationPdf;
use Exception;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Saloon\Http\Request;
use Saloon\Http\Response;

class SubmitApplication extends BaseSubmitApplication implements SubmitsApplications
{
    use CommonHelper;

    public string $endpoint = '';

    protected array $request = [];

    /** @var Morris */
    protected Credentials $credentials;

    /**
     * We implement these three methods to adhere to the LenderSubmitApplication contract,
     * however, Morris is a special situation where we send a manual PDF to the lender.
     * This does affords us consistency of connector and lender submission handling.
     */
    protected function lender(): ?Lender
    {
        return new Lender();
    }

    protected function makeRequest(): ?Request
    {
        return new class() extends Request
        {
            public function resolveEndpoint(): string
            {
                return '';
            }
        };
    }

    protected function responseId(Response $response): string
    {
        return '';
    }

    protected function runLender()
    {
        try {
            $this->application->load(['calculation', 'purchases', 'loan']);

            $this->setRequest();
            $this->setPayload();
            $this->generateSubmissionPdf();
            $this->submitApplicationFiles();

            $this->saveResponse($this->payload, basename($this->path()));
        } catch (Exception $exception) {
            $this->failed(DataHelpers::makePrettyException($exception));
        }
    }

    /**
     * Build the payload data.
     */
    protected function setPayload(): void
    {
        /** @var Purchase */
        $asset = $this->application->purchases->first();

        $applicant = $this->getApplicant();

        $this->payload = [
            'application' => $this->application,
            'loan_purpose' => $this->application->loan->lender_morris_loan_purpose,
            'credit_history' => $this->application->loan->lender_morris_credit_history,
            'source_of_business' => $this->application->loan->lender_morris_source_of_business,
            'business_description' => $this->application->loan->lender_morris_business_description,
            'actual_total_amount_financed' => $this->application->loan->lender_submission_fields->totalAmountFinanced->toDollars(),
            'income' => $this->getCurrentIncome($applicant->incomes),
            'applicant' => $applicant,
            'formatted_asset' => collect([
                $asset->condition,
                $asset->year_of_manufacture,
                $asset->make,
                $asset->model,
                $asset->variant,
                $asset->fuel_type,
                $asset->transmission,
                $asset->odometer,
                $asset->body_type,
            ])->filter()->implode(' - '),
            'formatted_loan' => collect([
                $this->application->loan->sale_type,
                $this->application->loan->vendor_name,
                $this->application->loan->vendor_phone,
            ])->filter()->implode(' - '),
        ];
    }

    protected function setRequest()
    {
        $this->request = [
            'broker_name' => $this->credentials->brokerName,
            'broker_email' => $this->credentials->brokerEmail,
            'broker_phone' => $this->credentials->brokerPhone,
        ];
    }

    protected function setApiUrl(): void {}

    protected function loadRelatedEnums(): void {}

    protected function filename(): string
    {
        return vsprintf('application_%s_%s.pdf', [
            Str::of($this->application->calculation->application_name)->lower()->snake(),
            now()->format('Ymd'),
        ]);
    }

    protected function path(): string
    {
        return vsprintf('files/%s/morris_%s', [
            $this->application->guid,
            $this->filename(),
        ]);
    }

    protected function boxFolderExists(): bool
    {
        return ! blank(data_get($this->application->box, 'folder'));
    }

    protected function uploadToBox(Collection $files): void
    {
        /** @var Box $box */
        $box = App::make(Box::class);

        $files->each(function (string $path) use ($box) {
            if ($box->uploadFromStorage($path, $this->application->box->folder)) {
                Storage::delete($path);
            }
        });
    }

    private function sendApplicationSubmission(Collection $files): void
    {
        (new EmailController((object) [
            'to' => config('services.morris.morris-submission-email'),
            'cc' => $this->authenticatedUser->email ?? null,
            'subject' => "Submission - {$this->application->calculation->application_name}",
            'body' => [
                'calculationAppName' => $this->application->calculation->application_name,
                'brokerName' => data_get($this->request, 'broker_name'),
                'brokerEmail' => data_get($this->request, 'broker_email'),
                'brokerPhone' => data_get($this->request, 'broker_phone'),
            ],
            'template' => 'emails/templates/morris',
            'attachment' => $files->toArray(),
        ]))->sendMail();
    }

    /**
     * Determine the Applicant based on the primary applicant type.
     *
     * @return Business|Person|null
     */
    private function getApplicant()
    {
        return $this->application->primaryApplicantType() === ApplicantType::business()->value
            ? $this->application->primaryBusiness()
            : $this->application->primaryApplicant();
    }

    private function generateApplicationPDF(): ?string
    {
        return ApplicationPdf::pdf([
            'application-id' => $this->application->id,
            'file' => 'application-pdf',
        ])['data']['file-path'] ?? null;
    }

    private function submitApplicationFiles(): void
    {
        tap($this->prepareSubmissionFiles(), function (Collection $files) {
            $this->sendApplicationSubmission($files);

            if ($this->boxFolderExists()) {
                $this->uploadToBox($files);
            }
        });
    }

    private function generateSubmissionPdf(): void
    {
        GeneratePDFController::generatePDF(
            $this->path(),
            'pdf.morris-submission-pdf',
            array_merge($this->payload, $this->request),
            $this->application
        );
    }

    private function prepareSubmissionFiles(): Collection
    {
        return collect(Storage::allFiles("files/{$this->application->guid}"))
            ->filter(fn ($file) => Str::startsWith(basename($file), 'morris'))
            ->merge($this->generateApplicationPDF())
            ->filter();
    }
}
