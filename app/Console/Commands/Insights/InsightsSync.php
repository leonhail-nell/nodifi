<?php

declare(strict_types=1);

namespace App\Console\Commands\Insights;

use App\Insights\ContentGenerators\ContentGenerator;
use App\Models\Application\InsightsKnowledgeBaseChange;
use App\Models\Application\InsightsKnowledgeBaseDocument;
use Aws\BedrockAgent\BedrockAgentClient;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

final class InsightsSync extends Command
{
    protected $signature = 'insights:sync {knowledgeBaseId       : The ID for the knowledge base, files will be stored in a folder with this ID.}
                                          {contentGenerator      : The class name for the content generator}
                                          {dataSourceId?         : The optional data source ID for ingestion jobs}
                                          {--tenant=             : The tenant to run against if using tenant processing.}
                                          {--start-ingestion-job : Trigger AWS Bedrock StartIngestionJob after sync}';

    protected $description = 'Synchronizes insights knowledge base documents with changes table based on hash IDs';

    private BedrockAgentClient $bedrockAgentClient;

    /**
     * @var array<\App\Insights\ContentGenerators\ContentGenerator>
     */
    private array $contentGenerators = [];

    public function handle(BedrockAgentClient $bedrockAgentClient, ContentGenerator ...$contentGenerators): int
    {
        $this->bedrockAgentClient = $bedrockAgentClient;
        $this->contentGenerators = $contentGenerators;

        if (filled($this->option('tenant'))) {
            tenancy()
                ->find($this->option('tenant'))
                ?->run(fn () => $this->syncKnowledgeBase());

            return self::SUCCESS;
        }

        $this->syncKnowledgeBase();

        return self::SUCCESS;
    }

    protected function syncKnowledgeBase(): void
    {
        $knowledgeBaseId = $this->argument('knowledgeBaseId');
        $contentGenerator = $this->initialiseContentGenerator();

        if (! $contentGenerator) {
            return;
        }

        $this->info("Starting knowledge base synchronization for {$knowledgeBaseId}...");

        $changes = InsightsKnowledgeBaseChange::all();
        $existingDocuments = InsightsKnowledgeBaseDocument::all()->keyBy('hash_id');

        $this->info("Found {$changes->count()} changes and {$existingDocuments->count()} existing documents");

        $created = 0;
        $skipped = 0;

        foreach ($changes as $change) {
            if ($existingDocuments->has($change->hash_id)) {
                $skipped++;

                continue;
            }

            $document = InsightsKnowledgeBaseDocument::create([
                'hash_id' => $change->hash_id,
                'lender' => $change->lender,
                'applicant_type' => $change->applicant_type,
                'loan_type' => $change->loan_type,
                'classification' => $change->classification,
                'industry' => $change->industry,
                'type' => $change->type,
                'content' => $contentGenerator->content($change),
            ]);

            Storage::disk('insights_knowledge_bases')
                ->put($document->contentFilePath($knowledgeBaseId), $document->content ?? '');

            Storage::disk('insights_knowledge_bases')
                ->put($document->metadataFilePath($knowledgeBaseId), json_encode(['metadataAttributes' => $contentGenerator->metadata($document)], JSON_THROW_ON_ERROR));

            $created++;
        }

        $this->info("Created {$created} new documents, skipped {$skipped} existing");

        $changeHashIds = $changes->pluck('hash_id');
        $orphanedDocuments = $existingDocuments->keys()->diff($changeHashIds);

        if ($orphanedDocuments->isNotEmpty()) {
            $deleted = 0;
            $orphanedDocumentsToDelete = InsightsKnowledgeBaseDocument::whereIn('hash_id', $orphanedDocuments->toArray())->get();

            foreach ($orphanedDocumentsToDelete as $document) {
                Storage::disk('insights_knowledge_bases')->delete([
                    $document->contentFilePath($knowledgeBaseId),
                    $document->metadataFilePath($knowledgeBaseId),
                ]);

                $document->delete();
                $deleted++;
            }

            $this->info("Removed {$deleted} orphaned documents");
        } else {
            $this->info('No orphaned documents found');
        }

        $this->info('Knowledge base synchronization completed');

        if ($this->option('start-ingestion-job')) {
            $dataSourceId = $this->argument('dataSourceId');

            if (! $dataSourceId) {
                $this->error('dataSourceId argument is required when using --start-ingestion-job flag');

                return;
            }

            $this->startIngestionJob($knowledgeBaseId, $dataSourceId);
        }
    }

    private function startIngestionJob(string $knowledgeBaseId, string $dataSourceId): void
    {
        $this->info("Starting AWS Bedrock ingestion job for knowledge base {$knowledgeBaseId} and data source {$dataSourceId}...");

        $response = $this->bedrockAgentClient->startIngestionJob([
            'knowledgeBaseId' => $knowledgeBaseId,
            'dataSourceId' => $dataSourceId,
            'description' => 'Automated ingestion job triggered by insights:sync command',
        ]);

        $ingestionJobId = $response['ingestionJob']['ingestionJobId'] ?? 'unknown';
        $status = $response['ingestionJob']['status'] ?? 'unknown';

        $this->info("Successfully started ingestion job. Job ID: {$ingestionJobId}, Status: {$status}");
    }

    private function initialiseContentGenerator(): ?ContentGenerator
    {
        $contentGenerator = collect($this->contentGenerators)
            ->firstWhere(fn (ContentGenerator $contentGenerator) => $contentGenerator->name() === $this->argument('contentGenerator'));

        if (! $contentGenerator) {
            $this->error("Content generator class {$this->argument('contentGenerator')} not found or not configured.");

            $this->line('Available content generators:');
            $this->line(collect($this->contentGenerators)->map(fn (ContentGenerator $contentGenerator) => $contentGenerator->name())->join(', '));

            return null;
        }

        return $contentGenerator;
    }
}
