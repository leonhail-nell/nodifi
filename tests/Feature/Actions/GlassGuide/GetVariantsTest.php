<?php

declare(strict_types=1);

namespace Tests\Feature\Actions\GlassGuide;

use App\Actions\GlassGuide\GetVariants;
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
class GetVariantsTest extends TestCase
{
    use HasPayloads;
    use MatchesSnapshots;

    private $action;

    protected function setUp(): void
    {
        parent::setUp();

        Soap::fake();

        $this->action = $this->app->get(GetVariants::class);
    }

    #[Test]
    public function it_retrieves_data(): void
    {
        Soap::fake([
            config('services.glassguide.base_url') => Response::new(
                json_decode(json_encode($this->fixture('glass-guide/GetListOfVariants(CAM,TOY,A,2022,2022,2022)')))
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
                'model' => 'CAM',
            ]));
        } catch (Exception $ex) {
        }

        Soap::assertSentCount(1);
        $this->assertNull(Cache::get('glassguide.getVariants.2022.TOY.CAM'));
    }
}
