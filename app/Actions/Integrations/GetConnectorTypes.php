<?php

declare(strict_types=1);

namespace App\Actions\Integrations;

use App\Data\Integrations\ConnectorType;
use App\Models\Application\ConnectorType as ConnectorTypeModel;

class GetConnectorTypes
{
    public function __invoke()
    {
        return ConnectorType::collection(
            ConnectorTypeModel::active()->orderBy('name')->get()
        );
    }
}
