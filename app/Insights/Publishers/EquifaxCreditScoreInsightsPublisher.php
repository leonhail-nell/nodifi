<?php

declare(strict_types=1);

namespace App\Insights\Publishers;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Enums\CreditScoreType;
use App\Equifax\Enums\ScoreCardId;
use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Model;
use Illuminate\Support\Collection;
use RuntimeException;
use Saloon\XmlWrangler\Data\Element;
use Saloon\XmlWrangler\XmlReader;

/** @implements \App\Insights\Contracts\InsightPublisher<EquifaxReport, CreditScoreInsight> */
final class EquifaxCreditScoreInsightsPublisher implements InsightPublisher
{
    use TriesFromXmlElement;

    public function extract(Model $model): Collection
    {
        if (is_null($model->response)) {
            throw new RuntimeException('Unable to process credit information insights without an Equifax response');
        }

        return XmlReader::fromString($model->response)
            ->removeNamespaces()
            ->element('response.product-data.score-data.score')
            ->collect()
            ->map($this->elementToCreditScoreInsight(...))
            ->filter()
            ->values();
    }

    public function supports(DataSource $dataSource, InsightType $insightType): bool
    {
        return $dataSource === DataSource::Equifax
            && $insightType === InsightType::CreditScore;
    }

    private function elementToCreditScoreInsight(Element $element): ?CreditScoreInsight
    {
        $content = $element->getContent();

        $scorecardId = $this->elementOrNull($content, 'scorecard')?->getAttributes()['id'] ?? null;
        $scoreMasterscale = $this->stringOrNull($content, 'score-masterscale');

        if (is_null($scorecardId) || is_null($scoreMasterscale)) {
            return null;
        }

        $type = CreditScoreType::tryFromScoreCardId(ScoreCardId::tryFrom($scorecardId));

        return filled($type)
            ? new CreditScoreInsight(type: $type, score: (int) $scoreMasterscale)
            : null;
    }
}
