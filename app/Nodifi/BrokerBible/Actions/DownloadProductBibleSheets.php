<?php

declare(strict_types=1);

namespace App\Nodifi\BrokerBible\Actions;

use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Parser;
use Google\Client as GoogleClient;
use GuzzleHttp\Client;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Sleep;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class DownloadProductBibleSheets
{
    protected string $token;

    public function __construct(
        private readonly Client $client,
        private readonly GoogleClient $googleClient,
    ) {}

    /**
     * @param  (callable(\App\Nodifi\BrokerBible\DocumentConfig): bool)|null  $filter
     * @return \Illuminate\Support\Collection<\App\Nodifi\BrokerBible\DocumentConfig>
     */
    public function __invoke(?callable $filter = null): Collection
    {
        return $this->sheets($filter);
    }

    /**
     * @param  (callable(\App\Nodifi\BrokerBible\DocumentConfig): bool)|null  $filter
     * @return \Illuminate\Support\Collection<\App\Nodifi\BrokerBible\DocumentConfig>
     */
    protected function sheets(?callable $filter = null): Collection
    {
        $this->validate();

        $this->token = Arr::get($this->googleClient->getAccessToken(), 'access_token');

        return collect(config('google.product_bible.sheets'))
            ->map(fn (array $config) => DocumentConfig::fromArray($config))
            ->when(filled($filter), fn (Collection $collection) => $collection->filter($filter))
            ->each(fn (DocumentConfig $config) => $this->fetch($config));
    }

    protected function fetch(DocumentConfig $config): void
    {
        Log::info("Downloading file: {$config->filename()}...");

        $response = $this->client->get($config->url(), [
            'headers' => [
                'Authorization' => "Bearer {$this->token}",
            ],
        ]);

        Storage::disk('local')->put($config->filename(), $response->getBody()->getContents());

        Log::info("Successfully downloaded: {$config->filename()}");

        Sleep::for(4)->seconds();
    }

    private function validate(): true
    {
        $validator = Validator::make(config('google.product_bible'), [
            'sheets.*.document_id' => [
                'required',
            ],
            'sheets.*.id' => [
                'required',
                'integer',
            ],
            'sheets.*.type' => [
                Rule::in(Parser::validParsers()),
            ],
        ]);

        if ($validator->fails()) {
            throw new ValidationException($validator);
        }

        return true;
    }
}
