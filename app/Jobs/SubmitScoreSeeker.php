<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Data\ScoreSeeker\ScoreSeekerData;
use App\Equifax\Enums\Status;
use App\Equifax\Exceptions\ScoreSeekerClientException;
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
    ) {
    }

    public function handle()
    {
        $request = new ScoreSeekerRequest($this->data);

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->defineXmlBody(),
        ]);

        try {
            $response = $request->send();

            $this->report->update([
                'equifax_id' => $response->equifaxId,
                'status' => Status::Complete,
                'response' => $response->body(),
            ]);
        } catch (RequestException $e) {
            $this->report->update([
                'status' => Status::Failed,
                'response' => $e->getResponse()->body(),
            ]);
        } catch (ScoreSeekerClientException $e) {
            $this->report->update([
                'status' => Status::Failed,
                'response' => $e->getResponse(),
            ]);
        }
    }
}
