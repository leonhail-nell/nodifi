<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\DataTransferObjects;

use App\Models\Application\Application;
use App\Models\Application\Asset;

final class AssetsType extends DataTransferObject
{
    /** @var \App\Lenders\Integrations\Westpac\DataTransferObjects\AssetType[]|null */
    public ?array $asset;

    public static function fromApplication(Application $application): static
    {
        return new self([
            'asset' => $application->assets->map(
                fn (Asset $asset) => AssetType::fromAsset($asset),
            )->values()->all(),
        ]);
    }
}
