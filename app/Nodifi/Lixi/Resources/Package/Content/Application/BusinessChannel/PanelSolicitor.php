<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel;

use App\Nodifi\Lixi\LixiDataTransferObject;

class PanelSolicitor extends LixiDataTransferObject
{
    public ?string $x_Solicitor;

    public function references(): array
    {
        return [
            'x_Solicitor',
        ];
    }
}
