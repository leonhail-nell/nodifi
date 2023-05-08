<?php

namespace Tests\Unit\Lenders\Credentials;

use App\Lenders\Credentials\Concerns\SecuresCredentials;
use App\Nodifi\Encryption\Encrypter;
use Illuminate\Support\Facades\App;
use Tests\TenantedTestCase;

/**
 * @group Lenders
 */
class PepperCredentialsTest extends TenantedTestCase
{
    /** @test */
    public function it_unserializes_legacy_credentials_with_additional_fields(): void
    {
        $credentials = 'O:51:"App\Lenders\Integrations\Pepper\Credentials\Secured":1:{s:11:"credentials";a:4:{s:9:"client_id";s:32:"eep0zahfiebuexo8laNie1BeiDohgeif";s:13:"client_secret";s:32:"eeThee1ou9yei9eeYoo2eeF4iezie4ko";s:11:"loan_writer";s:44:"daniel.adams@positivelendingsolutions.com.au";s:8:"merchant";i:1234;}}⏎';

        $encrypted = App::make(Encrypter::class)->encrypt($credentials);

        $unlockedCredentials = SecuresCredentials::unlock($encrypted);

        $this->assertEquals('daniel.adams@positivelendingsolutions.com.au', $unlockedCredentials->loanWriter);
        $this->assertEquals(1234, $unlockedCredentials->merchant);
    }
}
