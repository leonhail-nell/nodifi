<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Enums\PpsrFileDescription;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\ObtainSearchCertificateBodyData;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use App\Equifax\SaloonRequests\PpsrObtainSearchCertificateRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\PpsrDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Saloon\Exceptions\Request\RequestException;

class PpsrObtainSearchCertificate implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public PpsrDetail $ppsrDetail,
    ) {}

    public function handle(): void
    {
        try {
            $response = (new PpsrObtainSearchCertificateRequest(
                ObtainSearchCertificateBodyData::fromPpsrDetailModel($this->ppsrDetail),
                $this->ppsrDetail->equifaxReport
            ))->send()->dto();

            $this->ppsrDetail->update([
                'search_certificate_number' => $response->searchCertificateNumber,
            ]);

            if (blank($response->searchCertificateFile)) {
                PpsrRetrieveSearchCertificate::dispatch($this->ppsrDetail);

                return;
            }

            $filePath = "equifax/ppsr/{$this->ppsrDetail->equifaxReport->id}/{$response->searchCertificateFileName}";
            $this->ensureFilePathExists($filePath, base64_decode($response->searchCertificateFile));

            $this->ppsrDetail->equifaxReport->ppsrDetails()->update([
                'description' => PpsrFileDescription::SearchCertificate->value,
                'file_path' => $filePath,
                'file_size' => Storage::size($filePath),
                'search_certificate_number' => $response->searchCertificateNumber,
            ]);

            $this->ppsrDetail->equifaxReport->fill([
                'status' => Status::Complete,
            ]);
        } catch (RequestException $e) {
            $this->ppsrDetail->equifaxReport->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        } catch (PpsrException $e) {
            $this->ppsrDetail->equifaxReport->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }

        $this->ppsrDetail->equifaxReport->save();
    }

    public function ensureFilePathExists($filePath, $fileContents)
    {
        if (Storage::directoryMissing("equifax/ppsr/{$this->ppsrDetail->equifaxReport->id}")) {
            Storage::makeDirectory("equifax/ppsr/{$this->ppsrDetail->equifaxReport->id}");
        }

        if (Storage::fileMissing($filePath)) {
            Storage::put($filePath, $fileContents, [
                'ContentType' => 'application/pdf',
            ]);
        }
    }
}
