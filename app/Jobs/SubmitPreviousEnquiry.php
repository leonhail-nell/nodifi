<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Data\PreviousEnquiry\PreviousEnquiryData;
use App\Equifax\Enums\Status;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\Attributes\Tries;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Saloon\Exceptions\Request\RequestException;
use Throwable;

#[Tries(3)]
class SubmitPreviousEnquiry implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $equifaxReport,
    ) {}

    public function backoff(): array
    {
        return [5, 30, 120];
    }

    public function handle(): void
    {
        $responseDto = PreviousEnquiryRequest::make(
            PreviousEnquiryData::fromEquifaxReport($this->equifaxReport),
            $this->equifaxReport->user->isInternal()
        )->send()->dtoOrFail();

        if (blank(
            $filePath = $this->ensureFilePathExists(
                base64_decode($responseDto->data->binaryId)
            ))
        ) {
            $this->fail('PDF path missing after response');

            return;
        }

        $this->equifaxReport->fill([
            'status' => Status::Complete,
            'pdf_path' => $filePath,
        ])->save();
    }

    public function ensureFilePathExists($fileContents): ?string
    {
        $folderName = $this->equifaxReport->report_type->toFolderName();

        if (Storage::exists($filePath = "equifax/{$folderName}/{$this->equifaxReport->equifax_id}.pdf")) {
            return $filePath;
        }

        if (empty($fileContents)) {
            return null;
        }

        if (Storage::directoryMissing("equifax/{$folderName}")) {
            Storage::makeDirectory("equifax/{$folderName}");
        }

        if (Storage::put($filePath, $fileContents, ['ContentType' => 'application/pdf']) === true) {
            return $filePath;
        }

        return null;
    }

    public function failed(?Throwable $exception): void
    {
        $this->equifaxReport->update([
            'status' => Status::Failed,
            'response' => $exception instanceof RequestException
                ? $exception->getResponse()->body()
                : null,
        ]);
    }
}
