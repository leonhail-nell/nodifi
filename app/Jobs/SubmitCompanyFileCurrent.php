<?php

declare(strict_types=1);

namespace App\Jobs;

use App\Documents\CompanyFileCurrent;
use App\Documents\Documents;
use App\Equifax\CompanyFileCurrent\Data\CompanyFileCurrentData;
use App\Equifax\CompanyFileCurrent\SaloonRequests\CompanyFileCurrentRequest;
use App\Equifax\Enums\Status;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\EquifaxReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Saloon\Exceptions\Request\RequestException;

class SubmitCompanyFileCurrent implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public EquifaxReport $report,
        public CompanyFileCurrentData $data,
    ) {}

    public function handle(Documents $documents)
    {
        $request = new CompanyFileCurrentRequest($this->data, $this->report->user?->isInternal() ?: false);

        $this->report->update([
            'status' => Status::Running,
            'request' => $request->body(),
        ]);

        try {
            $response = $request->send();
            $dto = $response->dto();

            $this->report->fill([
                'status' => Status::Complete,
                'equifax_id' => $dto->equifaxId,
                'response' => $response->body(),
                'description' => filled($name = $dto->company->name ?: $dto->organisation->name) ? vsprintf('%s | %s', [
                    $this->report->description,
                    $name,
                ]) : $this->report->description,
            ]);

            $this->report->pdf_path = $documents->generatePdf(new CompanyFileCurrent(
                companyFileCurrentData: $dto,
                logoPath: $this->report->user?->defaultGroup?->logoPath(),
            ))->save(
                sprintf('equifax/cfc/%s/%s.pdf', $dto->equifaxId, 'Company File Current of '.$dto->company->number)
            );

            $this->report->save();
        } catch (RequestException $e) {
            $this->report->fill([
                'status' => Status::Failed,
                'response' => $e->getResponse()->body(),
            ]);
        }

        $this->report->save();
    }
}
