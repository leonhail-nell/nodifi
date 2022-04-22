<?php

namespace Tests\Unit;

use Tests\TenantedTestCase;

class GlobalHelpersTest extends TenantedTestCase
{
    /** @test */
    public function it_handles_getting_bare_nodifi_cloud_url()
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test', getNodifiCloudUrl());
    }

    /** @test */
    public function it_handles_getting_nodifi_cloud_url_with_path()
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test/testing', getNodifiCloudUrl('/testing'));
        $this->assertSame('https://nodifi.nodifidata.test/testing', getNodifiCloudUrl('testing'));
    }

    /** @test */
    public function it_handles_getting_nodifi_cloud_url_with_query_params()
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test', getNodifiCloudUrl(null, ['testing' => null]));
        $this->assertSame('https://nodifi.nodifidata.test/?testing=', getNodifiCloudUrl(null, ['testing' => '']));
        $this->assertSame('https://nodifi.nodifidata.test/?testing=something', getNodifiCloudUrl(null, ['testing' => 'something']));
    }

    /** @test */
    public function it_handles_getting_nodifi_cloud_url_with_path_and_query_params()
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test/something', getNodifiCloudUrl('/something', ['testing' => null]));
        $this->assertSame('https://nodifi.nodifidata.test/something?testing=', getNodifiCloudUrl('/something', ['testing' => '']));
        $this->assertSame('https://nodifi.nodifidata.test/something?testing=something', getNodifiCloudUrl('something', ['testing' => 'something']));
    }

    /** @test */
    public function it_identifies_the_nodifi_cloud_domain()
    {
        config([
            'app.nodifi_cloud_domain' => 'nodificloud.test',
        ]);

        $this->assertSame('nodifi.nodificloud.test', getNodifiCloudDomain());
    }
}
