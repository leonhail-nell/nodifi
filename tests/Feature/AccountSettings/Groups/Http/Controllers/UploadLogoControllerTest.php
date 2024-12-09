<?php

declare(strict_types=1);

use App\AccountSettings\Group\Http\Controllers\UploadLogoController;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

describe(UploadLogoController::class, function () {
    it('will prevent the user from resetting if the have no default group set', function () {
        $user = $this->resolveActor('group_app_manager');
        $user->defaultGroup()->dissociate()->save();

        Passport::actingAs($user->refresh());

        postJson(route('api.v2.account-settings.group.logo.upload'))
            ->assertForbidden();
    });

    it('will prevent a non-authorised user from uploading a logo', function () {
        Passport::actingAs($this->resolveActor('user'));

        postJson(route('api.v2.account-settings.group.logo.upload'))
            ->assertForbidden();
    });

    it('can will validate the file type provided', function (?UploadedFile $file) {
        Passport::actingAs($user = $this->resolveActor('group_app_manager'));

        postJson(route('api.v2.account-settings.group.logo.upload'),
            [
                'groupLogo' => $file,
            ])
            ->assertUnprocessable()
            ->assertValidationFields('groupLogo');

        expect($user->refresh()->defaultGroup)
            ->settings->theme->logoPath->toBeNull();
    })->with([
        'No File provided' => null,
        'Not an image file' => [UploadedFile::fake()->create('logo.pdf')],
        'A file which is too big' => [UploadedFile::fake()->create('logo.png', 1024 * 1024 * 3)],
    ]);

    it('will succeed if a valid upload file is provided', function () {
        Storage::fake();

        Passport::actingAs($user = $this->resolveActor('group_app_manager'));

        postJson(route('api.v2.account-settings.group.logo.upload'),
            [
                'groupLogo' => UploadedFile::fake()->image('logo.png'),
            ])
            ->assertNoContent();

        expect($user->refresh()->defaultGroup)
            ->settings->theme->logoPath->not()->toBeNull();

        Storage::assertExists($user->defaultGroup->settings->theme->logoPath);
    });
});
