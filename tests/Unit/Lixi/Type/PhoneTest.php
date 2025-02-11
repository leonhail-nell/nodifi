<?php

namespace Tests\Unit\Lixi\Type;

use App\Nodifi\Lixi\Resources\Types\Phone;
use Illuminate\Testing\Assert;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

#[Group('Lixi')]
#[Group('Lixi-Type')]
class PhoneTest extends TestCase
{
    #[Test]
    public function it_handles_e164_number_format(): void
    {
        $phone = new Phone([
            'number' => '61883338833',
        ]);

        Assert::assertArraySubset([
            'number' => '0883338833',
        ], $phone->toNodifi());

        $this->assertSame('0883338833', $phone->number);
    }

    #[Test]
    public function it_handles_human_number_format(): void
    {
        $phone = new Phone([
            'number' => '0883338833',
        ]);

        Assert::assertArraySubset([
            'number' => '0883338833',
        ], $phone->toNodifi());

        $this->assertSame('0883338833', $phone->number);
    }

    #[Test]
    public function it_handles_e164_mobile_number(): void
    {
        $phone = new Phone([
            'number' => '61498765432',
        ]);

        Assert::assertArraySubset([
            'number' => '0498765432',
        ], $phone->toNodifi());

        $this->assertSame('0498765432', $phone->number);
    }

    #[Test]
    public function it_handles_human_mobile_number(): void
    {
        $phone = new Phone([
            'number' => '0498765432',
        ]);

        Assert::assertArraySubset([
            'number' => '0498765432',
        ], $phone->toNodifi());

        $this->assertSame('0498765432', $phone->number);
    }

    #[Test]
    public function it_handles_no_phone_number(): void
    {
        $phone = new Phone([
            'number' => '',
        ]);

        Assert::assertArraySubset([
            'number' => null,
        ], $phone->toNodifi());

        $this->assertNull($phone->number);
    }

    #[Test]
    public function it_handles_null_phone_number(): void
    {
        $phone = new Phone([
            'number' => null,
        ]);

        Assert::assertArraySubset([
            'number' => null,
        ], $phone->toNodifi());

        $this->assertNull($phone->number);
    }

    #[Test]
    public function it_handles_phone_number_with_spaces(): void
    {
        $phone = new Phone([
            'number' => '08 8333 8833',
        ]);

        Assert::assertArraySubset([
            'number' => '0883338833',
        ], $phone->toNodifi());

        $this->assertSame('0883338833', $phone->number);
    }

    #[Test]
    public function it_handles_e164_phone_number_with_spaces(): void
    {
        $phone = new Phone([
            'number' => '61 8 8333 8833',
        ]);

        Assert::assertArraySubset([
            'number' => '0883338833',
        ], $phone->toNodifi());

        $this->assertSame('0883338833', $phone->number);
    }
}
