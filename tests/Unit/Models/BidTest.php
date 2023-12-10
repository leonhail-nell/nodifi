<?php

declare(strict_types=1);

namespace Tests\Unit\Models;

use App\Models\Application\Application;
use App\Models\Application\Bid;
use App\Models\Application\Part;
use App\Models\Application\Person;
use Tests\TenantedTestCase;

class BidTest extends TenantedTestCase
{
    /** @test */
    public function it_identifies_the_bid_filename()
    {
        /** @var \App\Models\Application\Application */
        $application = Application::factory()->create();

        /** @var \App\Models\Application\Person $primaryPerson */
        $primaryPerson = $application->people()->save(
            Person::factory()->primaryPerson()->make()
        );

        /** @var \App\Models\Application\Part $partPriorityOne */
        $partPriorityOne = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
        );

        $partPriorityOne->parent()->associate($application->loan);
        $partPriorityOne->child()->associate($primaryPerson);
        $partPriorityOne->save();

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

        /** @var \App\Models\Application\Person $primaryPerson */
        $primaryPerson = $application->people()->save(
            Person::factory()->primaryPerson()->make([
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'janesmith@test.com',
            ])
        );

        /** @var \App\Models\Application\Part $part */
        $part = $application->parts()->save(
            Part::factory()->individualPriority1()->make()
        );

        $part->parent()->associate($application->loan);
        $part->child()->associate($primaryPerson);
        $part->save();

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
