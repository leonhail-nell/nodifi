<?php

declare(strict_types=1);

namespace App\Calculators\StatementsOfPosition\Controllers;

use App\Calculators\StatementsOfPosition\Data\Input;
use App\Calculators\StatementsOfPosition\Requests\StatementOfPositionRequest;
use App\Documents\Documents;
use App\Documents\StatementOfPosition;
use App\Enums\ApiGroup;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use Illuminate\Support\Facades\Auth;

class DownloadStatementOfPositionController
{
    #[Operation('Download Statement of Position')]
    #[Tag(ApiGroup::Tools->value)]
    #[Request(StatementOfPositionRequest::class)]
    #[Response(
        description: 'A download response containing the PDF.',
        type: 'application/pdf'
    )]
    public function __invoke(
        StatementOfPositionRequest $request,
        Documents $documents,
    ) {
        return $documents
            ->generatePdf(new StatementOfPosition(
                name: $request->name ?: '',
                input: Input::from($request),
                logoPath: Auth::user()?->defaultGroup?->logoPath(),
            ))
            ->download();
    }
}
