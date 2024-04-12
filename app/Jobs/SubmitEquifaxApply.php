<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Data\EquifaxApply\EquifaxApplyData;
use App\Equifax\Enums\Status;
use App\Equifax\Exceptions\EquifaxClientException;
use App\Equifax\SaloonRequests\EquifaxApplyRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Saloon\Exceptions\Request\RequestException;

class SubmitEquifaxApply implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $report,
        public EquifaxApplyData $data,
    ) {
    }

    public function handle()
    {
        $request = new EquifaxApplyRequest($this->data, $this->report->user->isInternal());

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->body(),
        ]);

        try {
            $response = $request->send();

            $this->report->update([
                'equifax_id' => $response->dto()->equifaxId,
                'response' => $response->body(),
            ]);

            if ($response->dto()->equifaxId) {
                SubmitPreviousEnquiry::dispatch($this->report);
            }
        } catch (RequestException $e) {
            $this->report->update([
                'status' => Status::Failed,
                'response' => $e->getResponse()->body(),
            ]);
        } catch (EquifaxClientException $e) {
            $this->report->update([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }
    }
}
