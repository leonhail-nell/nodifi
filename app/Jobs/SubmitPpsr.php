<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Enums\PpsrFileDescription;
use App\Equifax\Enums\SearchMethod;
use App\Equifax\Enums\Status;
use App\Equifax\Ppsr\Data\RegistrationNumberBodyData;
use App\Equifax\Ppsr\Data\Responses\SearchResultData;
use App\Equifax\Ppsr\Data\SerialNumberBodyData;
use App\Equifax\Ppsr\Exceptions\PpsrException;
use App\Equifax\SaloonRequests\PpsrSoapRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use App\Models\Application\PpsrDetail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Saloon\Exceptions\Request\RequestException;

final class SubmitPpsr implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $report,
    ) {}

    public function handle(): void
    {
        $request = $this->createPpsrRequest($this->report);

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->body(),
        ]);

        try {
            /** @var \App\Equifax\Responses\EquifaxResponse */
            $response = $request->send();
            $dto = $response->dto();

            $this->report->update([
                'equifax_id' => $response->transactionReferenceId(),
                'response' => $response->body(),
            ]);

            $filePath = "equifax/ppsr/{$this->report->id}/{$dto->searchCertificateFileName}";
            $this->ensureFilePathExists($filePath, base64_decode($dto->searchCertificateFile ?: ''));

            $ppsrDetail = $this->ensurePpsrDetailsExists($dto, $filePath);

            PpsrObtainSearchCertificate::dispatchIf(blank($dto->searchCertificateFile), $ppsrDetail);

            $this->report->fill([
                'status' => Status::Complete,
            ]);
        } catch (RequestException $e) {
            /** @var \App\Equifax\Responses\EquifaxResponse */
            $response = $e->getResponse();

            $this->report->fill([
                'equifax_id' => $response->equifaxId(),
                'status' => Status::Failed,
                'response' => $response->body(),
            ]);
        } catch (PpsrException $e) {
            $this->report->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }

        $this->report->save();
    }

    private function ensureFilePathExists($filePath, $fileContents)
    {
        if (blank($fileContents)) {
            return;
        }

        if (Storage::directoryMissing("equifax/ppsr/{$this->report->id}")) {
            Storage::makeDirectory("equifax/ppsr/{$this->report->id}");
        }

        if (Storage::fileMissing($filePath)) {
            Storage::put($filePath, $fileContents, [
                'ContentType' => 'application/pdf',
            ]);
        }
    }

    private function ensurePpsrDetailsExists(SearchResultData $dto, string $filePath): PpsrDetail
    {
        // @phpstan-ignore-next-line
        return $this->report->ppsrDetails()->createMany(
            $dto->registrations->map(function ($registration) use ($dto, $filePath) {
                return $this->mapPpsrDetails($dto, $filePath, $registration->toArray());
            })->toCollection()->whenEmpty(function (Collection $ppsrDetails) use ($dto, $filePath) {
                return $ppsrDetails->push($this->mapPpsrDetails($dto, $filePath));
            })
        )->first();
    }

    private function mapPpsrDetails(SearchResultData $dto, string $filePath, array $registration = []): array
    {
        return [
            'registration_number' => $registration['registrationNumber'] ?? null,
            'restriction_detail' => $registration['restrictionDetail'] ?? null,
            'search_number' => $dto->searchNumber,
            'search_certificate_number' => $dto->searchCertificateNumber,
            'description' => PpsrFileDescription::SearchCertificate->value,
            'file_path' => $dto->searchCertificateFile ? $filePath : null,
            'file_size' => $dto->searchCertificateFile ? Storage::size($filePath) : null,
        ];
    }

    private function createPpsrRequest(EquifaxReport $report): PpsrSoapRequest
    {
        throw_unless(
            filled($search = SearchMethod::tryFromNull($report->form_request['searchMethod'] ?? null)) && filled($user = $report->user),
            new InvalidArgumentException('Invalid request type')
        );

        $requestBody = match ($search) {
            SearchMethod::RegistrationNumber => RegistrationNumberBodyData::fromEquifaxReport($report),
            SearchMethod::SerialNumber => SerialNumberBodyData::fromEquifaxReport($report),
        };

        return new PpsrSoapRequest(
            requestBody: $requestBody,
            clientReference: $report->id,
            user: $user,
        );
    }
}
