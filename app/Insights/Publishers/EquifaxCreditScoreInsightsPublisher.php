<?php

declare(strict_types=1);

namespace App\Insights\Publishers;

use App\Concerns\Xml\TriesFromXmlElement;
use App\Enums\CreditScoreType;
use App\Equifax\Enums\ScoreCardId;
use App\Features\ApplicationInsights;
use App\Insights\Contracts\InsightPublisher;
use App\Insights\Data\CreditScoreInsight;
use App\Insights\Enums\DataSource;
use App\Insights\Enums\InsightType;
use App\Models\Application\EquifaxReport;
use App\Models\Application\Insight;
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

    public function apply(Insight $insight): void
    {
        /** @var \App\Models\Application\Person $person */
        $person = $insight->for;

        if (is_null($person->application?->owner)
            || $person->application->owner->features()->inactive(ApplicationInsights::class)
        ) {
            return;
        }

        $score = $insight->asCreditScore()->score;

        match ($insight->asCreditScore()->type) {
            CreditScoreType::Comprehensive => $person->update(['comprehensive_credit_score' => $score]),
            CreditScoreType::NegativeData => $person->update(['negative_data_score' => $score]),
            CreditScoreType::One => $person->update(['one_score' => $score]),
            CreditScoreType::OnePointOne => $person->update(['one_to_one_score' => $score]),
        };

        $insight->update(['is_applied' => true]);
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
