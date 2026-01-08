<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\ExternalApi\Http\Concerns\HasNoUser;
use App\ExternalApi\Http\Requests\ClientTokenRequest;
use App\Models\Application\Group;
use App\User;
use Illuminate\Auth\Access\AuthorizationException;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class)->group('ExternalApi');

describe(ClientTokenRequest::class, function () {
    it('requires group and user headers when a bearer token is not present', function () {
        ClientTokenTestRequest::create('/', 'GET')->validateResolved();
    })->throws(AuthorizationException::class, 'Missing request headers.');

    it('requires that the group has a value set when required', function () {
        Passport::actingAsClient(test()->createClient());

        $request = ClientTokenTestRequest::create('/', 'GET')->setContainer(app());

        $request->headers->set(RequestHeader::NodifiGroupId->value, '');
        $request->headers->set(RequestHeader::NodifiUserId->value, '123098');

        $request->validateResolved();
    })->throws(AuthorizationException::class, 'Missing request headers.');

    it('requires that the user has a value set when required', function () {
        Passport::actingAsClient(test()->createClient());

        $request = ClientTokenTestRequest::create('/', 'GET')->setContainer(app());

        $request->headers->set(RequestHeader::NodifiGroupId->value, '987123');
        $request->headers->set(RequestHeader::NodifiUserId->value, '');

        $request->validateResolved();
    })->throws(AuthorizationException::class, 'Missing request headers.');

    it('allows a request when a bearer token is present', function () {
        $user = User::factory()->b2b()->withDefaultGroup()->active()->create();

        Passport::actingAs($user, guard: 'api');

        $request = ClientTokenTestRequest::create('/', 'GET')->setContainer(app());
        $request->headers->set(RequestHeader::NodifiGroupId->value, $user->default_group_id);
        $request->headers->set(RequestHeader::NodifiUserId->value, $user->id);

        $request->validateResolved();

        expect($request)
            ->headers->has(RequestHeader::NodifiGroupId->value)->toBeFalse()
            ->headers->has(RequestHeader::NodifiUserId->value)->toBeFalse();
    });

    it('requires group and user are accessible to the token client', function () {
        Passport::actingAsClient(test()->createClient());

        $user = User::factory()
            ->recycle(Group::factory())
            ->for(Group::factory(), 'defaultGroup')
            ->hasAttached(Group::factory())
            ->active()
            ->create();

        $request = ClientTokenTestRequest::create('/', 'GET');
        $request->headers->set(RequestHeader::NodifiGroupId->value, $user->default_group_id);
        $request->headers->set(RequestHeader::NodifiUserId->value, $user->id);

        $request->validateResolved();
    })->throws(AuthorizationException::class, 'Group or user inaccessible.');

    it('requires that the accessible user is active', function () {
        Passport::actingAsClient($client = test()->createClient());

        $group = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        $user = User::factory()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->create();

        $request = ClientTokenTestRequest::create('/', 'GET')->setContainer(app());
        $request->headers->set(RequestHeader::NodifiGroupId->value, $user->default_group_id);
        $request->headers->set(RequestHeader::NodifiUserId->value, $user->id);

        $request->validateResolved();
    })->throws(AuthorizationException::class, 'Group or user inaccessible.');

    it('handles authorising an otherwise valid client token request', function () {
        Passport::actingAsClient($client = test()->createClient());

        $group = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        $user = User::factory()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->active()
            ->create();

        $request = ClientTokenForbiddenTestRequest::create('/', 'GET')->setContainer(app());
        $request->headers->set(RequestHeader::NodifiGroupId->value, $user->default_group_id);
        $request->headers->set(RequestHeader::NodifiUserId->value, $user->id);

        $request->validateResolved();
    })->throws(AuthorizationException::class, 'This action is unauthorised.');

    it('authorises a request with valid group and user', function () {
        Passport::actingAsClient($client = test()->createClient());

        $group = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        $user = User::factory()
            ->for($group, 'defaultGroup')
            ->hasAttached($group)
            ->active()
            ->create();

        $request = ClientTokenTestRequest::create('/', 'GET')->setContainer(app());
        $request->headers->set(RequestHeader::NodifiGroupId->value, $user->default_group_id);
        $request->headers->set(RequestHeader::NodifiUserId->value, $user->id);

        $request->validateResolved();
    })->throwsNoExceptions();

    it('requires that the group has a value set when required without a user', function () {
        Passport::actingAsClient(test()->createClient());

        $request = ClientTokenWithoutUserTestRequest::create('/', 'GET')->setContainer(app());
        $request->headers->set(RequestHeader::NodifiGroupId->value, '');

        $request->validateResolved();
    })->throws(AuthorizationException::class, 'Missing request headers.');

    it('authorises a request that does not require a user to be set', function () {
        Passport::actingAsClient($client = test()->createClient());

        $group = $client->groups()->save(
            Group::factory()->canOwnApplications()->make()
        );

        $request = ClientTokenWithoutUserTestRequest::create('/', 'GET')->setContainer(app());
        $request->headers->set(RequestHeader::NodifiGroupId->value, $group->id);

        $request->validateResolved();
    })->throwsNoExceptions();
});

class ClientTokenTestRequest extends ClientTokenRequest
{
    public function authorize()
    {
        return true;
    }
}

class ClientTokenForbiddenTestRequest extends ClientTokenRequest
{
    public function authorize()
    {
        return false;
    }
}

class ClientTokenWithoutUserTestRequest extends ClientTokenRequest
{
    use HasNoUser;

    public function authorize()
    {
        return true;
    }
}
