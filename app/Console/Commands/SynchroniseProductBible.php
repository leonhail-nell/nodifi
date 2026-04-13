<?php

namespace App\Console\Commands;

use App\Jobs\ParseProductBible;
use App\Models\Knowledge\LenderFacet;
use App\Nodifi\BrokerBible\Actions\DownloadProductBibleSheets;
use App\Nodifi\BrokerBible\DocumentConfig;
use App\Nodifi\BrokerBible\Parser;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

#[Signature('sync:product-bible')]
#[Description('Fetch the Nodifi Product Bible from Google Sheets and synchronise it into the platform.')]
class SynchroniseProductBible extends Command
{
    public function handle(DownloadProductBibleSheets $downloadProductBibleSheets): int
    {
        try {
            $downloadProductBibleSheets(filter: fn (DocumentConfig $documentConfig) => $documentConfig->type !== Parser::SETTLEMENT_GUIDES)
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
        } catch (ValidationException $exception) {
            $this->error($exception->getMessage());

            return self::INVALID;
        }

        return self::SUCCESS;
    }
}
