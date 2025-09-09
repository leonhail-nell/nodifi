<?php

namespace Tests\Unit\Enum\Lender;

use App\Models\Knowledge\Lender;
use App\Nodifi\Enum\LenderIdentifier;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class LenderIdentifierTest extends TestCase
{
    public static function lenderIdentifierProvider(): iterable
    {
        yield 'ACL' => ['ACL', 'lender-logo-afs', Lender::MACQUARIE];

        yield 'AFS' => ['AFS', 'lender-logo-afs', Lender::MACQUARIE];

        yield 'AMMF' => ['AMMF', 'lender-logo-yamaha', Lender::MACQUARIE];

        yield 'Finance1' => ['Finance1', 'lender-logo-finance1', null];

        yield 'FirstMac' => ['First Mac', 'lender-logo-first-mac', Lender::MACQUARIE];

        yield 'GLA' => ['Gla', 'lender-logo-gla', null];

        yield 'Latitude' => ['Latitude', 'lender-logo-latitude', Lender::LATITUDE];

        yield 'Liberty' => ['Liberty', 'lender-logo-liberty', null];

        yield 'Macquarie' => ['Macquarie', 'lender-logo-macquarie', Lender::MACQUARIE];

        yield 'Money3' => ['Money3', 'lender-logo-money3', null];

        yield 'Money Place' => ['MoneyPlace', 'lender-logo-moneyplace', Lender::MACQUARIE];

        yield 'Now Finance' => ['NowFinance', 'lender-logo-now-finance', Lender::MACQUARIE];

        yield 'Pepper' => ['Pepper', 'lender-logo-pepper', Lender::PEPPER];

        yield 'Plenti' => ['Plenti', 'lender-logo-plenti', Lender::PLENTI];

        yield 'Society One' => ['Society One', 'lender-logo-society-one', Lender::WISR];

        yield 'WISR' => ['Wisr', 'lender-logo-wisr', Lender::WISR];
    }

    #[DataProvider('lenderIdentifierProvider')]
    #[Test]
    public function it_identifies_lenders(string $name, string $logo, ?int $hemsLender): void
    {
        $identifier = LenderIdentifier::from(Str::camel($name));

        $this->assertSame($name, $identifier->label);
        $this->assertSame($logo, $identifier->logo());
        $this->assertSame($hemsLender, $identifier->hemsLender());
    }
}
