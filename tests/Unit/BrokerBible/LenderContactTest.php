<?php

namespace Tests\Unit\BrokerBible;

use App\Models\Central\Lender;
use App\Models\Central\LenderContact;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

#[Group('BrokerBible')]
class LenderContactTest extends TestCase
{
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    #[Test]
    public function a_lender_has_contacts(): void
    {
        $lender = Lender::factory()->create();

        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Broker Support',
                'name' => 'Myrna Reichel',
                'phone' => '(03) 9753 7392',
                'email' => 'jenkins.weston@example.com',
                'position' => 'Manager',
                'state' => ['nsw', 'vic', 'qld'],
            ])
        );

        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Customer Support',
                'name' => 'Angeline Towne',
                'phone' => '07-7555-2229',
                'email' => 'prohaska.geovanni@example.org',
                'position' => 'Manager',
                'state' => ['nsw'],
            ])
        );

        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Individual',
                'name' => 'Raymond Vandervort I',
                'phone' => '0647-8117',
                'email' => 'mtorp@example.com',
                'position' => 'Janitor',
                'state' => ['nsw', 'tas'],
            ])
        );

        $this->assertSame(3, $lender->contacts->count());

        $this->assertTrue(LenderContact::first()->lender->is($lender));
    }
}
