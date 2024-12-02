<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Equifax\BeneficialOwner\Data\BeneficialOwnerData;
use App\Equifax\BeneficialOwner\SaloonRequests\BeneficialOwnerRequest;
use App\Equifax\Enums\Status;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Saloon\Exceptions\Request\RequestException;

class SubmitBeneficialOwner implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $report,
        public BeneficialOwnerData $data,
    ) {}

    public function handle()
    {
        $request = new BeneficialOwnerRequest($this->data, $this->report->user?->isInternal() ?: false);

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->body(),
        ]);

        try {
            $response = $request->send();
            $dto = $response->dto();

            $this->report->fill([
                'equifax_id' => $dto->equifaxId,
                'response' => $response->body(),
                'description' => filled($dto->companyName) ? vsprintf('%s | %s', [
                    $this->report->description,
                    $dto->companyName,
                ]) : $this->report->description,
            ]);

            $this->report->save();

            if ($dto->equifaxId) {
                SubmitPreviousEnquiry::dispatch($this->report);
            }
        } catch (RequestException $e) {
            $this->report->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse()->body(),
            ]);
        }

        $this->report->save();
    }
}
