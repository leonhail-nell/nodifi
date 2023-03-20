<?php

namespace Tests\Unit\BrokerBible;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Central\LenderContact;
use App\Models\Central\Lender;
use App\Http\Resources\BrokerBible\Contacts as ContactResource;

/**
 * @group BrokerBible
 */
class LenderContactTest extends TestCase
{
    use RefreshDatabase;

    protected $connectionsToTransact = [
        'central',
    ];

    /** @test */
    public function a_lender_has_contacts()
    {
        $lender = Lender::factory()->create();

        $lender->contacts()->save(
            LenderContact::factory()->create([
                'type' => 'Broker Support',
                'name' => 'Myrna Reichel',
                'phone' => '(03) 9753 7392',
                'email' => 'jenkins.weston@example.com',
                'position' => 'Manager',
                'state' => ['nsw','vic','qld'],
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
                'state' => ['nsw','tas'],
            ])
        );

        $this->assertSame(3, $lender->contacts->count());

        $this->assertTrue(LenderContact::first()->lender->is($lender));
    }
    
    /** @test */
    public function it_returns_individual_contact_by_states()
    {   
        $lenderContact = LenderContact::factory()->create([
            'type' => 'Individual',
            'name' => 'Myrna Reichel',
            'phone' => '(03) 9753 7392',
            'email' => 'jenkins.weston@example.com',
            'position' => 'Manager',
            'state' => ['nsw','vic','qld'],
        ],);
        
        $data = $lenderContact->perStates()->toArray();
        
        $this->assertSame(3, count($data));
        $this->assertArrayHasKey('New South Wales', $data);
        $this->assertArrayHasKey('Victoria', $data);
        $this->assertArrayHasKey('Queensland', $data);
        
    }
}
