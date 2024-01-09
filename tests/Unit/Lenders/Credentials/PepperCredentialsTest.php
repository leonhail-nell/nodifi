<?php

declare(strict_types=1);

use App\Lenders\Credentials\Concerns\SecuresCredentials;
use App\Nodifi\Encryption\Encrypter;
use Illuminate\Support\Facades\App;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('unserializes legacy credentials with additional fields', function () {
    $credentials = 'O:51:"App\Lenders\Integrations\Pepper\Credentials\Secured":1:{s:11:"credentials";a:4:{s:9:"client_id";s:32:"eep0zahfiebuexo8laNie1BeiDohgeif";s:13:"client_secret";s:32:"eeThee1ou9yei9eeYoo2eeF4iezie4ko";s:11:"loan_writer";s:44:"daniel.adams@positivelendingsolutions.com.au";s:8:"merchant";i:1234;}}⏎';

    $encrypted = App::make(Encrypter::class)->encrypt($credentials);

    $unlockedCredentials = SecuresCredentials::unlock($encrypted);

    expect($unlockedCredentials->loanWriter)->toEqual('daniel.adams@positivelendingsolutions.com.au');
    expect($unlockedCredentials->merchant)->toEqual(1234);
});
