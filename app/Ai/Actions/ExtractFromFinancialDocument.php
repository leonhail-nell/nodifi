<?php

declare(strict_types=1);

namespace App\Ai\Actions;

use App\Ai\Agents\FinancialDocumentReader;
use App\Ai\Agents\ScorecardCategoriesMapper;
use App\Ai\Data\FinancialDocumentReader\FinancialDocumentReaderResponseData;
use App\Ai\Data\ScorecardCategoriesMapper\MappedScorecardCategoriesResponseData;
use Illuminate\Http\UploadedFile;
use Laravel\Ai\Files;

/**
 * Given a document containing financial data (usually a Financial Statements
 * document), extracts the data and maps it for use in a financial scorecard.
 */
class ExtractFromFinancialDocument
{
    public function __invoke(
        UploadedFile $file,
    ): FinancialDocumentReaderResponseData {
        $extracted = $this->extractData($file);

        $categorised = $this->categoriseData($extracted);

        return $extracted->withScoreardCategories($categorised);
    }

    private function extractData(
        UploadedFile $file,
    ): FinancialDocumentReaderResponseData {
        $isImage = in_array($file->getMimeType(), [
            'image/jpeg',
            'image/jpg',
            'image/png',
        ]);

        $result = (new FinancialDocumentReader())->prompt(
            prompt: '',
            attachments: [
                $isImage
                    ? Files\Image::fromUpload($file, $file->getMimeType())
                    : Files\Document::fromUpload($file, $file->getMimeType()),
            ]
        );

        return FinancialDocumentReaderResponseData::fromFinancialDocumentReaderResponse($result);
    }

    private function categoriseData(
        FinancialDocumentReaderResponseData $extracted,
    ): MappedScorecardCategoriesResponseData {
        $prompt = json_encode($extracted->toScorecardCategoriesMapperInput());

        throw_if(
            condition: $prompt === false,
            expection: 'Unable to decode JSON',
        );

        $result = (new ScorecardCategoriesMapper())->prompt(
            prompt: $prompt,
        );

        return MappedScorecardCategoriesResponseData::fromScorecardCategoriesMapperResponse($result);
    }
}
