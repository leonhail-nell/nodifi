<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Enums\PpsrFileDescription;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\ObtainSearchCertificateBodyData;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use App\Equifax\SaloonRequests\PpsrSoapRequest;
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
        throw_unless(filled($equifaxReport = $this->ppsrDetail->equifaxReport) && filled($user = $equifaxReport->user));

        try {
            $response = (new PpsrSoapRequest(
                ObtainSearchCertificateBodyData::fromPpsrDetailModel($this->ppsrDetail),
                $equifaxReport->id,
                $user,
            ))->send()->dto();

            $this->ppsrDetail->update([
                'search_certificate_number' => $response->searchCertificateNumber,
            ]);

            if (blank($response->searchCertificateFile)) {
                PpsrRetrieveSearchCertificate::dispatch($this->ppsrDetail);

                return;
            }

            $filePath = "equifax/ppsr/{$equifaxReport->id}/{$response->searchCertificateFileName}";
            $this->ensureFilePathExists(
                directoryPath: "equifax/ppsr/{$equifaxReport->id}",
                filePath: $filePath,
                fileContents: base64_decode($response->searchCertificateFile)
            );

            $equifaxReport->ppsrDetails()->update([
                'description' => PpsrFileDescription::SearchCertificate->value,
                'file_path' => $filePath,
                'file_size' => Storage::size($filePath),
                'search_certificate_number' => $response->searchCertificateNumber,
            ]);

            $equifaxReport->fill([
                'status' => Status::Complete,
            ]);
        } catch (RequestException $e) {
            $equifaxReport->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        } catch (PpsrException $e) {
            $equifaxReport->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }

        $equifaxReport->save();
    }

    private function ensureFilePathExists(string $directoryPath, string $filePath, string $fileContents): void
    {
        if (Storage::directoryMissing($directoryPath)) {
            Storage::makeDirectory($directoryPath);
        }

        if (Storage::fileMissing($filePath)) {
            Storage::put($filePath, $fileContents, [
                'ContentType' => 'application/pdf',
            ]);
        }
    }
}
