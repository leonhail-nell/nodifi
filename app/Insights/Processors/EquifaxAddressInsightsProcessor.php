<?php

declare(strict_types=1);

namespace App\Insights\Processors;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Insights\Contracts\InsightProcessor;
use App\Insights\Data\AddressInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use App\Nodifi\Enum\Values\State;
use Illuminate\Support\Collection;
use Saloon\XmlWrangler\Data\Element;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightProcessor<EquifaxReport, AddressInsight> */
final class EquifaxAddressInsightsProcessor implements InsightProcessor
{
    use TriesFromXmlElement;

    public DataSource $dataSource = DataSource::Equifax;

    public InsightType $insightType = InsightType::Address;

    public function process(Model $model): Collection
    {
        if (is_null($model->response)) {
            return collect();
        }

        return XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.enquiry-report.addresses.address')
            ->collect()
            ->map($this->elementToAddressInsight(...));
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
            state: $this->stateOrNull($content, 'state'),
            postcode: $this->stringOrNull($content, 'postcode'),
            countryCode: $this->stringOrNull($content, 'country-code'),
            type: CurrentPrevious::tryFromEquifax($this->stringOrNull($attributes, 'type')),
            firstReportedAt: $this->dateOrNull($attributes, 'first-reported-date'),
            lastReportedAt: $this->dateOrNull($attributes, 'last-reported-date'),
        );
    }

    private function stateOrNull(array $element, string $key): ?State
    {
        $state = $this->stringOrNull($element, $key);

        if (is_null($state)) {
            return null;
        }

        return in_array($state, ['NZ', 'OS', 'OTH'], true)
            ? State::outsideAustralia()
            : State::fromAbbreviation($state);
    }
}
