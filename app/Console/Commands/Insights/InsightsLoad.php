<?php

declare(strict_types=1);

namespace App\Console\Commands\Insights;

use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Knowledge\Lender;
use App\Nodifi\BrokerBible\Actions\DownloadProductBibleSheets;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;

#[Signature('insights:load')]
#[Description('Loads the product bible and generates rows into the staging table `insights_knowledge_base_changes`')]
final class InsightsLoad extends Command
{
    public function handle(DownloadProductBibleSheets $downloadProductBibleSheets): int
    {
        $this->processProductBibleSheets($downloadProductBibleSheets);

        return self::SUCCESS;
    }

    protected function processProductBibleSheets(DownloadProductBibleSheets $downloadProductBibleSheets): void
    {
        $totalChangesCreated = 0;

        $sheets = $downloadProductBibleSheets();

        if ($sheets->isNotEmpty()) {
            $this->info('Clearing existing knowledge base changes...');
            InsightsKnowledgeBaseChange::query()->delete();
        }

        $this->info("Processing {$sheets->count()} sheet(s)...");

        foreach ($sheets as $sheet) {
            $this->info("Processing sheet: {$sheet->filename()} (Type: {$sheet->type})");

            $parser = Parser::make($sheet);
            $parser->parse();

            $sheetChangesCreated = 0;

            foreach ($parser->records() as $lender) {
                $name = $lender['lender']['name'];

                $lenderModel = Lender::firstWhere('name', $name);

                foreach ($lender['facets'] as $facet) {
                    // We need to explicitly set the source for No Doc facets as the parser doesn't do this for us
                    if ($facet['loan_type'] === 'No Doc') {
                        $facet['source'] = 'Lender Policies';
                    }

                    if ($lenderModel?->active_to?->isNowOrPast()) {
                        continue;
                    }

                    $this->createInsightKnowledgeBaseChange($name, $facet);

                    $sheetChangesCreated++;
                }
            }

            $this->info("Created {$sheetChangesCreated} knowledge base changes for sheet: {$sheet->filename()}");

            $totalChangesCreated += $sheetChangesCreated;
        }

        $this->info("Total knowledge base changes created: {$totalChangesCreated}");
    }

    private function createInsightKnowledgeBaseChange(string $lender, array $facet): void
    {
        InsightsKnowledgeBaseChange::create([
            'source' => Arr::get($facet, 'source'),
            'lender' => $lender,
            'applicant_type' => Arr::get($facet, 'applicant_type'),
            'loan_type' => Arr::get($facet, 'loan_type'),
            'classification' => (Arr::get($facet, 'classification'))?->value,
            'industry' => (Arr::get($facet, 'industry'))?->value,
            'name' => Arr::get($facet, 'name'),
            'type' => Arr::get($facet, 'type'),
            'label' => Arr::get($facet, 'label'),
            'summary' => Arr::get($facet, 'summary'),
        ]);
    }
}
