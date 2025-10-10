<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\Data\EquifaxApply\EquifaxApplyFileData;
use App\Equifax\Data\EquifaxApply\EquifaxApplyPersonData;
use App\Equifax\Enums\Status;
use App\Equifax\Exceptions\EquifaxClientException;
use App\Equifax\SaloonRequests\EquifaxApplyRequest;
use App\Features\ApplicationInsights;
use App\Insights\Actions\PublishInsights;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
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
    ) {}

    public function handle(PublishInsights $publishInsights): void
    {
        $request = $this->createEquifaxApplyRequest($this->report);

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->body(),
        ]);

        try {
            /** @var \App\Equifax\Responses\EquifaxResponse */
            $response = $request->send();

            $this->report->fill([
                'equifax_id' => $response->equifaxId(),
                'response' => $response->body(),
            ]);

            $this->report->save();

            if ($response->dto()->equifaxId) {
                SubmitPreviousEnquiry::dispatch($this->report);
            }

            // Not all reports have an application or person, but all insights must be attached to an application and a person
            if (filled($this->report->application)
                && filled($this->report->person)
                && filled($this->report->application->owner)
                && $this->report->application->owner->features()->active(ApplicationInsights::class)
            ) {
                $publishInsights->__invoke(
                    to: $this->report->person,
                    from: DataSource::Equifax,
                    for: collect([
                        InsightType::Address,
                        InsightType::DriversLicence,
                        InsightType::Account,
                        InsightType::Employment,
                        InsightType::CreditScore,
                    ]),
                    withDataFrom: $this->report,
                );
            }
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

    private function createEquifaxApplyRequest(EquifaxReport $report): EquifaxApplyRequest
    {
        $requestBody = match (true) {
            filled($report->form_request['fileNumber'] ?? null) => EquifaxApplyFileData::fromEquifaxReport($report),
            default => EquifaxApplyPersonData::fromEquifaxReport($report),
        };

        return new EquifaxApplyRequest(
            requestBody: $requestBody,
            isInternalUser: $this->report->user->isInternal()
        );
    }
}
