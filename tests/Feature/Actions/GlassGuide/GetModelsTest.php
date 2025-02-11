<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetModels;
use App\Http\Requests\Pages\GlassGuidePageRequest;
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
class GetModelsTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    protected function setUp(): void
    {
        parent::setUp();

        Soap::fake();

        $this->action = $this->app->get(GetModels::class);
    }

    #[Test]
    public function it_retrieves_data(): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetListOfModelsYearFromTo(A,TOY,2022,2022)')))
            ),
        ]);

        // Call multiple times to test caching.
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
        ]));
        call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
        ]));
        $result = call_user_func($this->action, new GlassGuidePageRequest([
            'year' => '2022',
            'manufacturer' => 'TOY',
        ]));

        Soap::assertSentCount(1);
        $this->assertMatchesSnapshot(collect($result)->toArray());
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
            ]));
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::get('glassguide.getModels.2022.TOY'));
    }
}
