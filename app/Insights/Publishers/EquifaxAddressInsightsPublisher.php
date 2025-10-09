<?php

declare(strict_types=1);

namespace App\Insights\Publishers;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Equifax\Enums\State;
use App\Insights\Concerns\DefaultApplyInsight;
use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\AddressInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use Illuminate\Support\Collection;
use RuntimeException;
use Saloon\XmlWrangler\Data\Element;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightPublisher<EquifaxReport, AddressInsight> */
final class EquifaxAddressInsightsPublisher implements InsightPublisher
{
    use DefaultApplyInsight;
    use TriesFromXmlElement;

    public function extract(Model $model): Collection
    {
        if (is_null($model->response)) {
            throw new RuntimeException('Unable to process address insights without an Equifax response');
        }

        return XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.enquiry-report.addresses.address')
            ->collect()
            ->map($this->elementToAddressInsight(...));
    }

    public function supports(DataSource $dataSource, InsightType $insightType): bool
    {
        return $dataSource === DataSource::Equifax
            && $insightType === InsightType::Address;
    }

    private function elementToAddressInsight(Element $element): AddressInsight
    {
        $attributes = $element->getAttributes();
        $content = $element->getContent();

        return new AddressInsight(
            property: $this->stringOrNull($content, 'property'),
            unitNumber: $this->stringOrNull($content, 'unit-number'),
            streetNumber: $this->stringOrNull($content, 'street-number'),
            streetName: $this->stringOrNull($content, 'street-name'),
            streetType: $this->stringOrNull($content, 'street-type'),
            suburb: $this->stringOrNull($content, 'suburb'),
            state: State::tryFromNull($this->stringOrNull($content, 'state'))?->toNodifi(),
            postcode: $this->stringOrNull($content, 'postcode'),
            countryCode: $this->stringOrNull($content, 'country-code'),
            type: CurrentPrevious::tryFromEquifax($this->stringOrNull($attributes, 'type')),
            firstReportedAt: $this->dateOrNull($attributes, 'first-reported-date'),
            lastReportedAt: $this->dateOrNull($attributes, 'last-reported-date'),
        );
    }
}
