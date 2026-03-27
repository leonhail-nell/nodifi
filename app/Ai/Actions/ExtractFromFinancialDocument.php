<?php

declare(strict_types=1);

namespace App\Ai\Actions;

use App\Ai\Agents\FinancialDocumentToScorecardCategoriesMapper;
use App\Ai\Data\FinancialDocumentReader\FinancialDocumentReaderResponseData;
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
        $isImage = in_array($file->getMimeType(), [
            'image/jpeg',
            'image/jpg',
            'image/png',
        ]);

        $result = (new FinancialDocumentToScorecardCategoriesMapper())->prompt(
            prompt: '',
            attachments: [
                $isImage
                    ? Files\Image::fromUpload($file, $file->getMimeType())
                    : Files\Document::fromUpload($file, $file->getMimeType()),
            ]
        );

        return FinancialDocumentReaderResponseData::fromFinancialDocumentToScorecardCategoriesMapperResponse($result);
    }
}
