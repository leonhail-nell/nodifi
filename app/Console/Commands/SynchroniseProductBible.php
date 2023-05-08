<?php

namespace App\Console\Commands;

use App\Jobs\ParseProductBible;
use App\Models\Central\LenderFacet;
use App\Nodifi\BrokerBible\Parser;
use Google\Client as GoogleClient;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class SynchroniseProductBible extends Command
{
    protected $signature = 'sync:product-bible';

    protected $description = 'Fetch the Nodifi Product Bible from Google Sheets and synchronise it into the platform.';

    protected string $token;

    protected string $document;

    public function handle(GoogleClient $client): int
    {
        if (! $this->validate()) {
            return 1;
        }

        $this->token = Arr::get($client->getAccessToken(), 'access_token');

        $this->document = config('google.product_bible.document_id');

        $this
            ->sheets()
            ->pipe(function (Collection $sheets) {
                if ($sheets->isNotEmpty()) {
                    LenderFacet::query()->delete();
                }

                return $sheets;
            })
            ->each(function (string $path, string $type) {
                ParseProductBible::dispatchSync(Storage::disk('local')->path($path), $type);

                Storage::disk('local')->delete($path);
            });

        return 0;
    }

    protected function sheets(): Collection
    {
        return collect(config('google.product_bible.sheets'))
            ->map(fn (array $config) => array_merge(Arr::only($config, 'type'), [
                'path' => "bible-{$config['type']}.csv",
                'source' => "https://docs.google.com/spreadsheets/d/{$this->document}/export?format=csv&gid={$config['id']}",
            ]))
            ->each(fn (array $config) => $this->fetch($config))
            ->mapWithKeys(fn (array $config) => [$config['type'] => $config['path']]);
    }

    protected function fetch(array $config): void
    {
        /** @var \GuzzleHttp\Client $client */
        $client = App::make(Client::class);

        $response = $client->get($config['source'], [
            'headers' => [
                'Authorization' => "Bearer {$this->token}",
            ],
        ]);

        Storage::disk('local')->put($config['path'], $response->getBody()->getContents());

        if (! app()->runningUnitTests()) {
            sleep(2);
        }
    }

    private function validate(): bool
    {
        $validator = Validator::make(config('google.product_bible'), [
            'document_id' => [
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
