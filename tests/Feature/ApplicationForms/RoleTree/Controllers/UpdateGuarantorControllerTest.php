<?php

declare(strict_types=1);

namespace Tests\Feature\ApplicationForms\RoleTree\Controllers;

use App\ApplicationForms\RoleTree\Controllers\UpdateGuarantorController;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Part;
use App\Nodifi\Enum\Kinds;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use Tests\TenantedTestCase;

use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class)
    ->group('ApplicationForms');

beforeEach(function () {
    $this->actor = $this->resolveActor('user');

    $this->application = Application::factory()->withLoan()->create([
        'owner_user_id' => $this->actor->id,
    ]);

    $this->guarantor = AddApplicationPart::make($this->application)
        ->add(Business::factory()->trust()->create())
        ->toLoan()
        ->as(Kinds\Part::guarantor())
        ->save();
});

describe(UpdateGuarantorController::class, function () {
    it('authorizes the endpoint', function () {
        $this->application
            ->owner()
            ->associate($this->resolveActor('admin'))
            ->save();

        patchJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.update', [
                'application' => $this->application->guid,
                'part' => $this->guarantor->id,
            ]),
            data: [
                'purpose' => 'I should fail.',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertForbidden();
    });

    it('updates a guarantor', function () {
        patchJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.update', [
                'application' => $this->application->guid,
                'part' => $this->guarantor->id,
            ]),
            data: [
                'purpose' => 'I should succeed.',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect(Part::find($this->guarantor->id)->metadata->purpose)->toBe('I should succeed.');
    });

    it('does not update a node if it is not a guarantor', function () {
        $part = AddApplicationPart::make($this->application)
            ->add(Business::factory()->trust()->create())
            ->toLoan()
            ->as(Kinds\Part::applicant())
            ->save();

        patchJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.update', [
                'application' => $this->application->guid,
                'part' => $part->id,
            ]),
            data: [
                'purpose' => 'I should fail validation.',
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertUnprocessable()
            ->assertValidationFields('node');

        expect(Part::find($this->guarantor->id)->metadata->purpose)->toBe('');
    });

    it('defaults the purpose when set to null', function () {
        patchJson(
            uri: route('api.v2.applications.forms.role-tree.guarantor.update', [
                'application' => $this->application->guid,
                'part' => $this->guarantor->id,
            ]),
            data: [
                'purpose' => null,
            ],
            headers: $this->authenticateAsActor()
        )
            ->assertOk();

        expect(Part::find($this->guarantor->id)->metadata->purpose)->toBe('');
    });
});
