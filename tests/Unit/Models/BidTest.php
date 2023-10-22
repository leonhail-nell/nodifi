<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

class BidTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_bid_filename()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $application->people()->save(
            Person::factory()->make([
                'first_name' => 'Jane',
                'last_name' => 'Smith',
            ])
        );

        $application->bid()->save(
            $bid = Bid::factory()->make([
                'updated_at' => '2023-10-09 10:46:10',
            ])
        );

        $this->assertSame('Game Plan-Jane Smith-20231009104610.pdf', $bid->bidFilename);
    }

    /** @test */
    public function it_identifies_bid_borrowers()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        $application->people()->save(
            Person::factory()->make([
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'janesmith@test.com',
            ])
        );

        $application->bid()->save(
            $bid = Bid::factory()->make()
        );

        tap($bid->borrowers()->first(), function (Person $person) {
            $this->assertSame('Jane', $person->first_name);
            $this->assertSame('Smith', $person->last_name);
            $this->assertSame('janesmith@test.com', $person->email);
        });
    }
}
