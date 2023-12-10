<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\SMS\SMS;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

/**
 * @group DocumentGeneration
 * @group DocumentGeneration-PrivacyDisclosure
 * @group DocumentGeneration-CreditGuide
 */
class SendNotificationTest extends TenantedTestCase
{
    use WithFaker;

    /** @test */
    public function it_sends_a_notification_for_a_pccg()
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory([
                'phone' => '0400000000',
            ])->current()->generated())
            ->create();

        $this->mock(SMS::class)->shouldReceive('send')->with('0400000000', trans('sms.privacy', [
            'name' => $person->privacyDisclosure->name,
            'url' => vsprintf('%s/%s/%s', [
                getNodifiDataUrl(),
                'privacy',
                Hashids::encode($person->id),
            ]),
        ]))->once()->andReturn(true);

        SendPrivacyAndCreditGuideNotification::dispatch($person);
    }

    /** @test */
    public function it_doesnt_send_if_no_current_privacy_disclosure_exists()
    {
        $person = Person::factory()->create();

        $this->mock(SMS::class)->shouldNotReceive('send');

        SendPrivacyAndCreditGuideNotification::dispatch($person);
    }

    /** @test */
    public function it_doesnt_send_if_no_pccg_generated()
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory())
            ->create();

        $this->mock(SMS::class)->shouldNotReceive('send');

        SendPrivacyAndCreditGuideNotification::dispatch($person);
    }

    /** @test */
    public function it_doesnt_send_if_no_mobile_number()
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory([
                'phone' => '1800123456',
            ])->generated())
            ->create();

        $this->mock(SMS::class)->shouldNotReceive('send');

        SendPrivacyAndCreditGuideNotification::dispatch($person);
    }
}
