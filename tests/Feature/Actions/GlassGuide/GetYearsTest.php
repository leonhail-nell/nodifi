<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetYears;
use App\Nodifi\GlassGuide\Exceptions\ClientException;
use Exception;
use Illuminate\Support\Facades\Cache;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use RicorocksDigitalAgency\Soap\Facades\Soap;
use RicorocksDigitalAgency\Soap\Response\Response;
use Spatie\Snapshots\MatchesSnapshots;
use stdClass;
use Tests\Concerns\HasPayloads;
use Tests\TestCase;

#[Group('GlassGuide')]
class GetYearsTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    protected function setUp(): void
    {
        parent::setUp();

        Soap::fake();

        $this->action = $this->app->get(GetYears::class);
    }

    #[Test]
    public function it_retrieves_data(): void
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

    #[Test]
    public function it_handles_invalid_response(): void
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
        $this->assertNull(Cache::get('glassguide.getYears'));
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
            call_user_func($this->action);
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::get('glassguide.getYears'));
    }
}
