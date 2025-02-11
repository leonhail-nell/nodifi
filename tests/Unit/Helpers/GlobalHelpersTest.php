<?php

namespace Tests\Unit\Helpers;

use App\Enums\Person\Title;
use App\Lenders\Integrations\Westpac\Enum\ApplicantRole;
use App\Nodifi\Enum\Values\Assister;
use App\Nodifi\Money\Money;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\Test;
use Spatie\Enum\Phpunit\EnumAssertions;
use Stringable;
use Tests\TenantedTestCase;

class GlobalHelpersTest extends TenantedTestCase
{
    #[Test]
    public function it_handles_getting_bare_nodifi_cloud_url(): void
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test', getNodifiCloudUrl());
    }

    #[Test]
    public function it_handles_getting_nodifi_cloud_url_with_path(): void
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test/testing', getNodifiCloudUrl('/testing'));
        $this->assertSame('https://nodifi.nodifidata.test/testing', getNodifiCloudUrl('testing'));
    }

    #[Test]
    public function it_handles_getting_nodifi_cloud_url_with_query_params(): void
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test', getNodifiCloudUrl(null, ['testing' => null]));
        $this->assertSame('https://nodifi.nodifidata.test/?testing=', getNodifiCloudUrl(null, ['testing' => '']));
        $this->assertSame('https://nodifi.nodifidata.test/?testing=something', getNodifiCloudUrl(null, ['testing' => 'something']));
    }

    #[Test]
    public function it_handles_getting_nodifi_cloud_url_with_path_and_query_params(): void
    {
        config([
            'app.nodifi_cloud_protocol' => 'https',
            'app.nodifi_cloud_domain' => 'nodifidata.test',
        ]);

        $this->assertSame('https://nodifi.nodifidata.test/something', getNodifiCloudUrl('/something', ['testing' => null]));
        $this->assertSame('https://nodifi.nodifidata.test/something?testing=', getNodifiCloudUrl('/something', ['testing' => '']));
        $this->assertSame('https://nodifi.nodifidata.test/something?testing=something', getNodifiCloudUrl('something', ['testing' => 'something']));
    }

    #[Test]
    public function it_identifies_the_nodifi_cloud_domain(): void
    {
        config([
            'app.nodifi_cloud_domain' => 'nodificloud.test',
        ]);

        $this->assertSame('nodifi.nodificloud.test', getNodifiCloudDomain());
    }

    #[Test]
    public function it_generates_a_token_url(): void
    {
        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $this->assertSame(
            'https://nodifi.nodificloud.test?token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test', 'the-token')
        );
    }

    #[Test]
    public function it_generates_a_token_url_with_a_path(): void
    {
        config(['app.nodifi_cloud_domain' => 'nodificloud.test']);

        $this->assertSame(
            'https://nodifi.nodificloud.test/some/delicious/path?token=the-token',
            getTokenisedUrl('https://nodifi.nodificloud.test/some/delicious/path', 'the-token')
        );
    }

    #[Test]
    public function it_generates_a_token_url_with_a_query_string(): void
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

    #[Test]
    public function it_generates_a_token_url_with_a_path_and_query_string(): void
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

    #[Test]
    public function it_identifies_if_an_array_is_a_multidimensional(): void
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

    #[Test]
    public function it_converts_to_an_array_of_arrays(): void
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

    #[Test]
    public function it_converts_an_array_to_an_array_of_objects(): void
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

    #[Test]
    public function it_handles_converting_an_empty_array(): void
    {
        $this->assertEmpty(array_of(ValueObject::class, null));
        $this->assertEmpty(array_of(ValueObject::class, []));
    }

    #[Test]
    public function it_handles_getting_default_assister(): void
    {
        config(['tenants.nodifitestingtenant.assisters.default' => 'nodifi-referral-hub']);
        EnumAssertions::assertSameEnum(Assister::nodifiReferralHub(), getDefaultAssister());
    }

    #[Test]
    public function it_converts_arrays_of_strings(): void
    {
        $this->assertSame([
            'string',
            '',
            'AUS',
            'Mr',
            'Borrower',
            '100.00',
        ], array_of_strings([
            'string',
            null,
            Str::of('Australia')->toCountryCode(), // Stringable
            Title::Mr,
            ApplicantRole::Borrower,
            Money::make(100),
        ]));

        $this->assertSame([], array_of_strings([]));
        $this->assertSame([], array_of_strings(null));
    }

    #[Test]
    public function it_selectively_converts_arrays_of_strings(): void
    {
        $this->assertSame([
            'string' => 'string',
            'null' => '',
            'boolean' => true,
            'integer' => 1,
            'float' => 42.00,
            'stringable' => 'AUS',
        ], array_of_strings([
            'string' => 'string',
            'null' => null,
            'boolean' => true,
            'integer' => 1,
            'float' => 42.00,
            'stringable' => Str::of('Australia')->toCountryCode(),
        ], only: [
            'string', 'null', 'stringable',
        ]));
    }

    #[Test]
    public function it_selectively_omits_arrays_of_strings(): void
    {
        $this->assertSame([
            'string' => 'string',
            'null' => '',
            'boolean' => true,
            'integer' => 1,
            'float' => 42.00,
            'stringable' => 'AUS',
        ], array_of_strings([
            'string' => 'string',
            'null' => null,
            'boolean' => true,
            'integer' => 1,
            'float' => 42.00,
            'stringable' => Str::of('Australia')->toCountryCode(),
        ], except: [
            'boolean', 'integer', 'float',
        ]));
    }

    #[Test]
    public function it_does_not_cast_objects(): void
    {
        $object = new class()
        {
            public string $greet = 'Hello';
        };

        $this->assertSame($object, array_of_strings([$object])[0]);
    }

    #[Test]
    public function it_casts_stringables(): void
    {
        $object = new class() implements Stringable
        {
            private string $greet = 'Hello';

            public function __toString(): string
            {
                return $this->greet;
            }
        };

        $this->assertSame('Hello', array_of_strings([$object])[0]);
    }

    #[Test]
    public function it_does_not_cast_nested_arrays(): void
    {
        $this->assertSame([
            'string',
            [],
        ], array_of_strings(['string', []]));
    }

    #[Test]
    public function it_handles_no_linked_domains_when_resolving_subdomain(): void
    {
        $originalDomain = tenant()->domains->first()->domain;

        $this->assertSame('nodifi', getCurrentTenantSubdomain());

        tenant()->domains->each->delete();

        tenant()->refresh();

        $this->assertSame('app', getCurrentTenantSubdomain());

        $this->setTenantDomain($originalDomain);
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
