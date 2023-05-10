<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetYears;
use App\Nodifi\GlassGuide\Exceptions\ClientException;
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
class GetYearsTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    public function setUp(): void
    {
        parent::setUp();

        Soap::fake();
        Cache::store('file')->clear();

        $this->action = $this->app->get(GetYears::class);
    }

    /** @test */
    public function it_retrieves_data()
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetListOfYears(A)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action);
        call_user_func($this->action);
        $result = call_user_func($this->action);

        Soap::assertSentCount(1);
        $this->assertMatchesSnapshot($result);
    }

    /** @test */
    public function it_handles_invalid_response()
    {
        $this->expectException(ClientException::class);
        $this->expectExceptionCode(1);

        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                new stdClass()
            ),
        ]);

        call_user_func($this->action);

        Soap::assertSentCount(1);
        $this->assertNull(Cache::store('file')->get('glassguide.getYears'));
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
            call_user_func($this->action);
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::store('file')->get('glassguide.getYears'));
    }
}
