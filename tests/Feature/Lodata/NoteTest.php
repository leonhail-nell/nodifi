<?php

declare(strict_types=1);

namespace Tests\Feature\Lodata;

use App\Models\Application\Application;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;

uses(TenantedTestCase::class);

it('can create a note', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'noteable_id' => $application->id,
        'noteable_type' => 'applications',
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
    ]);
});

it('can create a note with super cool emojis', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => '😊 😀 OData 😁 is 😅 cool! 😊 But 😜 not 😟 really 😡',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'noteable_id' => $application->id,
        'noteable_type' => 'applications',
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => '  OData  is  cool!  But  not  really ',
    ]);
});

it('can will handle subject set in lodata too', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
        'subject' => 'This is a test subject',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'noteable_id' => $application->id,
        'noteable_type' => 'applications',
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => 'OData is cool!',
        'subject' => 'This is a test subject',
    ]);
});

it('will handles different content structures', function (string $content, string $expected) {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => $content,
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'noteable_id' => $application->id,
        'noteable_type' => 'applications',
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'content' => $expected,
        'subject' => null,
    ]);
})->with([
    'Email Structure' => [
        'content' => "---------- Forwarded message ---------\nFrom: Test Finance \nDate: Mon, Apr 14, 2025 at 11:10 AM\nSubject: Test Finance: Application Update 1253357 [Applicant]\nTo: recipient@email.com\n\nHi [Recipient],\n\nThe application, with reference number 1253357, has been updated to Contract signed.\n\n\n\nPlease log into your application portal, click on the application number, tick the box to confirm settlement documents are uploaded, then select submit for settlement.\n\nhttps://testfinance.example.com/session/new\n\nTest Finance\n\n\n\nKind Regards,\n\n[Sender]\nAsset Finance Support Team\n1300 000 000\ntest.broker\nLevel 5/--- Test Street, Test City, TS 0000\nLet's connect\n\nThe information contained in this email communication is strictly confidential and may be subject to professional privilege. If you have received this email by mistake you must inform us immediately by return email, delete the email and destroy any hard copy. You must not disclose or use any of the information contained in this email in any way. Thank-you\n",
        'expected' => "---------- Forwarded message ---------\nFrom: Test Finance \nDate: Mon, Apr 14, 2025 at 11:10 AM\nSubject: Test Finance: Application Update 1253357 [Applicant]\nTo: recipient@email.com\n\nHi [Recipient],\n\nThe application, with reference number 1253357, has been updated to Contract signed.\n\n\n\nPlease log into your application portal, click on the application number, tick the box to confirm settlement documents are uploaded, then select submit for settlement.\n\nhttps://testfinance.example.com/session/new\n\nTest Finance\n\n\n\nKind Regards,\n\n[Sender]\nAsset Finance Support Team\n1300 000 000\ntest.broker\nLevel 5/--- Test Street, Test City, TS 0000\nLet's connect\n\nThe information contained in this email communication is strictly confidential and may be subject to professional privilege. If you have received this email by mistake you must inform us immediately by return email, delete the email and destroy any hard copy. You must not disclose or use any of the information contained in this email in any way. Thank-you",
    ],
    'Html Example' => [
        'content' => "<b>Outbound  - MS - Cool Computer Unit (High: $1)</b>QuoteRequestID: FAKE-123<br>Platform: MedicalSearch<br>Product: Computer Unit<br>Buyer requested via this page: <br>-<br>Bucket: -<br>Est. Price (high): $1.00<br>Est. Price (low): $1.00<br>Est. Price (average): -<br>Buyer Quantity Needed: 1<br>Buyer Needs it in: As soon as possible<br>Buyer Company: My Company<br>Buyer name: Joe Blogs<br>Buyer Delivery Location: SA,5000<br>Buyer email: fake@email.com<br>Buyer phone: 0411 111 111<br>Buyer message to supplier: The coolest please<br>#Suppliers request sent to: -<br>Suppliers request sent to: -<br>#Suppliers Accepted Lead (opened buyer's request): -<br>#Suppliers Quoted through platform: -<br>Quotes buyer received (Prices): -<br>#Quotes the Buyer has Selected through platform: -<br>GQ Form - Yes Please Include: No",
        'expected' => "Outbound  - MS - Cool Computer Unit (High: $1)QuoteRequestID: FAKE-123\nPlatform: MedicalSearch\nProduct: Computer Unit\nBuyer requested via this page: \n-\nBucket: -\nEst. Price (high): $1.00\nEst. Price (low): $1.00\nEst. Price (average): -\nBuyer Quantity Needed: 1\nBuyer Needs it in: As soon as possible\nBuyer Company: My Company\nBuyer name: Joe Blogs\nBuyer Delivery Location: SA,5000\nBuyer email: fake@email.com\nBuyer phone: 0411 111 111\nBuyer message to supplier: The coolest please\n#Suppliers request sent to: -\nSuppliers request sent to: -\n#Suppliers Accepted Lead (opened buyer's request): -\n#Suppliers Quoted through platform: -\nQuotes buyer received (Prices): -\n#Quotes the Buyer has Selected through platform: -\nGQ Form - Yes Please Include: No",
    ],
    'Another Html Example' => [
        'content' => "<strong>Deal Accepted / Dealer information attached</strong><br><br><strong>Dealer Name:</strong> Test Person<br><strong>Email:</strong> test@person.com<br><strong>Company Name:</strong>Test Company<br><strong>Phone:</strong> 0411111111<br><strong>Deal Status:</strong> <span style='color:green; font-weight:bold;'>Won</span>",
        'expected' => "Deal Accepted / Dealer information attached\n\nDealer Name: Test Person\nEmail: test@person.com\nCompany Name:Test Company\nPhone: 0411111111\nDeal Status: Won",
    ],
    'Emojis Included' => [
        'content' => '😊 😀 OData 😁 is 😅 cool! 😊 But 😜 not 😟 really 😡',
        'expected' => '  OData  is  cool!  But  not  really ',
    ],
]);

it('can create a note with super cool emojis in the subject', function () {
    $this->actingAs($this->resolveActor('admin'));

    $application = Application::factory()->owned()->create();

    $this->postJson('/odata/Notes', [
        'application_id' => $application->id,
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'subject' => '😊 😀 OData 😁 is 😅 cool! 😊 But 😜 not 😟 really 😡',
    ])->assertCreated();

    assertDatabaseHas('notes', [
        'noteable_id' => $application->id,
        'noteable_type' => 'applications',
        'public' => true,
        'created_by_id' => $application->owner_user_id,
        'subject' => '😊 😀 OData 😁 is 😅 cool! 😊 But 😜 not 😟 really 😡',
    ]);
});
