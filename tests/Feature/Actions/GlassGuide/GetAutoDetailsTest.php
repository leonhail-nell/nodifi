<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetAutoDetails;
use App\Data\GlassGuide\AutoDetailsData;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use Spatie\LaravelData\DataCollection;
use Spatie\Snapshots\MatchesSnapshots;
use stdClass;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('GlassGuide')]
class GetAutoDetailsTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    protected function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2028-01-01');
        Soap::fake();

        $this->action = $this->app->get(GetAutoDetails::class);
    }

    #[Test]
    public function it_retrieves_data(): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetAutoDetailsSpeByMake(CAM,TOY,A,2022,ASCENT + SAT NAV HYBRID)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
            'model' => 'CAM',
            'variant' => 'ASCENT',
        ]));
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
            'model' => 'CAM',
            'variant' => 'ASCENT',
        ]));
        $result = call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
            'model' => 'CAM',
            'variant' => 'ASCENT',
        ]));

        Soap::assertSentCount(1);
        $this->assertMatchesSnapshot(AutoDetailsData::collect($result, DataCollection::class)->toArray());
    }

    #[Test]
    public function it_retrieves_data_without_variant(): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetAutoDetailsSpeByMake(CAM,TOY,A,2022,)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
            'model' => 'CAM',
        ]));
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
            'model' => 'CAM',
        ]));
        $result = call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
            'model' => 'CAM',
        ]));

        Soap::assertSentCount(1);
        $this->assertMatchesSnapshot(AutoDetailsData::collect($result, DataCollection::class)->toArray());
    }

    #[Test]
    public function it_handles_invalid_request(): void
    {
        $result = call_user_func($this->action, new GlassGuidePageRequest([]));

        $this->assertEquals([], $result);
    }

    #[Test]
    public function it_doesnt_cache_invalid_response(): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                new stdClass()
            ),
        ]);

        try {
            call_user_func($this->action, new GlassGuidePageRequest([
                'year' => '2022',
                'manufacturer' => 'TOY',
                'model' => 'CAM',
                'variant' => 'ASCENT',
            ]));
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::get('glassguide.getAutoDetails.2022.TOY.CAM.ASCENT'));
    }
}
