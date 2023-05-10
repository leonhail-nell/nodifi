<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetManufacturers;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use Exception;
use Illuminate\Support\Facades\Cache;
use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use Spatie\Snapshots\MatchesSnapshots;
use stdClass;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group GlassGuide
 */
class GetManufacturersTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    public function setUp(): void
    {
        parent::setUp();

        Soap::fake();
        Cache::store('file')->clear();

        $this->action = $this->app->get(GetManufacturers::class);
    }

    /** @test */
    public function it_retrieves_data()
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetListOfMakesYearFromTo(A,2022,2022)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
        ]));
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
        ]));
        $result = call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
        ]));

        Soap::assertSentCount(1);
        $this->assertMatchesSnapshot(collect($result)->toArray());
    }

    /** @test */
    public function it_handles_invalid_request()
    {
        $result = call_user_func($this->action, new GlassGuidePageRequest([]));

        $this->assertEquals([], $result);
    }

    /** @test */
    public function it_doesnt_cache_invalid_response()
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                new stdClass()
            ),
        ]);

        try {
            call_user_func($this->action, new GlassGuidePageRequest([
                'year' => '2022',
            ]));
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::store('file')->get('glassguide.getManufacturers.2022'));
    }
}
