<?php

namespace Tests\Unit\Lenders\Money3\Mapping;

use App\Lenders\Integrations\Money3\DataTransferObjects\Broker;
use App\User;
use Spatie\Snapshots\MatchesSnapshots;
use Tests\Unit\Lenders\Money3\ApplicationSubmissionTest;

/**
 * @group Lenders
 * @group Lenders-Submission
 * @group Lenders-Money3
 * @group Lenders-Money3-Mapping
 */
final class BrokerTest extends ApplicationSubmissionTest
{
    use MatchesSnapshots;

    /** @test */
    public function it_correctly_maps_a_broker()
    {
        $this->assertMatchesJsonSnapshot(
            Broker::fromUser(new User([
                'first_name' => 'Testing',
                'last_name' => 'Admin',
            ]))
                ->withBrokerId(123456)
                ->withCompanyId(789123)
                ->toArray()
        );
    }

    /** @test */
    public function it_correctly_sets_broker_id()
    {
        $broker = Broker::fromUser(new User([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]))
            ->withBrokerId(123456)
            ->toArray();

        $this->assertSame(123456, $broker['id']);
    }

    /** @test */
    public function it_correctly_sets_company_id()
    {
        $broker = Broker::fromUser(new User([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]))
            ->withCompanyId(789123)->toArray();

        $this->assertSame(789123, $broker['companyId']);
    }

    /** @test */
    public function it_correctly_sets_company_name()
    {
        $broker = Broker::fromUser(new User([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]))
            ->withCompanyName('Test Company Name')->toArray();

        $this->assertSame('Test Company Name', $broker['company']);
    }

    /** @test */
    public function it_correctly_overwrite_broker_name()
    {
        $broker = Broker::fromUser(new User([
            'first_name' => 'Testing',
            'last_name' => 'Admin',
        ]))
            ->withBrokerName('Onitsuka', 'Tiger')->toArray();

        $this->assertSame('Onitsuka', $broker['firstName']);
        $this->assertSame('Tiger', $broker['lastName']);
    }

    /** @test */
    public function it_gets_credit_officer_details_when_broker_name_is_null()
    {
        $this->application->forceFill([
            'credit_officer_user_id' => 7,
            'target' => 'Assister',
        ])->save();

        $user = tap($this->application->creditOfficer()->first())->update([
            'first_name' => 'Credit',
            'last_name' => 'Officer',
        ]);
        $broker = Broker::fromUser($user)->withBrokerName(null, null)->toArray();

        $this->assertSame('Credit', $broker['firstName']);
        $this->assertSame('Officer', $broker['lastName']);
    }
}
