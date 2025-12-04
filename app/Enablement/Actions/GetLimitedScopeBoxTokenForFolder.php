<?php

declare(strict_types=1);

namespace App\Enablement\Actions;

use App\Box\Box;
use App\Box\Enums\BoxScope;

final readonly class GetLimitedScopeBoxTokenForFolder
{
    private const array DEFAULT_SCOPES = [
        BoxScope::BaseExplorer,
        BoxScope::ItemDownload,
        BoxScope::ItemUpload,
        BoxScope::ItemDelete,
        BoxScope::ItemRename,
    ];

    public function __construct(
        private Box $box,
    ) {}

    public function __invoke(string $folderId, array $scopes = []): ?string
    {
        return $this->box->scopedToken(
            folderId: $folderId,
            scopes: empty($scopes) ? self::DEFAULT_SCOPES : $scopes
        );
    }
}
