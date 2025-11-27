<?php

declare(strict_types=1);

use App\Enums\RequestHeader;
use App\Exceptions\ClientAuthorizationException;
use App\Http\Requests\Api\Integrations\ClientGroupFormRequest;
use App\Models\Application\Group;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class)->group('ApiIntegrations');

beforeEach(function () {
    Route::post('/test-client-group-request', function (ClientGroupFormRequestTest $request) {
        return response()->json([
            'message' => "You're in!",
        ]);
    })->name('test.client-group-request');
});

describe(ClientGroupFormRequest::class, function () {
    it('requires nodifi assigned group and user', function (?Group $group, ?User $user) {
        postJson('/test-client-group-request', headers: [
            RequestHeader::NodifiGroupId->value => $group?->id,
            RequestHeader::NodifiUserId->value => $user?->id,
        ])->assertJson(fn (AssertableJson $json) => $json->where(
            'message',
            ClientAuthorizationException::missingGroupOrUser()->getMessage()
        ))->assertForbidden();
    })->with([
        'Neither group nor user' => [null, null],
        'No group' => [null, fn () => User::factory()->create()],
        'No user' => [fn () => Group::factory()->create(), null],
    ]);

    it('disallows access to inaccessible groups', function () {
        Passport::actingAsClient(test()->createClient());

        postJson('/test-client-group-request', headers: [
            RequestHeader::NodifiGroupId->value => ($group = Group::factory()->create())->id,
            RequestHeader::NodifiUserId->value => User::factory()->hasAttached($group)->create()->id,
        ])->assertJson(fn (AssertableJson $json) => $json->where(
            'message',
            ClientAuthorizationException::inaccessibleGroupOrUserInactive()->getMessage()
        ))->assertForbidden();
    });

    it('disallows access to inactive users', function () {
        Passport::actingAsClient(test()->createClient());

        postJson('/test-client-group-request', headers: [
            RequestHeader::NodifiGroupId->value => ($group = Group::factory()->create())->id,
            RequestHeader::NodifiUserId->value => User::factory()->inactive()->hasAttached($group)->create()->id,
        ])->assertJson(fn (AssertableJson $json) => $json->where(
            'message',
            ClientAuthorizationException::inaccessibleGroupOrUserInactive()->getMessage()
        ))->assertForbidden();
    });

    it('disallows access to users within inaccessible groups', function () {
        Passport::actingAsClient($client = test()->createClient());

        postJson('/test-client-group-request', headers: [
            RequestHeader::NodifiGroupId->value => Group::factory()->hasAttached($client)->create()->id,
            RequestHeader::NodifiUserId->value => User::factory()->active()->has(Group::factory())->create()->id,
        ])->assertJson(fn (AssertableJson $json) => $json->where(
            'message',
            ClientAuthorizationException::inaccessibleGroupOrUserInactive()->getMessage()
        ))->assertForbidden();
    });

    it('allows access to accessible users within accessible groups', function () {
        Passport::actingAsClient($client = test()->createClient());

        postJson('/test-client-group-request', headers: [
            RequestHeader::NodifiGroupId->value => ($group = Group::factory()->hasAttached($client)->create())->id,
            RequestHeader::NodifiUserId->value => User::factory()->active()->hasAttached($group)->create()->id,
        ])->assertJson(fn (AssertableJson $json) => $json->where('message', "You're in!"))->assertOk();
    });

    it('resolves group from request', function () {
        $group = Group::factory()->hasAttached(test()->createClient())->create();

        $request = new ClientGroupFormRequestTest();
        $request->headers->set(RequestHeader::NodifiGroupId->value, $group->id);

        expect($request->group())->is($group)->toBeTrue();
    });

    it('resolves loan writer from request', function () {
        $user = User::factory()->active()->create();

        $request = new ClientGroupFormRequestTest();
        $request->headers->set(RequestHeader::NodifiUserId->value, $user->id);

        expect($request->loanWriter())->is($user)->toBeTrue();
    });
});

class ClientGroupFormRequestTest extends ClientGroupFormRequest
{
    //
}
