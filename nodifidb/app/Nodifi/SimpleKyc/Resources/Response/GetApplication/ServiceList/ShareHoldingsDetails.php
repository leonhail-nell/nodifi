<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList;

use Spatie\DataTransferObject\DataTransferObject;

class ShareHoldingsDetails extends DataTransferObject
{
	/** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\ServiceList\Shareholder[] $Shareholder */
	public array $Shareholder;
}
