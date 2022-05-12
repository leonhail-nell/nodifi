<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class PortfolioFund extends FlexibleDataTransferObject
{
    public ?string $portfolioFundID;

    public ?string $portfolioFundName;
}
