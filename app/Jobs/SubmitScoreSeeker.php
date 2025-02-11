<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\Status;
use App\Equifax\Exceptions\EquifaxClientException;
use App\Equifax\SaloonRequests\ScoreSeekerRequest;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Saloon\Exceptions\Request\RequestException;

class SubmitScoreSeeker implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $report,
        public ScoreSeekerData $data,
    ) {}

    public function handle(): void
    {
        $request = new ScoreSeekerRequest($this->data, $this->report->user->isInternal());

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->body(),
        ]);

        try {
            /** @var \App\Equifax\Responses\EquifaxResponse */
            $response = $request->send();

            $this->report->fill([
                'equifax_id' => $response->equifaxId(),
                'status' => Status::Complete,
                'response' => $response->body(),
            ]);
        } catch (RequestException $e) {
            /** @var \App\Equifax\Responses\EquifaxResponse */
            $response = $e->getResponse();

            $this->report->fill([
                'equifax_id' => $response->equifaxId(),
                'status' => Status::Failed,
                'response' => $response->body(),
            ]);
        } catch (EquifaxClientException $e) {
            $this->report->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }

        $this->report->save();
    }
}
