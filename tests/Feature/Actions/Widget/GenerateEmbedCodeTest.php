<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\Widget;

use App\Actions\Widget\GenerateEmbedCode;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;

#[Group('Widget')]
class GenerateEmbedCodeTest extends TenantedTestCase
{
    private GenerateEmbedCode $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = app()->make(GenerateEmbedCode::class);

        Config::set(['widget.data_url' => 'http://localhost']);
    }

    #[Test]
    public function it_generates_embed_code_with_tenant(): void
    {
        Crypt::shouldReceive('encryptString')->once()->andReturn('the-widget-secret');

        $embedCode = $this->action->__invoke(
            $this->resolveActor('admin'),
            $this->resolveActor('admin')->groups->first(),
        );

        $this->assertEquals(<<<'DOC'
<!-- Nodifi CX Widget -->
<!-- Group: Testing Group -->
<!-- User: testing.admin@nodifi.com.au -->
<div id="nodifi-widget"></div>
<script
    async defer
    type="module"
    data-name="MyLeadGeneratorAssetWidget"
    data-element="#nodifi-widget"
    data-secret="the-widget-secret"
    src="http://localhost/widget/nodificx.js"
></script>
DOC, $embedCode);
    }

    #[Test]
    public function it_generates_embed_code_without_tenant(): void
    {
        Crypt::shouldReceive('encryptString')->once()->andReturn('the-widget-secret');

        $embedCode = $this->action->__invoke(
            $this->resolveActor('admin'),
            $this->resolveActor('admin')->groups->first(),
        );

        $this->assertEquals(<<<'DOC'
<!-- Nodifi CX Widget -->
<!-- Group: Testing Group -->
<!-- User: testing.admin@nodifi.com.au -->
<div id="nodifi-widget"></div>
<script
    async defer
    type="module"
    data-name="MyLeadGeneratorAssetWidget"
    data-element="#nodifi-widget"
    data-secret="the-widget-secret"
    src="http://localhost/widget/nodificx.js"
></script>
DOC, $embedCode);
    }
}
