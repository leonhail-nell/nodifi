<?php

namespace Tests\Unit\SimpleKyc;

use App\Nodifi\SimpleKyc\Resources\EffectivityMeta;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

/**
 * @group SimpleKyc
 */
class EffectivityMetaTest extends TestCase
{
    /**
     * @test
     *
     * @group SimpleKyc-Unit
     *
     * @dataProvider effectivityMetaProvider
     */
    public function it_correctly_parses_meta_for_value_from_and_current_to(
        array $parameters,
        ?string $value,
        CarbonInterface $from,
        string $fromString,
        ?CarbonInterface $to,
        ?string $toString
    ): void {
        $meta = new EffectivityMeta($parameters);

        $this->assertSame($value, $meta->value);

        $this->assertTrue($meta->effectiveFrom->eq($from));
        $this->assertSame($fromString, $meta->effectiveFrom->toDateString());

        if (is_null($to)) {
            $this->assertNull($meta->effectiveTo);
        } else {
            $this->assertTrue($meta->effectiveTo->eq($to));
            $this->assertSame($toString, $meta->effectiveTo->toDateString());
        }
    }

    public function effectivityMetaProvider(): array
    {
        return [
            'Current GST Status' => [
                ['value' => 'Registered', 'from' => '01 Apr 2010', 'to' => '(Current)'],
                ...['Registered', Date::parse('01 Apr 2010'), '2010-04-01', null, null],
            ],
            'Past GST Status' => [
                ['value' => 'Registered', 'from' => '01 Apr 2010', 'to' => '20 Jan 2022'],
                ...['Registered', Date::parse('01 Apr 2010'), '2010-04-01', Date::parse('20 Jan 2022'), '2022-01-20'],
            ],

            'Current ABN Status' => [
                ['value' => 'Active', 'from' => '11 Jun 2015', 'to' => '(Current)'],
                ...['Active', Date::parse('11 Jun 2015'), '2015-06-11', null, null],
            ],
            'Past ABN Status' => [
                ['value' => 'Inactive', 'from' => '11 Jun 2015', 'to' => '20 Jan 2022'],
                ...['Inactive', Date::parse('11 Jun 2015'), '2015-06-11', Date::parse('20 Jan 2022'), '2022-01-20'],
            ],

            'Current business location' => [
                ['value' => 'VIC 3004', 'from' => '23 Sep 2015', 'to' => '(Current)'],
                ...['VIC 3004', Date::parse('23 Sep 2015'), '2015-09-23', null, null],
            ],
            'Past business location' => [
                ['value' => 'NSW 2000', 'from' => '17 Sep 2015', 'to' => '23 Sep 2015'],
                ...['NSW 2000', Date::parse('17 Sep 2015'), '2015-09-17', Date::parse('23 Sep 2015'), '2015-09-23'],
            ],

            'Current business name' => [
                ['value' => 'School Infrastructure', 'from' => '13 May 2021', 'to' => '(Current)'],
                ...['School Infrastructure', Date::parse('13 May 2021'), '2021-05-13', null, null],
            ],
            'Past business name' => [
                ['value' => 'Public Schools NSW, Macquarie Park', 'from' => '07 Sep 2020', 'to' => '31 Dec 2020'],
                ...['Public Schools NSW, Macquarie Park', Date::parse('07 Sep 2020'), '2020-09-07', Date::parse('31 Dec 2020'), '2020-12-31'],
            ],

            'Current trading name' => [
                ['name' => 'THE INDEPENDENT CHURCH OF AUSTRALIA', 'effectiveFrom' => '08 Nov 2000', 'effectiveTo' => '(Current)'],
                ...['THE INDEPENDENT CHURCH OF AUSTRALIA', Date::parse('08 Nov 2000'), '2000-11-08', null, null],
            ],
            'Past trading name' => [
                ['name' => 'AUSTRALIAN COLLEGE OF PSYCHODRAMA', 'effectiveFrom' => '17 May 2000', 'effectiveTo' => '08 Nov 2000'],
                ...['AUSTRALIAN COLLEGE OF PSYCHODRAMA', Date::parse('17 May 2000'), '2000-05-17', Date::parse('08 Nov 2000'), '2000-11-08'],
            ],

            'Current entity status' => [
                ['entityStatusCode' => 'Active', 'effectiveFrom' => '2006-01-01', 'effectiveTo' => '0001-01-01'],
                ...['Active', Date::parse('2006-01-01'), '2006-01-01', null, null],
            ],

            'Item without value' => [
                ['effectiveFrom' => '2006-10-01', 'effectiveTo' => '2020-12-16'],
                ...[null, Date::parse('2006-10-01'), '2006-10-01', Date::parse('2020-12-16'), '2020-12-16'],
            ],

            'Former name' => [
                ['organisationName' => 'DUN BRADSTREET (NOMINEES) PTY. LIMITED', 'startDate' => '2015-11-26', 'endDate' => '2018-06-13'],
                ...['DUN BRADSTREET (NOMINEES) PTY. LIMITED', Date::parse('2015-11-26'), '2015-11-26', Date::parse('2018-06-13'), '2018-06-13'],
            ],

            'Current ACNC Registration' => [
                ['status' => 'Registered', 'from' => '2012-12-03', 'to' => '0001-01-01'],
                ...['Registered', Date::parse('2012-12-03'), '2012-12-03', null, null],
            ],
        ];
    }
}
