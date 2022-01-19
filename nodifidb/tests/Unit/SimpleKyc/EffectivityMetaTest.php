<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Resources\EffectivityMeta;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

class EffectivityMetaTest extends TestCase
{
    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_value_from_and_current_to()
    {
        $meta = new EffectivityMeta([
            'value' => 'Registered',
            'from' => '01 Apr 2010',
            'to' => '(Current)',
        ]);

        $this->assertSame('Registered', $meta->value);

        $this->assertTrue(Date::parse('01 Apr 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-04-01', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertNull($meta->effectiveTo);
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_value_from_and_to()
    {
        $meta = new EffectivityMeta([
            'value' => 'Registered',
            'from' => '01 Apr 2010',
            'to' => '20 Jan 2022',
        ]);

        $this->assertSame('Registered', $meta->value);

        $this->assertTrue(Date::parse('01 Apr 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-04-01', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertTrue(Date::parse('20 Jan 2022')->eq($meta->effectiveTo));
        $this->assertSame('2022-01-20', $meta->effectiveTo->format('Y-m-d'));
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_name_from_and_current_to()
    {
        $meta = new EffectivityMeta([
            'name' => 'A Test Strategy',
            'from' => '28 Feb 2010',
            'to' => '(Current)',
        ]);

        $this->assertSame('A Test Strategy', $meta->value);

        $this->assertTrue(Date::parse('28 Feb 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-02-28', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertNull($meta->effectiveTo);
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_name_from_and_to()
    {
        $meta = new EffectivityMeta([
            'name' => 'A Test Strategy',
            'from' => '28 Feb 2010',
            'to' => '01 Jan 2022',
        ]);

        $this->assertSame('A Test Strategy', $meta->value);

        $this->assertTrue(Date::parse('28 Feb 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-02-28', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertTrue(Date::parse('01 Jan 2022')->eq($meta->effectiveTo));
        $this->assertSame('2022-01-01', $meta->effectiveTo->format('Y-m-d'));
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_value_effectiveFrom_and_current_effectiveTo()
    {
        $meta = new EffectivityMeta([
            'value' => 'Registered',
            'effectiveFrom' => '01 Apr 2010',
            'effectiveTo' => '(Current)',
        ]);

        $this->assertSame('Registered', $meta->value);

        $this->assertTrue(Date::parse('01 Apr 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-04-01', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertNull($meta->effectiveTo);
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_value_effectiveFrom_and_effectiveTo()
    {
        $meta = new EffectivityMeta([
            'value' => 'Registered',
            'effectiveFrom' => '01 Apr 2010',
            'effectiveTo' => '20 Jan 2022',
        ]);

        $this->assertSame('Registered', $meta->value);

        $this->assertTrue(Date::parse('01 Apr 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-04-01', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertTrue(Date::parse('20 Jan 2022')->eq($meta->effectiveTo));
        $this->assertSame('2022-01-20', $meta->effectiveTo->format('Y-m-d'));
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_name_effectiveFrom_and_current_effectiveTo()
    {
        $meta = new EffectivityMeta([
            'name' => 'A Test Strategy',
            'effectiveFrom' => '28 Feb 2010',
            'effectiveTo' => '(Current)',
        ]);

        $this->assertSame('A Test Strategy', $meta->value);

        $this->assertTrue(Date::parse('28 Feb 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-02-28', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertNull($meta->effectiveTo);
    }

    /**
     * @test
     * @group SimpleKyc-Unit
     */
    public function it_correctly_parses_meta_for_name_effectiveFrom_and_effectiveTo()
    {
        $meta = new EffectivityMeta([
            'name' => 'A Test Strategy',
            'effectiveFrom' => '28 Feb 2010',
            'effectiveTo' => '01 Jan 2022',
        ]);

        $this->assertSame('A Test Strategy', $meta->value);

        $this->assertTrue(Date::parse('28 Feb 2010')->eq($meta->effectiveFrom));
        $this->assertSame('2010-02-28', $meta->effectiveFrom->format('Y-m-d'));

        $this->assertTrue(Date::parse('01 Jan 2022')->eq($meta->effectiveTo));
        $this->assertSame('2022-01-01', $meta->effectiveTo->format('Y-m-d'));
    }
}
