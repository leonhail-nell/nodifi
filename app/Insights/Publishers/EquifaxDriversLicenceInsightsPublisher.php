<?php

declare(strict_types=1);

namespace App\Insights\Publishers;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Equifax\Enums\State;
use App\Insights\Concerns\DefaultApplyInsight;
use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\DriversLicenceInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use Illuminate\Support\Collection;
use RuntimeException;
use Saloon\XmlWrangler\Data\Element;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightPublisher<EquifaxReport, DriversLicenceInsight> */
final class EquifaxDriversLicenceInsightsPublisher implements InsightPublisher
{
    use DefaultApplyInsight;
    use TriesFromXmlElement;

    public function extract(Model $model): Collection
    {
        if (is_null($model->response)) {
            throw new RuntimeException('Unable to process drivers licence insights without an Equifax response');
        }

        return XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.enquiry-report.primary-match.drivers-licence')
            ->collect()
            ->map($this->elementToDriversLicenceInsight(...));
    }

    public function supports(DataSource $dataSource, InsightType $insightType): bool
    {
        return $dataSource === DataSource::Equifax
            && $insightType === InsightType::DriversLicence;
    }

    private function elementToDriversLicenceInsight(Element $element): DriversLicenceInsight
    {
        $content = $element->getContent();
        $attributes = $element->getAttributes();

        return new DriversLicenceInsight(
            number: $this->stringOrNull($content, 'number'),
            state: State::tryFromNull($this->stringOrNull($content, 'state'))?->toNodifi(),
            cardNumber: $this->stringOrNull($content, 'card-number'),
            dateOfExpiry: $this->dateOrNull($content, 'date-of-expiry'),
            firstReportedAt: $this->dateOrNull($attributes, 'first-reported-date'),
            lastReportedAt: $this->dateOrNull($attributes, 'last-reported-date'),
        );
    }
}
