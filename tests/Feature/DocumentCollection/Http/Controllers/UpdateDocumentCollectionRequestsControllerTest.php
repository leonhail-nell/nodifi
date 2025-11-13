<?php

declare(strict_types=1);

use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Http\Controllers\UpdateDocumentCollectionRequestsController;
use App\DocumentCollection\Notifications\DocumentRequest;
use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\DocumentCollectionSubject;
use App\Notifications\SmsChannel;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Tests\TenantedTestCase;

use function Pest\Laravel\actingAs;
use function Pest\Laravel\patchJson;

uses(TenantedTestCase::class);

describe(UpdateDocumentCollectionRequestsController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()
            ->owned(User::factory()->create())
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($application->primaryApplicant())
            ->create();

        patchJson(route('api.v2.applications.enablement.document-collection.update', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]))->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('admin'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($application->primaryApplicant())
            ->create();

        patchJson(route('api.v2.applications.enablement.document-collection.update', [
            'application' => $application->guid,
            'documentCollectionRequest' => $documentCollectionRequest->id,
        ]))->assertForbidden();
    });

    it('can update an existing document collection request with different documents', function () {
        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertOk()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->has('viaPhone')
                ->where('link', 'https://nodifi-portal.test/document-collection/'.$documentCollectionRequest->hashed_id)
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', false)
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                    ))
            );
    });

    it('can send mail notifications to a person recipient', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->viaEmail()
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => true,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === ['mail', 'database'] &&
                $notifiable->routeNotificationForMail() === ['johnsmith@emailaddress.com' => 'Jane Smith']
        );
    });

    it('can send sms notifications to a person recipient', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->viaPhone()
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => true,
                'notifyRecipient' => true,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === [SmsChannel::class, 'database'] &&
                $notifiable->routeNotificationForSms() === '0413688492'
        );
    });

    it('can send notifications to a custom email recipient', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withCustomEmailRecipient('some@example.test')
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient = $application->primaryApplicant())
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => true,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === ['mail', 'database'] &&
                $notifiable->routeNotificationForMail() === ['some@example.test']
        );
    });

    it('can send notifications to a custom phone recipient', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withCustomPhoneRecipient('0400000000')
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient = $application->primaryApplicant())
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => true,
                'notifyRecipient' => true,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === [SmsChannel::class, 'database'] &&
                $notifiable->routeNotificationForSms() === '0400000000'
        );
    });

    it('does not send notifications if `notifyRecipient` is not passed', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertNothingSent();
    });

    it('fails to update a document collection request when custom document is missing name and description', function () {
        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                // Missing name and description
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.requestedDocuments.0.name');
    });

    it('fails to update a document collection request when custom document is missing name', function () {
        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                'description' => 'Custom document description',
                                // Missing name
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.requestedDocuments.0.name');
    });

    it('updates a document collection request even if custom document is missing description', function () {
        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->create();

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => false,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                'name' => 'Custom Document Name',
                                // Missing description
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertOk();
    });

    it('updates an existing document collection request sent via email to re-send via phone to the recipient', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create([
                'via_phone' => false,
            ]);

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => true,
                'notifyRecipient' => true,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === [SmsChannel::class, 'database'] &&
                $notifiable->routeNotificationForSms() === '0413688492'
        );
    });

    it('updates an existing document collection request sent via phone to re-send via email to the recipient', function () {
        Notification::fake();

        actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $documentCollectionRequest = DocumentCollectionRequest::factory()
            ->withApplication($application)
            ->withRecipient($recipient = $application->primaryApplicant())
            ->withSubject(DocumentCollectionSubject::factory()
                ->withPerson($recipient)
                ->withDocument(DocumentCollectionDocument::factory()->taxReturn()->create())
                ->create()
            )
            ->create([
                'via_phone' => true,
            ]);

        patchJson(
            uri: route('api.v2.applications.enablement.document-collection.update', [
                'application' => $application->guid,
                'documentCollectionRequest' => $documentCollectionRequest->id,
            ]),
            data: [
                'sendToPhone' => false,
                'notifyRecipient' => true,
                'individuals' => [
                    [
                        'id' => $recipient->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === ['mail', 'database'] &&
                $notifiable->routeNotificationForMail() === ['johnsmith@emailaddress.com' => 'Jane Smith']
        );
    });
});
