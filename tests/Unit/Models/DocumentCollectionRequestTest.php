<?php

declare(strict_types=1);

use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Notifications\DocumentsReceived;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use App\User;
use Illuminate\Support\Facades\Date;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

it('can list required documents for a request', function () {
    $request = DocumentCollectionRequest::factory()
        ->withSubject(DocumentCollectionSubject::factory()->withPerson()->withDocument()->create())
        ->withSubject(DocumentCollectionSubject::factory()->withBusiness()->withDocument()->create())
        ->withSubject(DocumentCollectionSubject::factory()->withPerson()->withDocument()->create())
        ->create();

    expect($request->documents)->toHaveCount(3);
});

it('can list the businesses that require documents for a request', function () {
    $business1 = Business::factory()->create();

    $business2 = Business::factory()->create();

    $request = DocumentCollectionRequest::factory()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson()
            ->withDocument()
            ->create()
        )
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness($business1)
            ->withDocument()
            ->create()
        )
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness($business2)
            ->withDocument()
            ->withDocument()
            ->create()
        )
        ->create();

    expect($request)
        ->subjects->toHaveCount(3)
        ->people->toHaveCount(1)
        ->businesses->toHaveCount(2)
        ->businesses->get(0)->id->toBe($business1->id)
        ->businesses->get(1)->id->toBe($business2->id)
        ->documents->toHaveCount(4);
});

it('can list the individuals that require documents for a request', function () {
    $person1 = Person::factory()->create();

    $person2 = Person::factory()->create();

    $request = DocumentCollectionRequest::factory()
        ->withSubject(DocumentCollectionSubject::factory()
            ->withBusiness()
            ->withDocument()
            ->create()
        )
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person1)
            ->withDocument()
            ->create()
        )
        ->withSubject(DocumentCollectionSubject::factory()
            ->withPerson($person2)
            ->withDocument()
            ->withDocument()
            ->create()
        )
        ->create();

    expect($request)
        ->subjects->toHaveCount(3)
        ->businesses->toHaveCount(1)
        ->people->toHaveCount(2)
        ->people->get(0)->id->toBe($person1->id)
        ->people->get(1)->id->toBe($person2->id)
        ->documents->toHaveCount(4);
});

it('can identify if the request should be sent via phone', function () {
    $request = DocumentCollectionRequest::factory()
        ->viaPhone()
        ->withRecipient(Person::factory()->create([
            'mobile_phone' => '0411111111',
        ]))
        ->create();

    expect($request)
        ->is_for_custom_recipient->toBeFalse()
        ->routeNotificationForSms()->toBe('0411111111');
});

it('can identify if the request should be sent via email', function () {
    $request = DocumentCollectionRequest::factory()
        ->viaEmail()
        ->withRecipient(Person::factory()->create([
            'first_name' => 'Foo',
            'middle_name' => '',
            'last_name' => 'Bar',
            'email' => 'foo@bar.com',
        ]))
        ->create();

    expect($request)
        ->is_for_custom_recipient->toBeFalse()
        ->routeNotificationForMail()->toEqual(['foo@bar.com' => 'Foo Bar']);
});

it('can identify if the request should be sent to a custom phone', function () {
    $request = DocumentCollectionRequest::factory()
        ->viaPhone()
        ->create([
            'recipient_phone' => '1234',
        ]);

    expect($request)
        ->is_for_custom_recipient->toBeTrue()
        ->routeNotificationForSms()->toBe('1234');
});

it('can identify if the request should be sent to a custom email', function () {
    $request = DocumentCollectionRequest::factory()
        ->viaEmail()
        ->create([
            'recipient_email' => 'lorem@ipsum.com',
        ]);

    expect($request)
        ->is_for_custom_recipient->toBeTrue()
        ->routeNotificationForMail()->toEqual(['lorem@ipsum.com']);
});

it('revokes a request when `revoked_at` is set', function () {
    $revoked = DocumentCollectionRequest::factory()
        ->revoked()
        ->create();

    $notRevoked = DocumentCollectionRequest::factory()
        ->create();

    expect($revoked->is_revoked)->toBeTrue();
    expect($notRevoked->is_revoked)->toBeFalse();
});

it('expires a request when `expires_at` is in the past', function () {
    $expired = DocumentCollectionRequest::factory()
        ->expired()
        ->create();

    $notExpired = DocumentCollectionRequest::factory()
        ->create();

    expect($expired->is_expired)->toBeTrue();
    expect($notExpired->is_expired)->toBeFalse();
});

it('will not expire the request regardless of time if the request is enabled in the client portal', function () {
    $expiredUsually = DocumentCollectionRequest::factory()
        ->expired()
        ->isEnabledInClientPortal()
        ->create();

    expect($expiredUsually->is_expired)->toBeFalse();
});

it('voids a request when the application is closed', function () {
    $hasClosedApplication = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->settled()->create())
        ->create();

    $hasOpenApplication = DocumentCollectionRequest::factory()
        ->create();

    expect($hasClosedApplication->is_void)->toBeTrue();
    expect($hasOpenApplication->is_void)->toBeFalse();
});

it('returns when a document collection request is active', function () {
    $hasClosedApplication = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->settled()->create())
        ->create();

    $hasOpenApplication = DocumentCollectionRequest::factory()
        ->create();

    expect($hasClosedApplication->is_active)->toBeFalse();
    expect($hasOpenApplication->is_active)->toBeTrue();
});

it('can identify if a document collection subject is a business or person', function () {
    $forPerson = DocumentCollectionSubject::factory()
        ->withPerson()
        ->create();

    $forBusiness = DocumentCollectionSubject::factory()
        ->withBusiness()
        ->create();

    expect($forPerson)
        ->person->not->toBeNull()
        ->business->toBeNull()
        ->isForPerson()->toBeTrue()
        ->isForBusiness()->toBeFalse()
        ->isForPerson($forPerson->person)->toBeTrue()
        ->isForPerson(Person::factory()->create())->toBeFalse();

    expect($forBusiness)
        ->business->not->toBeNull()
        ->person->toBeNull()
        ->isForBusiness()->toBeTrue()
        ->isForPerson()->toBeFalse()
        ->isForBusiness($forBusiness->business)->toBeTrue()
        ->isForBusiness(Business::factory()->create())->toBeFalse();
});

it('can identify the type of a document collection document', function () {
    $document1 = DocumentCollectionDocument::factory()
        ->payslip()
        ->create();

    $document2 = DocumentCollectionDocument::factory()
        ->taxReturn()
        ->create();

    $document3 = DocumentCollectionDocument::factory()
        ->customDocument()
        ->create();

    expect($document1)
        ->isType(DocumentType::Payslips)->toBeTrue()
        ->isType(DocumentType::Custom)->toBeFalse();

    expect($document2)
        ->isType(DocumentType::TaxReturn)->toBeTrue()
        ->isType(DocumentType::Payslips)->toBeFalse();

    expect($document3)
        ->isType(DocumentType::Custom)->toBeTrue()
        ->isType(DocumentType::TaxReturn)->toBeFalse();
});

it('can check when a user should be notified of new document uploads', function () {
    $owner = User::factory()->active()->create();

    /** @var \App\Models\Application\DocumentCollectionRequest $request */
    $request1 = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->owned($owner)->create())
        ->withSubject(DocumentCollectionSubject::factory()->withPerson()->withDocument()->create())
        ->create();

    $request2 = DocumentCollectionRequest::factory()
        ->withApplication(Application::factory()->owned($owner)->create())
        ->withSubject(DocumentCollectionSubject::factory()->withPerson()->withDocument()->create())
        ->create();

    Date::setTestNow('2026-01-01 00:00:00');

    expect($request1->shouldNotifyOwnerOfNewUploads())->toBeTrue();
    expect($request2->shouldNotifyOwnerOfNewUploads())->toBeTrue();

    $request1->application->owner->notifyNow(new DocumentsReceived($request1));

    expect($request1->refresh()->shouldNotifyOwnerOfNewUploads())->toBeFalse();
    expect($request2->refresh()->shouldNotifyOwnerOfNewUploads())->toBeTrue();

    Date::setTestNow('2026-01-01 00:30:00');

    expect($request1->refresh()->shouldNotifyOwnerOfNewUploads())->toBeFalse();
    expect($request2->refresh()->shouldNotifyOwnerOfNewUploads())->toBeTrue();

    Date::setTestNow('2026-01-01 10:00:00');

    expect($request1->refresh()->shouldNotifyOwnerOfNewUploads())->toBeTrue();
    expect($request2->refresh()->shouldNotifyOwnerOfNewUploads())->toBeTrue();
});
