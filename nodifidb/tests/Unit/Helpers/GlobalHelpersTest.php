<?php

namespace Tests\Unit\Helpers;

use App\Nodifi\Enum\Values\Assister;
use Spatie\Enum\Phpunit\EnumAssertions;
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

    /** @test */
    public function it_generates_a_token_url()
    {
        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $this->assertSame(
            'https://nodifi.nodificloud.test?token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test', 'the-token')
        );
    }

    /** @test */
    public function it_generates_a_token_url_with_a_path()
    {
        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $this->assertSame(
            'https://nodifi.nodificloud.test/some/delicious/path?token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test/some/delicious/path', 'the-token')
        );
    }

    /** @test */
    public function it_generates_a_token_url_with_a_query_string()
    {
        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $this->assertSame(
            'https://nodifi.nodificloud.test/?some=parameter&token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test/?some=parameter', 'the-token')
        );

        $this->assertSame(
            'https://nodifi.nodificloud.test?some=parameter&token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test?some=parameter', 'the-token')
        );
    }

    /** @test */
    public function it_generates_a_token_url_with_a_path_and_query_string()
    {
        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $this->assertSame(
            'https://nodifi.nodificloud.test/some/delicious/path?some=parameter&token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test/some/delicious/path?some=parameter', 'the-token')
        );

        $this->assertSame(
            'https://nodifi.nodificloud.test/some/delicious/path/?some=parameter&token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test/some/delicious/path/?some=parameter', 'the-token')
        );
    }

    /** @test */
    public function it_identifies_if_an_array_is_a_multidimensional()
    {
        $this->assertFalse(array_is_multidimensional(['key' => 'value']));
        $this->assertTrue(array_is_multidimensional([
            [
                'key' => 'value',
            ],
            [
                'another' => 'value',
            ],
        ]));
    }

    /** @test */
    public function it_converts_to_an_array_of_arrays()
    {
        $this->assertSame([
            ['single' => 'value'],
        ], array_of_arrays(['single' => 'value']));

        $this->assertSame([
            ['single' => 'value'],
        ], array_of_arrays([
            ['single' => 'value'],
        ]));

        $this->assertSame([], array_of_arrays([]));
        $this->assertSame([], array_of_arrays(null));
    }

    /** @test */
    public function it_converts_an_array_to_an_array_of_objects()
    {
        $this->assertContainsOnlyInstancesOf(
            ValueObject::class,
            $collection = array_of(ValueObject::class, ['single' => 'value'])
        );

        $this->assertCount(1, $collection);

        $this->assertContainsOnlyInstancesOf(
            ValueObject::class,
            $collection = array_of(ValueObject::class, [['single' => 'value']])
        );

        $this->assertCount(1, $collection);
    }

    /** @ttest */
    public function it_handles_converting_an_empty_array()
    {
        $this->assertEmpty(array_of(ValueObject::class, null));
        $this->assertEmpty(array_of(ValueObject::class, []));
    }

    /** @test */
    public function it_handles_getting_default_assister()
    {
        config(['tenants.nodifitestingtenant.assisters.default' => 'nectar-referral-hub']);
        EnumAssertions::assertSameEnum(Assister::nectarReferralHub(), getDefaultAssister());
    }
}

class ValueObject
{
    protected $parameters;

    public function __construct($parameters)
    {
        $this->parameters = $parameters;
    }
}
