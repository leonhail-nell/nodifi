<?php

namespace Tests\Feature\GlassGuide;

use App\Nodifi\GlassGuide\Contracts\Client;
use App\Nodifi\GlassGuide\Exceptions\ClientException;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('GlassGuide')]
class GlassGuideClientTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2023-01-01');

        $this->client = $this->app->get(Client::class);
    }

    public static function invalidManufacturersProvider(): iterable
    {
        yield 'Old' => [
            '1872',
        ];

        yield 'Junk' => [
            'dsfgd',
        ];
    }

    public static function invalidModelsProvider(): iterable
    {
        yield 'Old Year' => [
            '1872',
            'TOY',
        ];

        yield 'Junk Year' => [
            'dsfgd',
            'TOY',
        ];

        yield 'Junk Manufacturer' => [
            'dsfgd',
            'fdsgdfg',
        ];
    }

    public static function invalidVariantsProvider(): iterable
    {
        yield 'Old Year' => [
            '1872',
            'TOY',
            'CAM',
        ];

        yield 'Junk Year' => [
            'dsfgd',
            'TOY',
            'CAM',
        ];

        yield 'Junk Manufacturer' => [
            '2022',
            'fdsgdfg',
            'CAM',
        ];

        yield 'Junk Model' => [
            '2022',
            'TOY',
            'adsf',
        ];

        yield 'Mismatched Model' => [
            '2022',
            'KIA',
            'CAM',
        ];
    }

    public static function invalidAutoDetailsProvider(): iterable
    {
        yield 'Old Year' => [
            '1872',
            'TOY',
            'CAM',
            'ASCENT',
        ];

        yield 'Junk Year' => [
            'dsfgd',
            'TOY',
            'CAM',
            'ASCENT',
        ];

        yield 'Junk Manufacturer' => [
            '2022',
            'fdsgdfg',
            'CAM',
            'ASCENT',
        ];

        yield 'Junk Model' => [
            '2022',
            'TOY',
            'adsf',
            'ASCENT',
        ];

        yield 'Mismatched Model' => [
            '2022',
            'KIA',
            'CAM',
            'ASCENT',
        ];

        yield 'Junk Variant' => [
            '2022',
            'KIA',
            'CAM',
            '   fds ff ',
        ];
    }

    public static function invalidAutoDetailsSpecificationProvider(): iterable
    {
        yield 'Junk' => [
            'ertwiy',
        ];
    }

    #[Test]
    public function it_can_get_years(): void
    {
        $this->fakeSoapRequest('GetListOfYears(A)');

        $response = $this->client->getYears();

        $this->assertMatchesSnapshot($response);
    }

    #[Test]
    public function it_can_get_manufacturers(): void
    {
        $this->fakeSoapRequest('GetListOfMakesyearFromTo(A,2022,2022)');

        $response = $this->client->getManufacturers('2022');

        $this->assertMatchesSnapshot(collect($response)->toArray());
    }

    #[DataProvider('invalidManufacturersProvider')]
    #[Test]
    public function it_fails_to_get_manufacturers($year): void
    {
        $this->fakeSoapRequest(vsprintf('GetListOfMakesyearFromTo(A,%s,%s)', [
            $year,
            $year,
        ]));

        $this->expectException(ClientException::class);
        $this->expectExceptionCode(1);

        $this->client->getManufacturers($year);
    }

    #[Test]
    public function it_can_get_models(): void
    {
        $this->fakeSoapRequest('GetListOfModelsYearFromTo(A,TOY,2022,2022)');

        $response = $this->client->getModels('2022', 'TOY');

        $this->assertMatchesSnapshot(collect($response)->toArray());
    }

    #[DataProvider('invalidModelsProvider')]
    #[Test]
    public function it_fails_to_get_models($year, $manufacturer): void
    {
        $this->fakeSoapRequest(vsprintf('GetListOfModelsYearFromTo(A,%s,%s,%s)', [
            $manufacturer,
            $year,
            $year,
        ]));

        $this->expectException(ClientException::class);
        $this->expectExceptionCode(1);

        $this->client->getModels($year, $manufacturer);
    }

    #[Test]
    public function it_can_get_variants(): void
    {
        $this->fakeSoapRequest('GetListOfVariants(CAM,TOY,A,2022,2022,2022)');

        $response = $this->client->getVariants('2022', 'TOY', 'CAM');

        $this->assertMatchesSnapshot(collect($response)->toArray());
    }

    #[DataProvider('invalidVariantsProvider')]
    #[Test]
    public function it_fails_to_get_variants($year, $manufacturer, $model): void
    {
        $this->fakeSoapRequest(vsprintf('GetListOfVariants(%s,%s,A,%s,%s,%s)', [
            $model,
            $manufacturer,
            $year,
            $year,
            $year,
        ]));

        $this->expectException(ClientException::class);
        $this->expectExceptionCode(1);

        $this->client->getVariants($year, $manufacturer, $model);
    }

    #[Test]
    public function it_can_get_auto_details(): void
    {
        $this->fakeSoapRequest('GetAutoDetailsSpeByMake(CAM,TOY,A,2022,ASCENT + SAT NAV HYBRID)');

        $response = $this->client->getAutoDetails('2022', 'TOY', 'CAM', 'ASCENT + SAT NAV HYBRID');

        $this->assertMatchesSnapshot(collect($response)->toArray());
    }

    #[Test]
    public function it_can_get_auto_details_without_variant(): void
    {
        $this->fakeSoapRequest('GetAutoDetailsSpeByMake(CAM,TOY,A,2022,)');

        $response = $this->client->getAutoDetails('2022', 'TOY', 'CAM');

        $this->assertMatchesSnapshot(collect($response)->toArray());
    }

    #[DataProvider('invalidAutoDetailsProvider')]
    #[Test]
    public function it_fails_to_get_auto_details($year, $manufacturer, $model, $variant): void
    {
        $this->fakeSoapRequest(vsprintf('GetAutoDetailsSpeByMake(%s,%s,A,%s,%s)', [
            $model,
            $manufacturer,
            $year,
            $variant,
        ]));

        $this->expectException(ClientException::class);
        $this->expectExceptionCode(1);

        $this->client->getAutoDetails($year, $manufacturer, $model, $variant);
    }

    #[Test]
    public function it_can_get_auto_details_specification(): void
    {
        $this->fakeSoapRequest('GetAutoDetailsSpecification(08XK22)');

        $response = $this->client->getAutoDetailsSpecification('08XK22');

        $this->assertMatchesSnapshot($response->toArray());
    }

    #[DataProvider('invalidAutoDetailsSpecificationProvider')]
    #[Test]
    public function it_fails_to_get_auto_details_specification($nvic): void
    {
        $this->fakeSoapRequest(vsprintf('GetAutoDetailsSpecification(%s)', [
            $nvic,
        ]));

        $this->expectException(ClientException::class);
        $this->expectExceptionCode(1);

        $this->client->getAutoDetailsSpecification($nvic);
    }

    #[Test]
    public function it_can_get_kilometers_adjustment(): void
    {
        $this->fakeSoapRequest('GetKilometerAdjustment(A,08XI22,15,12)');

        $response = $this->client->getKilometersAdjustment('08XI22', 12, 15);

        $this->assertMatchesSnapshot($response->toArray());
    }

    private function fakeSoapRequest(string $fixture): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode(
                    $this->fixture(sprintf('glass-guide/%s', $fixture))
                ))
            ),
        ]);
    }
}
