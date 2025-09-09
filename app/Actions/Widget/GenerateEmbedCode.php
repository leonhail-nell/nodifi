<?php

declare(strict_types=1);

namespace App\Actions\Widget;

use App\Models\Application\Group;
use App\Nodifi\Widget\Secrets;
use App\User;
use Illuminate\Config\Repository as ConfigRepository;

class GenerateEmbedCode
{
    public function __construct(
        private ConfigRepository $config,
    ) {}

    public function __invoke(User $user, Group $group)
    {
        $secret = Secrets::make(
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

    private function prepareUrl(): string
    {
        return trim($this->config->get('widget.data_url'), '/');
    }
}
