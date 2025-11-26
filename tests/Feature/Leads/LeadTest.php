<?php

declare(strict_types=1);

namespace Tests\Feature\Leads;

use App\Enums\YesNo;
use App\Leads\Actions\CreateLead;
use App\Leads\Data\AddressData;
use App\Leads\Data\LeadData;
use App\Leads\Data\PersonData;
use App\Leads\Data\PurchaseData;
use App\Leads\Webhooks\LeadWebhook;
use App\Models\Application\Group;
use App\Models\Application\Lead;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Money\Money;
use App\User;
use Illuminate\Support\Facades\Bus;
use Spatie\WebhookClient\Models\WebhookCall;
use Tests\TenantedTestCase;

use function Pest\Laravel\assertDatabaseHas;
use function Pest\Laravel\postJson;

uses(
    TenantedTestCase::class,
);

it('it processes an unbounce webhook when nested data_json', function () {
    config()->set('webhook-client.configs.2.signing_secret', 'thisisasecret');

    $user = User::factory()->groupAppManager()->active()->withDefaultGroup(['id' => 953510603014479872])->create();

    $fixture = <<<'EOF'
    page_url=http://apply.onlineloans.com.au/manheim-ef/&page_name=OL x Manheim – Equipment Finance Lead (Basic) – Aug 24&page_id=0ff306df-ff4a-4bd2-8d4a-d61a5c075e30&variant=a&data.json={"time_submitted":["04:40 AM UTC"],"page_uuid":["0ff306df-ff4a-4bd2-8d4a-d61a5c075e30"],"group_id":["953510603014479872"],"email":["sam@samgreenwood.me"],"page_name":["OL x Manheim – Equipment Finance Lead (Basic) – Aug 24"],"date_submitted":["2024-09-10"],"last_name":["Greenwood"],"first_name":["Sam"],"amount":["50000"],"phone":["0423350768"],"state":["SA"],"business_purposes":["1"],"ip_address":["138.217.241.242"],"page_url":["http://apply.onlineloans.com.au/manheim-ef/"],"variant":["a"]}&data.xml=<?xml version="1.0" encoding="UTF-8"?><form_data><time_submitted>04:40 AM UTC</time_submitted><page_uuid>0ff306df-ff4a-4bd2-8d4a-d61a5c075e30</page_uuid><group_id>953510603014479872</group_id><email>sam@samgreenwood.me</email><page_name>OL x Manheim – Equipment Finance Lead (Basic) – Aug 24</page_name><date_submitted>2024-09-10</date_submitted><last_name>Greenwood</last_name><first_name>Sam</first_name><amount>50000</amount><phone>0423350768</phone><state>SA</state><business_purposes>1</business_purposes><ip_address>138.217.241.242</ip_address><page_url>http://apply.onlineloans.com.au/manheim-ef/</page_url><variant>a</variant></form_data>`;
    EOF;

    parse_str($fixture, $data);

    postJson(
        uri: route('webhook-client-leads.unbounce'),
        data: $data,
        headers: ['x-api-key' => 'thisisasecret'],
    )
        ->assertSuccessful();

    expect($lead = Lead::first())
        ->not()->toBeNull()
        ->application_id->not()->toBeNull()
        ->person_1_first_name->toBe('Sam')
        ->person_1_last_name->toBe('Greenwood')
        ->person_1_mobile->toBe('0423350768')
        ->person_1_email->toBe('sam@samgreenwood.me')
        ->form->toBe(Form::unbounce())
        ->finance_for_business_purposes->toBe(YesNo::Yes->value);

    expect($lead->application)
        ->owner_user_id->toBe($user->id)
        ->group_id->toBe('953510603014479872');
});

it('processes a gravity form webhoook', function () {
    config()->set('webhook-client.configs.1.signing_secret', 'thisisasecret');

    $user = User::factory()->groupAppManager()->active()->withDefaultGroup(['id' => 12345])->create();

    $data = [
        'first_name' => 'Test',
        'last_name' => 'Test',
        'email' => 'test@test.com',
        'phone' => '0422111333',
        'amount' => '50000',
        'postcode' => '5000',
        'group_id' => '12345',
        'user_id' => (string) $user->id,
        'business_purposes' => null,
        'notes' => 'These are some notes.',
    ];

    $this
        ->post(route('webhook-client-leads.gravity-forms-broker-websites'), $data, ['x-api-key' => 'thisisasecret'])
        ->assertSuccessful();

    assertDatabaseHas('leads', [
        'person_1_first_name' => 'Test',
        'person_1_last_name' => 'Test',
        'person_1_email' => 'test@test.com',
        'person_1_mobile' => '0422111333',
        'purchase_1_purchase_price' => '50000.00',
        'finance_for_business_purposes' => 'No',
        'notes' => 'These are some notes.',
    ]);

    assertDatabaseHas('applications', [
        'owner_user_id' => $user->id,
        'group_id' => '12345',
        'status' => 'Draft',
        'stage' => 'Active',
    ]);
});

it('processes a gravity form webhook without a postcode', function () {
    config()->set('webhook-client.configs.1.signing_secret', 'thisisasecret');

    $user = User::factory()->groupAppManager()->active()->withDefaultGroup(['id' => 12345])->create();

    $data = [
        'first_name' => 'Test',
        'last_name' => 'Test',
        'email' => 'test@test.com',
        'phone' => '0422111333',
        'amount' => '50000',
        'postcode' => null,
        'group_id' => '12345',
        'user_id' => (string) $user->id,
        'business_purposes' => true,
        'notes' => 'These are some notes.',
    ];

    $this
        ->post(route('webhook-client-leads.gravity-forms-broker-websites'), $data, ['x-api-key' => 'thisisasecret'])
        ->assertSuccessful();

    assertDatabaseHas('leads', [
        'person_1_first_name' => 'Test',
        'person_1_last_name' => 'Test',
        'person_1_email' => 'test@test.com',
        'person_1_mobile' => '0422111333',
        'purchase_1_purchase_price' => '50000.00',
        'finance_for_business_purposes' => 'Yes',
        'notes' => 'These are some notes.',
    ]);

    assertDatabaseHas('applications', [
        'owner_user_id' => $user->id,
        'group_id' => '12345',
        'status' => 'Draft',
        'stage' => 'Active',
    ]);
});

it('handles request without data_json key', function () {
    config()->set('webhook-client.configs.2.signing_secret', 'thisisasecret');

    $user = User::factory()->groupAppManager()->active()->withDefaultGroup(['id' => 953510603014479872])->create();

    $fixture = <<<'EOF'
    page_url=http://apply.onlineloans.com.au/manheim-ef/&page_name=OL x Manheim – Equipment Finance Lead (Basic) – Aug 24&page_id=0ff306df-ff4a-4bd2-8d4a-d61a5c075e30&variant=a
    &amount=35000&business_purposes=1&email=timothy.moncur%40test.com&first_name=Timothy&group_id=953510603014479872&last_name=Moncur&phone=0422111333&state=QLD
    &data.xml=<?xml version="1.0" encoding="UTF-8"?><form_data><time_submitted>04:40 AM UTC</time_submitted><page_uuid>0ff306df-ff4a-4bd2-8d4a-d61a5c075e30</page_uuid><group_id>953510603014479872</group_id><email>sam@samgreenwood.me</email><page_name>OL x Manheim – Equipment Finance Lead (Basic) – Aug 24</page_name><date_submitted>2024-09-10</date_submitted><last_name>Greenwood</last_name><first_name>Sam</first_name><amount>50000</amount><phone>0423350768</phone><state>SA</state><business_purposes>1</business_purposes><ip_address>138.217.241.242</ip_address><page_url>http://apply.onlineloans.com.au/manheim-ef/</page_url><variant>a</variant></form_data>`;
    EOF;

    parse_str($fixture, $data);

    postJson(
        uri: route('webhook-client-leads.unbounce'),
        data: $data,
        headers: ['x-api-key' => 'thisisasecret'],
    )
        ->assertSuccessful();

    expect($lead = Lead::first())
        ->not()->toBeNull()
        ->application_id->not()->toBeNull()
        ->person_1_first_name->toBe('Timothy')
        ->person_1_last_name->toBe('Moncur')
        ->person_1_mobile->toBe('0422111333')
        ->person_1_email->toBe('timothy.moncur@test.com')
        ->form->toBe(Form::unbounce())
        ->finance_for_business_purposes->toBe(YesNo::Yes->value);

    expect($lead->application)
        ->owner_user_id->toBe($user->id)
        ->group_id->toBe('953510603014479872');
});

it('will not queue the webhook job if request is invalid', function () {
    Bus::fake();

    config()->set('webhook-client.configs.2.signing_secret', 'thisisasecret');

    User::factory()->groupAppManager()->active()->withDefaultGroup(['id' => 953510603014479872])->create();

    $fixture = <<<'EOF'
    page_url=http://apply.onlineloans.com.au/manheim-ef/&page_name=OL x Manheim – Equipment Finance Lead (Basic) – Aug 24&page_id=0ff306df-ff4a-4bd2-8d4a-d61a5c075e30&variant=a
    &amount=35000&business_purposes=1&email=timothy.moncur%40test.com&group_id=953510603014479872&last_name=Moncur&phone=0422111333&state=QLD
    &data.xml=<?xml version="1.0" encoding="UTF-8"?><form_data><time_submitted>04:40 AM UTC</time_submitted><page_uuid>0ff306df-ff4a-4bd2-8d4a-d61a5c075e30</page_uuid><group_id>953510603014479872</group_id><email>sam@samgreenwood.me</email><page_name>OL x Manheim – Equipment Finance Lead (Basic) – Aug 24</page_name><date_submitted>2024-09-10</date_submitted><last_name>Greenwood</last_name><first_name>Sam</first_name><amount>50000</amount><phone>0423350768</phone><state>SA</state><business_purposes>1</business_purposes><ip_address>138.217.241.242</ip_address><page_url>http://apply.onlineloans.com.au/manheim-ef/</page_url><variant>a</variant></form_data>`;
    EOF;

    parse_str($fixture, $data);

    postJson(
        uri: route('webhook-client-leads.unbounce'),
        data: $data,
        headers: ['x-api-key' => 'thisisasecret'],
    )
        ->assertUnprocessable()
        ->assertValidationFields('first_name');

    Bus::assertNotDispatched(LeadWebhook::class);
    expect(WebhookCall::count())->toEqual(0);
});

it('will automatically expand a lead for a group that is using the direct orignation platform', function () {
    $group = Group::factory()->directOrigination()->withGroupAppManager()->create();

    $lead = app(CreateLead::class)->__invoke(
        new LeadData(
            person: new PersonData(
                firstName: 'Sam',
                lastName: 'Greenwood',
                mobile: '0423456789',
                email: 'sam.greenwood@lmg.broker'
            ),
            purchase: new PurchaseData(
                amount: Money::make(10_000),
            ),
            address: new AddressData(
                postcode: '5000'
            ),
            form: Form::lead(),
            groupId: (int) $group->id,
            notes: 'This is a test of the computers navigational systems'
        ));

    expect($lead)->expanded->toBe(1);
});
