<?php

declare(strict_types=1);

namespace App\Insights\Publishers;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Insights\Concerns\DefaultApplyInsight;
use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\EmploymentInsight;
use App\Insights\Enums\CurrentPrevious;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use Illuminate\Support\Collection;
use RuntimeException;
use Saloon\XmlWrangler\Data\Element;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightPublisher<EquifaxReport, EmploymentInsight> */
final class EquifaxEmploymentInsightsPublisher implements InsightPublisher
{
    use DefaultApplyInsight;
    use TriesFromXmlElement;

    public function extract(Model $model): Collection
    {
        if (is_null($model->response)) {
            throw new RuntimeException('Unable to process employment insights without an Equifax response');
        }

        return XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.enquiry-report.employment.employer')
            ->collect()
            ->map(fn ($element) => $this->elementToEmploymentInsight($element));
    }

    public function supports(DataSource $dataSource, InsightType $insightType): bool
    {
        return $dataSource === DataSource::Equifax
            && $insightType === InsightType::Employment;
    }

    private function elementToEmploymentInsight(Element $element): EmploymentInsight
    {
        $content = $element->getContent();
        $attributes = $element->getAttributes();

        return new EmploymentInsight(
            name: $this->stringOrNull($content, 'name'),
            occupation: $this->stringOrNull($content, 'occupation'),
            status: CurrentPrevious::tryFromEquifax($this->stringOrNull($attributes, 'type')),
            firstReportedAt: $this->dateOrNull($attributes, 'first-reported-date'),
            lastReportedAt: $this->dateOrNull($attributes, 'last-reported-date'),
        );
    }
}
