<?php

declare(strict_types=1);

namespace App\Insights\Processors;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Equifax\Enums\State;
use App\Insights\Contracts\InsightProcessor;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Saloon\XmlWrangler\Exceptions\MissingNodeException;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightProcessor<EquifaxReport, DriversLicenceInsight> */
final class EquifaxDriversLicenceInsightsProcessor implements InsightProcessor
{
    use TriesFromXmlElement;

    public function process(Model $model): Collection
    {
        if (is_null($model->response)) {
            return collect();
        }

        try {
            $driversLicence = XmlReader::fromString($model->response)
                ->removeNamespaces()
                ->element('response.product-data.enquiry-report.primary-match.drivers-licence')
                ->sole();
        } catch (MissingNodeException) {
            Log::warning('Drivers licence not found in Equifax response and so unable to create insight.', [
                'report_id' => $model->id,
            ]);

            return collect();
        }

        $content = $driversLicence->getContent();
        $attributes = $driversLicence->getAttributes();

        return collect([
            new DriversLicenceInsight(
                number: $this->stringOrNull($content, 'number'),
                state: State::tryFromNull($this->stringOrNull($content, 'state'))?->toNodifi(),
                cardNumber: $this->stringOrNull($content, 'card-number'),
                dateOfExpiry: $this->dateOrNull($content, 'date-of-expiry'),
                firstReportedAt: $this->dateOrNull($attributes, 'first-reported-date'),
                lastReportedAt: $this->dateOrNull($attributes, 'last-reported-date'),
            ),
        ]);
    }

    public function supports(DataSource $dataSource, InsightType $insightType): bool
    {
        return $dataSource === DataSource::Equifax && $insightType === InsightType::DriversLicence;
    }
}
