<?php

namespace App\Console\Commands;

use App\Jobs\ParseProductBible;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Parser;
use Google\Client as GoogleClient;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Sleep;
use Illuminate\Validation\Rule;

class SynchroniseProductBible extends Command
{
    protected $signature = 'sync:product-bible';

    protected $description = 'Fetch the Nodifi Product Bible from Google Sheets and synchronise it into the platform.';

    protected string $token;

    public function handle(GoogleClient $client): int
    {
        if (! $this->validate()) {
            return self::INVALID;
        }

        $this->token = Arr::get($client->getAccessToken(), 'access_token');

        $this
            ->sheets()
            ->pipe(function (Collection $sheets) {
                if ($sheets->isNotEmpty()) {
                    LenderFacet::query()->delete();
                }

                return $sheets;
            })
            ->each(function (DocumentConfig $config) {
                ParseProductBible::dispatchSync($config);

                Storage::disk('local')->delete($config->filename());
            });

        return self::SUCCESS;
    }

    protected function sheets(): Collection
    {
        return collect(config('google.product_bible.sheets'))
            ->map(fn (array $config) => DocumentConfig::fromArray($config))
            ->each(fn (DocumentConfig $config) => $this->fetch($config));
    }

    protected function fetch(DocumentConfig $config): void
    {
        /** @var \GuzzleHttp\Client $client */
        $client = App::make(Client::class);

        $response = $client->get($config->url(), [
            'headers' => [
                'Authorization' => "Bearer {$this->token}",
            ],
        ]);

        Storage::disk('local')->put($config->filename(), $response->getBody()->getContents());

        Sleep::for(2)->seconds();
    }

    private function validate(): bool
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

        if ($validator->passes()) {
            return true;
        }

        $this->info($validator->errors()->first());

        return false;
    }
}
