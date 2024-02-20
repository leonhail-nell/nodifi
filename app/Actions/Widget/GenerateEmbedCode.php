<?php

declare(strict_types=1);

namespace App\Actions\Widget;

use App\Models\Application\Group;
use App\Nodifi\Widget\Secrets;
use App\Tenant;
use App\User;
use Illuminate\Config\Repository as ConfigRepository;
use RuntimeException;

class GenerateEmbedCode
{
    public function __construct(
        private ConfigRepository $config,
    ) {
    }

    public function __invoke(User $user, Group $group, Tenant $tenant = null)
    {
        $secret = Secrets::make(
            $this->resolveTenant($tenant)->id,
            $group->id,
            $user->id
        );

        return <<<DOC
<!-- Nodifi CX Widget -->
<!-- Group: {$group->name} -->
<!-- User: {$user->email} -->
<div id="nodifi-widget"></div>
<script
    async defer
    type="module"
    data-name="{$this->config->get('widget.name')}"
    data-element="#nodifi-widget"
    data-secret="{$secret->toEncrypted()}"
    src="{$this->prepareUrl()}/widget/nodificx.js"
></script>
DOC;
    }

    private function resolveTenant(?Tenant $tenant): Tenant
    {
        return tap(($tenant ?: tenant()), fn ($resolved) => throw_if(
            empty($resolved),
            new RuntimeException('Could not resolve tenant to generate widget embed code.', 1)
        ));
    }

    private function prepareUrl(): string
    {
        return trim($this->config->get('widget.data_url'), '/');
    }
}
