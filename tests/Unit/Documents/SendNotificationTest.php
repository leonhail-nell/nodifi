<?php

declare(strict_types=1);

namespace Tests\Unit\Documents;

use App\Documents\Jobs\SendPrivacyAndCreditGuideNotification;
use App\Models\Application\Application;
use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use App\SMS\SMS;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\Test;
use Tests\TenantedTestCase;
use Vinkla\Hashids\Facades\Hashids;

#[Group('DocumentGeneration')]
#[Group('DocumentGeneration-PrivacyDisclosure')]
#[Group('DocumentGeneration-CreditGuide')]
class SendNotificationTest extends TenantedTestCase
{
    use WithFaker;

    #[Test]
    public function it_sends_a_notification_to_a_pccg_for_consumer_application(): void
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory([
                'phone' => '0400000000',
            ])->current()->generated())
            ->create();

        $this->mock(SMS::class)->shouldReceive('send')->withSomeOfArgs('0400000000', __('sms.privacy.consumer', [
            'name' => $person->privacyDisclosure->name,
            'url' => vsprintf('%s/%s/%s', [
                getNodifiDataUrl(),
                'privacy',
                Hashids::encode($person->privacyDisclosure->id),
            ]),
        ]),
        )->once()->andReturn(true);

        expect($person->privacyDisclosure->send_at)->toBeNull();

        SendPrivacyAndCreditGuideNotification::dispatch($person->privacyDisclosure);

        expect($person->privacyDisclosure->refresh()->sent_at)->not->toBeNull();
    }

    #[Test]
    public function it_sends_a_notification_to_pccg_for_commercial_application(): void
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory([
                'phone' => '0400000000',
            ])->current()->generated())
            ->create();

        $person->privacyDisclosure->application()->associate(Application::factory()->commercialEntity()->create())->save();

        $this->mock(SMS::class)->shouldReceive('send')->withSomeOfArgs('0400000000', __('sms.privacy.commercial', [
            'name' => $person->privacyDisclosure->name,
            'url' => vsprintf('%s/%s/%s', [
                getNodifiDataUrl(),
                'privacy',
                Hashids::encode($person->privacyDisclosure->id),
            ]),
        ]),
        )->once()->andReturn(true);

        expect($person->privacyDisclosure->send_at)->toBeNull();

        SendPrivacyAndCreditGuideNotification::dispatch($person->privacyDisclosure);

        expect($person->privacyDisclosure->refresh()->sent_at)->not->toBeNull();
    }

    #[Test]
    public function it_doesnt_send_if_no_pccg_generated(): void
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory())
            ->create();

        $this->mock(SMS::class)->shouldNotReceive('send');

        SendPrivacyAndCreditGuideNotification::dispatch($person->privacyDisclosure);
    }

    #[Test]
    public function it_doesnt_send_if_no_mobile_number(): void
    {
        $person = Person::factory()
            ->has(PrivacyDisclosure::factory([
                'phone' => '1800123456',
            ])->generated())
            ->create();

        $this->mock(SMS::class)->shouldNotReceive('send');

        SendPrivacyAndCreditGuideNotification::dispatch($person->privacyDisclosure);
    }
}
