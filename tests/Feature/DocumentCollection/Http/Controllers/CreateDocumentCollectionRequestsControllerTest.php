<?php

declare(strict_types=1);

use App\DocumentCollection\Enums\DocumentType;
use App\DocumentCollection\Http\Controllers\CreateDocumentCollectionRequestsController;
use App\DocumentCollection\Notifications\DocumentRequest;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use App\Notifications\SmsChannel;
use App\User;
use Illuminate\Testing\Fluent\AssertableJson;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

use function Pest\Laravel\postJson;

uses(TenantedTestCase::class);

beforeEach(function () {
    Notification::fake();
});

describe(CreateDocumentCollectionRequestsController::class, function () {
    it('authenticates the endpoint', function () {
        $application = Application::factory()
            ->owned(User::factory()->create())
            ->consumerIndividual()
            ->create();

        postJson(route('api.v2.applications.enablement.document-collection.store', [
            'application' => $application->guid,
        ]))->assertUnauthorized();
    });

    it('authorises the endpoint', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('admin'))
            ->consumerIndividual()
            ->create();

        postJson(route('api.v2.applications.enablement.document-collection.store', [
            'application' => $application->guid,
        ]))->assertForbidden();
    });

    it('can create a document collection request with a person on the application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('viaPhone', false)
                ->where('link', fn ($value) => str_contains($value, 'https://nodifi-portal.test/document-collection/'))
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', false)
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                        ->where('files', [])
                    ))
            );
    });

    it('can create a document collection request with a custom email address', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => 'someemail@example.com',
                'isExternal' => true,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('viaPhone', false)
                ->where('link', fn ($value) => str_contains($value, 'https://nodifi-portal.test/document-collection/'))
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', false)
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                        ->where('files', [])
                    ))
            );
    });

    it('can create a document collection request with a custom phone number', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => '0400000000',
                'isExternal' => true,
                'sendToPhone' => true,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('viaPhone', true)
                ->where('link', fn ($value) => str_contains($value, 'https://nodifi-portal.test/document-collection/'))
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', false)
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                        ->where('files', [])
                    ))
            );
    });

    it('can create a document collection request with a business on the application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->commercialEntity()
            ->create();

        $person = $application->directors()->first()->child;
        $business = tap(
            $application->primaryBusiness(),
            fn (Business $business) => $business->update(['business_legal_name' => 'Conn and Sons'])
        );

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'entities' => [
                    [
                        'id' => $business->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('viaPhone', false)
                ->where('link', fn ($value) => str_contains($value, 'https://nodifi-portal.test/document-collection/'))
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', true)
                    ->where('name', 'Conn and Sons')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                        ->where('files', [])
                    ))
            );
    });

    it('can create a document collection request with custom document type', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                'name' => 'Custom Document Name',
                                'description' => 'Custom document description',
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->where('viaPhone', false)
                ->where('link', fn ($value) => str_contains($value, 'https://nodifi-portal.test/document-collection/'))
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', false)
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Custom->value)
                        ->where('name', 'Custom Document Name')
                        ->where('description', 'Custom document description')
                        ->where('files', [])
                    ))
            );
    });

    it('can create a document collection request with both a person and business on the application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->commercialEntity()
            ->create();

        $person = tap(
            $application->directors()->first()->child,
            fn (Person $person) => $person->update(['first_name' => 'Jane', 'middle_name' => null, 'last_name' => 'Smith'])
        );

        $business = tap(
            $application->primaryBusiness(),
            fn (Business $business) => $business->update(['business_legal_name' => 'Tech Solutions Ltd'])
        );

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
                'entities' => [
                    [
                        'id' => $business->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Custom,
                                'name' => 'Certificate of Incorporation',
                                'description' => 'Official company registration document',
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertCreated()
            ->assertJson(fn (AssertableJson $json) => $json
                ->has('id')
                ->has('viaPhone')
                ->where('link', fn ($value) => str_contains($value, 'https://nodifi-portal.test/document-collection/'))
                ->has('subjects.0', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', false)
                    ->where('name', 'Jane Smith')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Passport->value)
                        ->where('name', '')
                        ->where('description', '')
                        ->where('files', [])
                    ))
                ->has('subjects.1', fn (AssertableJson $json) => $json
                    ->has('id')
                    ->where('isForBusiness', true)
                    ->where('name', 'Tech Solutions Ltd')
                    ->has('requestedDocuments.0', fn (AssertableJson $json) => $json
                        ->has('id')
                        ->where('type', DocumentType::Custom->value)
                        ->where('name', 'Certificate of Incorporation')
                        ->where('description', 'Official company registration document')
                        ->where('files', [])
                    ))
            );
    });

    it('can send notifications to a person recipient via email', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        $response = postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        $documentCollectionRequest = DocumentCollectionRequest::find($response->json('id'));

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === ['mail', 'database'] &&
                $notifiable->routeNotificationForMail() === ['johnsmith@emailaddress.com' => 'Jane Smith']
        );
    });

    it('can send notifications to a person recipient via sms', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        $response = postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => true,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        $documentCollectionRequest = DocumentCollectionRequest::find($response->json('id'));

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === [SmsChannel::class, 'database'] &&
                $notifiable->routeNotificationForSms() === '0413688492'
        );
    });

    it('can send notifications to a custom email recipient', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        $response = postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => 'some@example.test',
                'isExternal' => true,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        $documentCollectionRequest = DocumentCollectionRequest::find($response->json('id'));

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === ['mail', 'database'] &&
                $notifiable->routeNotificationForMail() === ['some@example.test']
        );
    });

    it('can send notifications to a custom phone recipient', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        $response = postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => '0400000000',
                'isExternal' => true,
                'sendToPhone' => true,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        );

        $documentCollectionRequest = DocumentCollectionRequest::find($response->json('id'));

        Notification::assertCount(1);
        Notification::assertSentTo(
            $documentCollectionRequest,
            DocumentRequest::class,
            fn (DocumentRequest $notification, array $channels, DocumentCollectionRequest $notifiable) => $notification->via() === [SmsChannel::class, 'database'] &&
                $notifiable->routeNotificationForSms() === '0400000000'
        );
    });

    it('fails to create a document collection request with invalid email address', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => 'some@email',
                'isExternal' => true,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('recipient');
    });

    it('fails to create a document collection request with invalid phone number', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => '8456',
                'isExternal' => true,
                'sendToPhone' => true,
                'individuals' => [
                    [
                        'id' => $person->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('recipient');
    });

    it('fails to create a document collection request with a person that does not exist', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => 'non-existent-person-id',
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.id');
    });

    it('fails to create a document collection request with a person id from a different application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $otherApplication = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();
        $otherPerson = $otherApplication->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $otherPerson->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.id');
    });

    it('fails to create a document collection request with a business id that does not exist', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->commercialEntity()
            ->create();

        $person = $application->directors()->first()->child;

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'entities' => [
                    [
                        'id' => 'non-existent-business-id',
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('entities.0.id');
    });

    it('fails to create a document collection request with a business id from a different application', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->commercialEntity()
            ->create();

        $otherApplication = Application::factory()
            ->owned($this->resolveActor('user'))
            ->commercialEntity()
            ->create();

        $person = $application->directors()->first()->child;
        $otherBusiness = $otherApplication->primaryBusiness();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'entities' => [
                    [
                        'id' => $otherBusiness->id,
                        'requestedDocuments' => [
                            [
                                'type' => DocumentType::Passport,
                            ],
                        ],
                    ],
                ],
            ]
        )
            ->assertUnprocessable()
            ->assertValidationFields('entities.0.id');
    });

    it('fails to create a document collection request when custom document is missing name and description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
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
            ->assertValidationFields('individuals.0.requestedDocuments.0.name', 'individuals.0.requestedDocuments.0.description');
    });

    it('fails to create a document collection request when custom document is missing name', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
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

    it('fails to create a document collection request when custom document is missing description', function () {
        Passport::actingAs($this->resolveActor('user'));

        $application = Application::factory()
            ->owned($this->resolveActor('user'))
            ->consumerIndividual()
            ->create();

        $person = $application->primaryApplicant();

        postJson(
            uri: route('api.v2.applications.enablement.document-collection.store', [
                'application' => $application->guid,
            ]),
            data: [
                'recipient' => $person->id,
                'isExternal' => false,
                'sendToPhone' => false,
                'individuals' => [
                    [
                        'id' => $person->id,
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
            ->assertUnprocessable()
            ->assertValidationFields('individuals.0.requestedDocuments.0.description');
    });
});
