<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetKilometersAdjustment;
use App\Data\GlassGuide\KilometersAdjustmentData;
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
class GetKilometersAdjustmentTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    public function setUp(): void
    {
        parent::setUp();

        Soap::fake();
        Cache::store('file')->clear();

        $this->action = $this->app->get(GetKilometersAdjustment::class);
    }

    /** @test */
    public function it_retrieves_data()
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetKilometerAdjustment(A,08XI22,15,12)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action, new GlassGuidePageRequest([
            'nvic' => '08XK22',
            'averagekm' => '12',
            'actualkm' => '15',
        ]));
        call_user_func($this->action, new GlassGuidePageRequest([
            'nvic' => '08XK22',
            'averagekm' => '12',
            'actualkm' => '15',
        ]));

        /** @var KilometersAdjustmentData $result */
        $result = call_user_func($this->action, new GlassGuidePageRequest([
            'nvic' => '08XK22',
            'averagekm' => '12',
            'actualkm' => '15',
        ]));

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
                'nvic' => '08XK22',
                'averagekm' => '12',
                'actualkm' => '15',
            ]));
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::store('file')->get('glassguide.getKilometersAdjustment.08XK22.12.15'));
    }
}
