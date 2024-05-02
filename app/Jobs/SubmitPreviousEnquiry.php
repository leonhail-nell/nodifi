<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Data\PreviousEnquiry\PreviousEnquiryData;
use App\Equifax\Enums\Status;
use App\Equifax\Exceptions\EquifaxClientException;
use App\Equifax\SaloonRequests\PreviousEnquiryRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;
use Saloon\Exceptions\Request\RequestException;

class SubmitPreviousEnquiry implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $equifaxReport,
    ) {
    }

    public function handle()
    {
        try {
            $response = (new PreviousEnquiryRequest(
                PreviousEnquiryData::from($this->equifaxReport),
                $this->equifaxReport->user->isInternal()
            ))->send()->dto();

            $filePath = "equifax/apply/{$this->equifaxReport->equifax_id}.pdf";

            $this->ensureFilePathExists($filePath, base64_decode($response->data->binaryId));

            $this->equifaxReport->fill([
                'status' => Status::Complete,
                'pdf_path' => $filePath,
            ]);
        } catch (RequestException $e) {
            $this->equifaxReport->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        } catch (EquifaxClientException $e) {
            $this->equifaxReport->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }

        $this->equifaxReport->save();
    }

    public static function ensureFilePathExists($filePath, $fileContents)
    {
        if (Storage::directoryMissing('equifax/apply')) {
            Storage::makeDirectory('equifax/apply');
        }

        if (Storage::fileMissing($filePath)) {
            Storage::put($filePath, $fileContents, [
                'ContentType' => 'application/pdf',
            ]);
        }
    }
}
