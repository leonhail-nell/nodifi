<?php

namespace App\Nodifi\Lenders\Morris;

use App\Http\Controllers\BoxController;
use App\Http\Controllers\EmailController;
use App\Http\Controllers\GeneratePDFController;
use App\Http\Helpers\DataHelpers;
use App\Nodifi\Enum\ApplicantType;
use App\Nodifi\Lenders\BaseApi;
use App\Nodifi\Lenders\Contracts\SubmitsApplications;
use App\Nodifi\Lenders\Credentials\Credentials;
use App\Nodifi\Lenders\Credentials\Morris\Morris as MorrisCredentials;
use App\Nodifi\Lenders\Traits\CommonHelper;
use App\Nodifi\MakeFile\pdf\ApplicationPdf;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubmitApplication extends BaseApi implements SubmitsApplications
{
    use CommonHelper;

    public string $endpoint = '';

    private array $request = [];

    private MorrisCredentials $credentials;

    protected function runLender()
    {
        try {
            $this->credentials = Credentials::forApplication($this->application);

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
        /** @var \App\Models\Application\Purchase */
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

    protected function setApiUrl(): void
    {
    }

    protected function loadRelatedEnums(): void
    {
    }

    protected function filename(): string
    {
        return vsprintf('application_%s_%s.pdf', [
            Str::of($this->application->calculation->application_name)->lower()->snake(),
            now()->format('YmdHis'),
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
        /** @var \App\Http\Controllers\BoxController */
        $box = tap(App::make(BoxController::class), fn (BoxController $box) => $box->upload(new Request([
            'upload_files' => $files->map(fn ($file) => Storage::path($file))->toArray(),
            'folder_id' => $this->application->box->folder,
        ])));

        // Check that the files in Box are the same as our source files. If there are
        // no differences this means that each file we expected to be uploaded was
        // was uploaded, therefore we should remove the temp files from storage.
        $files->map(fn ($path) => basename($path))->diff(
            collect(data_get($box->getFilesInFolder($this->application->box->folder), 'entries'))->pluck('name')
        )->tap(function (Collection $uploaded) use ($files) {
            if ($uploaded->isEmpty()) {
                $files->each(fn ($file) => Storage::delete($file));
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
            'attachment' => $files->map(fn ($filePath) => "app/{$filePath}")->toArray(),
        ]))->sendMail();
    }

    /**
     * Determine the Applicant based on the primary applicant type.
     *
     * @return \App\Models\Application\Business|\App\Models\Application\Person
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
