<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Nodifi\Services\MakeFileService;
use Illuminate\Support\Arr;
use InvalidArgumentException;

class GenerateQuotePDF
{
    /**
     * @param  App\Enums\LenderSlugs[]  $lenderSlugs
     */
    public function __invoke(
        string $quoteSettingId,
        array $lenderAlgoSlug,
    ) {
        MakeFileService::$routeName = 'make-file';

        $service = new MakeFileService([
            'data' => [
                'file' => 'quote-pdf',
                'quote-setting-id' => $quoteSettingId,
                'selected-lenders' => Arr::map(
                    $lenderAlgoSlug, fn ($lenderAlgoSlug) => $this->lenderAlgoSlugToLenderName($lenderAlgoSlug)
                ),
            ],
        ], false);

        $service->run();

        return $service->responseData;
    }

    private function lenderAlgoSlugToLenderName(string $lenderAlgoSlug): string
    {
        return match ($lenderAlgoSlug) {
            'nod-asset-angle' => 'Angle',
            'nod-asset-anz-edge' => 'ANZ Edge',
            'nod-asset-anz-other-wheels' => 'ANZ Other Wheels',
            'nod-asset-macquarie' => 'Macquarie',
            'nod-asset-pepper' => 'Pepper',
            'nod-asset-metro-consumer',
            'nod-asset-metro' => 'Metro Consumer',
            'nod-asset-capital' => 'Capital',
            'nod-asset-first-mac' => 'First Mac',
            'nod-asset-nab' => 'Nab',
            'nod-asset-westpac' => 'Westpac',
            'nod-asset-plenti' => 'Plenti',
            'nod-asset-pepper-consumer' => 'Pepper Consumer',
            'nod-asset-liberty' => 'Liberty',
            'nod-asset-liberty-commercial' => 'Liberty Commercial',
            'nod-asset-ammf' => 'AMMF',
            'nod-asset-now-finance' => 'Now Finance',
            'api-personal-now-finance' => 'Now Finance',
            'nod-asset-afs' => 'AFS',
            'nod-asset-latitude' => 'Latitude',
            'nod-asset-wisr-auto' => 'Wisr Auto',
            'nod-asset-resimac' => 'Resimac',
            'nod-asset-morris' => 'Morris',
            'nod-personal-wisr' => 'Wisr PL',
            'api-personal-society-one' => 'Society One',
            'api-personal-plenti' => 'Plenti',
            'api-personal-now-finance' => 'Now Finance',
            'api-personal-now-finance' => 'NowFinance',
            'nod-asset-dynamoney' => 'Dynamoney',
            'nod-asset-flexi-commercial' => 'Flexi Commercial',
            'nod-asset-selfco-leasing' => 'Selfco Leasing',
            'nod-asset-finance-one-commercial' => 'Finance One',
            'nod-asset-plenti-auto-mortgage' => 'Plenti Auto Mortgage',
            'api-money-place' => 'Money Place',
            'api-secured-money-3' => 'Money 3',
            'api-finance-one' => 'Finance Once',
            'nod-asset-alex-bank' => 'Alex Bank',
            'api-westpac' => 'Westpac',
            'api-capital' => 'Capital',
            'nod-asset-autopay-consumer' => 'Autopay Consumer',
            'nod-asset-autopay-commercial' => 'Autopay Commercial',
            'nod-asset-azora-commercial' => 'Azora Commercial',
            default => throw new InvalidArgumentException("Unknown lender quote algorithm `{$lenderAlgoSlug}`."),
        };
    }
}
