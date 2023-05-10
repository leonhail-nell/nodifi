<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetAutoDetailsSpecification;
use App\Http\Requests\Pages\GlassGuidePageRequest;
use Exception;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use Spatie\Snapshots\MatchesSnapshots;
use stdClass;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

/**
 * @group GlassGuide
 */
class GetAutoDetailsSpecificationTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    public function setUp(): void
    {
        parent::setUp();

        Date::setTestNow('2028-01-01');
        Soap::fake();
        Cache::store('file')->clear();

        $this->action = $this->app->get(GetAutoDetailsSpecification::class);
    }

    /** @test */
    public function it_retrieves_data()
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetAutoDetailsSpecification(08XK22)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action, new GlassGuidePageRequest([
            'nvic' => 'asdf',
        ]));
        call_user_func($this->action, new GlassGuidePageRequest([
            'nvic' => 'asdf',
        ]));
        $result = call_user_func($this->action, new GlassGuidePageRequest([
            'nvic' => 'asdf',
        ]));

        ray($result);

        Soap::assertSentCount(1);
        $this->assertMatchesSnapshot($result->toArray());
    }

    /** @test */
    public function it_handles_invalid_request()
    {
        $result = call_user_func($this->action, new GlassGuidePageRequest([]));

        $this->assertNull($result);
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
                'nvic' => 'foo',
            ]));
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::store('file')->get('glassguide.getAutoDetailsSpecification.foo'));
    }
}
