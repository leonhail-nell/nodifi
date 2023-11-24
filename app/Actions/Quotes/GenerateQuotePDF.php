<?php

declare(strict_types=1);

namespace App\Actions\Quotes;

use App\Enums\LenderSlug;
use App\Nodifi\Services\MakeFileService;
use Illuminate\Support\Arr;

class GenerateQuotePDF
{
    /**
     * @param  App\Enums\LenderSlugs[]  $lenderSlugs
     */
    public function __invoke(
        int $quoteSettingId,
        array $lenderSlugs,
    ) {
        MakeFileService::$routeName = 'make-file';

        $service = new MakeFileService([
            'data' => [
                'file' => 'quote-pdf',
                'quote-setting-id' => $quoteSettingId,
                'selected-lenders' => Arr::map(
                    $lenderSlugs, fn ($lenderSlug) => $this->lenderSlugToLenderName($lenderSlug)
                ),
            ],
        ], false);

        $service->run();

        return $service->responseData;
    }

    private function lenderSlugToLenderName(string $lenderSlug): string
    {
        return match (LenderSlug::from($lenderSlug)) {
            LenderSlug::ANZ => 'ANZ Edge',
            LenderSlug::AFS => 'AFS',
            LenderSlug::AMMF => 'AMMF',
            LenderSlug::ANZ => 'ANZ',
            LenderSlug::Angle => 'Angle',
            LenderSlug::Capital => 'Capital',
            LenderSlug::FinanceOne => 'Finance One',
            LenderSlug::FirstMac => 'First Mac',
            LenderSlug::FlexiCommercial => 'Flexi Commercial',
            LenderSlug::Grow => 'Grow',
            LenderSlug::Latitude => 'Latitude',
            LenderSlug::Liberty => 'Liberty',
            LenderSlug::Macquarie => 'Macquarie',
            LenderSlug::Metro => 'Metro',
            LenderSlug::Money3 => 'Money 3',
            LenderSlug::MoneyPlace => 'Money Place',
            LenderSlug::Morris => 'Morris',
            LenderSlug::NAB => 'NAB',
            LenderSlug::NowFinance => 'Now Finance',
            LenderSlug::Other => 'Other',
            LenderSlug::Pepper => 'Pepper',
            LenderSlug::Plenti => 'Plenti',
            LenderSlug::Resimac => 'Resimac',
            LenderSlug::SelfcoLeasing => 'Selfco Leasing',
            LenderSlug::SocietyOne => 'Society One',
            LenderSlug::Westpac => 'Westpac',
            LenderSlug::Wisr => 'Wisr',
        };
    }
}
