<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use App\Equifax\SaloonRequests\PpsrSoapRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Saloon\Exceptions\Request\RequestException;

class SubmitPpsr implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $report,
        public PpsrSoapRequest $request,
    ) {
    }

    public function handle()
    {
        $this->report->update([
            'status' => Status::Running,
            'request' => $this->request->body(),
        ]);

        try {
            $response = $this->request->send();
            $dto = $response->dto();

            $this->report->update([
                'equifax_id' => $response->transactionReferenceId(),
                'response' => $response->body(),
            ]);

            $ppsrDetail = $this->report->ppsrDetails()->create([
                'search_number' => $dto->searchNumber,
                'search_certificate_number' => $dto->searchCertificateNumber,
                'description' => 'Search Certificate',
            ]);

            collect($dto->attachments)->filter()->map(function ($attachment) {
                $this->report->ppsrDetails()->create([
                    'registration_number' => $attachment['registrationNumber'],
                ]);
            });

            if (blank($dto->searchCertificateFile)) {
                PpsrObtainSearchCertificate::dispatch($ppsrDetail);

                return;
            }

            $filePath = "equifax/ppsr/{$this->report->id}/{$dto->searchCertificateFileName}";
            $this->ensureFilePathExists($filePath, base64_decode($dto->searchCertificateFile));

            $ppsrDetail->update([
                'file_path' => $filePath,
                'file_size' => Storage::size($filePath),
            ]);

            $this->report->fill([
                'status' => Status::Complete,
            ]);
        } catch (RequestException $e) {
            $this->report->fill([
                'equifax_id' => $e->getResponse()->equifaxId(),
                'status' => Status::Failed,
                'response' => $e->getResponse()->body(),
            ]);
        } catch (PpsrException $e) {
            $this->report->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }

        $this->report->save();
    }

    public function ensureFilePathExists($filePath, $fileContents)
    {
        if (Storage::directoryMissing("equifax/ppsr/{$this->report->id}")) {
            Storage::makeDirectory("equifax/ppsr/{$this->report->id}");
        }

        if (Storage::fileMissing($filePath)) {
            Storage::put($filePath, $fileContents, [
                'ContentType' => 'application/pdf',
            ]);
        }
    }
}
