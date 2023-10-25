<?php

namespace Tests\Feature\Api\Contracts;

use App\Models\Application\Address;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Laravel\Passport\Passport;
use Tests\TenantedTestCase;

class AddressTest extends TenantedTestCase
{
    use MakesJsonApiRequests;

    protected function setUp(): void
    {
        parent::setUp();

        Passport::actingAs($this->resolveActor('admin'));

        // Remove addresses created by initial seeder.
        Address::query()->delete();
    }

    /** @test */
    public function it_returns_the_paginated_list_of_addresses(): void
    {
        /** @var \App\Models\Application\Address $address */
        $address = Address::factory()->times(2)->create();

        $this
            ->withResourceType('addresses')
            ->doSearch()
            ->assertOk()
            ->assertFetchedMany($address)
            ->assertJsonSchema('schemas/address.index.json');
    }

    /**
     * @test
     *
     * @dataProvider stateProvider
     */
    public function it_sets_valid_state_enum_values(?string $state): void
    {
        /** @var \App\Models\Application\Address $address */
        $address = Address::factory()->create([
            'state' => $state,
        ]);

        $this
            ->withResourceType('addresses')
            ->doRead($address->getKey())
            ->assertOk()
            ->assertFetchedOne($address)
            ->assertJsonSchema('schemas/address.show.json');
    }

    /**
     * @test
     *
     * @dataProvider validCountriesDataProvider
     */
    public function it_sets_valid_country_enum_values(?string $country): void
    {
        /** @var \App\Models\Application\Address $address */
        $address = Address::factory()->create([
            'country' => $country,
        ]);

        $this
            ->withResourceType('addresses')
            ->doRead($address->getKey())
            ->assertOk()
            ->assertFetchedOne($address)
            ->assertJsonSchema('schemas/address.show.json');
    }

    /** @test */
    public function it_returns_complete_address_details_for_address_line_1(): void
    {
        /** @var \App\Models\Application\Address $address */
        $address = Address::factory()->create([
            'street_number' => '9/586',
            'street_name' => 'Sherwood',
            'street_type' => 'Road',
        ]);

        $this
            ->withResourceType('addresses')
            ->doRead($address->getKey())
            ->assertOk()
            ->assertFetchedOne($address)
            ->assertJsonSchema('schemas/address.show.json');
    }

    public function stateProvider(): iterable
    {
        yield 'Australian Capital Territory' => ['Australian Capital Territory'];
        yield 'New South Wales' => ['New South Wales'];
        yield 'Northern Territory' => ['Northern Territory'];
        yield 'Queensland' => ['Queensland'];
        yield 'South Australia' => ['South Australia'];
        yield 'Tasmania' => ['Tasmania'];
        yield 'Victoria' => ['Victoria'];
        yield 'Western Australia' => ['Western Australia'];
        yield 'Outside Australia' => ['Outside Australia'];
        yield 'Null' => [null];
    }

    public function validCountriesDataProvider(): iterable
    {
        yield 'Australia' => ['Australia'];
        yield 'New Zealand' => ['New Zealand'];
        yield 'Afghanistan' => ['Afghanistan'];
        yield 'Åland Islands' => ['Åland Islands'];
        yield 'Albania' => ['Albania'];
        yield 'Algeria' => ['Algeria'];
        yield 'American Samoa' => ['American Samoa'];
        yield 'Andorra' => ['Andorra'];
        yield 'Angola' => ['Angola'];
        yield 'Anguilla' => ['Anguilla'];
        yield 'Antarctica' => ['Antarctica'];
        yield 'Antigua and Barbuda' => ['Antigua and Barbuda'];
        yield 'Argentina' => ['Argentina'];
        yield 'Armenia' => ['Armenia'];
        yield 'Aruba' => ['Aruba'];
        yield 'Austria' => ['Austria'];
        yield 'Azerbaijan' => ['Azerbaijan'];
        yield 'Bahamas' => ['Bahamas'];
        yield 'Bahrain' => ['Bahrain'];
        yield 'Bangladesh' => ['Bangladesh'];
        yield 'Barbados' => ['Barbados'];
        yield 'Belarus' => ['Belarus'];
        yield 'Belgium' => ['Belgium'];
        yield 'Belize' => ['Belize'];
        yield 'Benin' => ['Benin'];
        yield 'Bermuda' => ['Bermuda'];
        yield 'Bhutan' => ['Bhutan'];
        yield 'Bolivia' => ['Bolivia'];
        yield 'Bosnia and Herzegovina' => ['Bosnia and Herzegovina'];
        yield 'Botswana' => ['Botswana'];
        yield 'Bouvet Island' => ['Bouvet Island'];
        yield 'Brazil' => ['Brazil'];
        yield 'British Antarctic Territory' => ['British Antarctic Territory'];
        yield 'British Indian Ocean Territory' => ['British Indian Ocean Territory'];
        yield 'British Virgin Islands' => ['British Virgin Islands'];
        yield 'Brunei' => ['Brunei'];
        yield 'Brunei Darussalam' => ['Brunei Darussalam'];
        yield 'Bulgaria' => ['Bulgaria'];
        yield 'Burkina Faso' => ['Burkina Faso'];
        yield 'Burma' => ['Burma'];
        yield 'Burundi' => ['Burundi'];
        yield 'Cambodia' => ['Cambodia'];
        yield 'Cameroon' => ['Cameroon'];
        yield 'Canada' => ['Canada'];
        yield 'Canton and Enderbury Islands' => ['Canton and Enderbury Islands'];
        yield 'Cape Verde' => ['Cape Verde'];
        yield 'Cayman Islands' => ['Cayman Islands'];
        yield 'Central African Republic' => ['Central African Republic'];
        yield 'Chad' => ['Chad'];
        yield 'Chile' => ['Chile'];
        yield 'China' => ['China'];
        yield 'Christmas Island' => ['Christmas Island'];
        yield 'Cocos [Keeling] Islands' => ['Cocos [Keeling] Islands'];
        yield 'Colombia' => ['Colombia'];
        yield 'Comoros' => ['Comoros'];
        yield 'Congo (Brazzaville)' => ['Congo (Brazzaville)'];
        yield 'Congo (Kinshasa)' => ['Congo (Kinshasa)'];
        yield 'Congo - Brazzaville' => ['Congo - Brazzaville'];
        yield 'Congo - Kinshasa' => ['Congo - Kinshasa'];
        yield 'Cook Islands' => ['Cook Islands'];
        yield 'Costa Rica' => ['Costa Rica'];
        yield '"Cote dIvoire"' => ['"Cote dIvoire"'];
        yield 'Croatia' => ['Croatia'];
        yield 'Cuba' => ['Cuba'];
        yield 'Cyprus' => ['Cyprus'];
        yield 'Czech Republic' => ['Czech Republic'];
        yield 'Denmark' => ['Denmark'];
        yield 'Djibouti' => ['Djibouti'];
        yield 'Dominica' => ['Dominica'];
        yield 'Dominican Republic' => ['Dominican Republic'];
        yield 'Dronning Maud Land' => ['Dronning Maud Land'];
        yield 'East Germany' => ['East Germany'];
        yield 'East Timor (see Timor-Leste)' => ['East Timor (see Timor-Leste)'];
        yield 'Ecuador' => ['Ecuador'];
        yield 'Egypt' => ['Egypt'];
        yield 'El Salvador' => ['El Salvador'];
        yield 'Equatorial Guinea' => ['Equatorial Guinea'];
        yield 'Eritrea' => ['Eritrea'];
        yield 'Estonia' => ['Estonia'];
        yield 'Ethiopia' => ['Ethiopia'];
        yield 'Falkland Islands' => ['Falkland Islands'];
        yield 'Faroe Islands' => ['Faroe Islands'];
        yield 'Fiji' => ['Fiji'];
        yield 'Finland' => ['Finland'];
        yield 'France' => ['France'];
        yield 'Gabon' => ['Gabon'];
        yield 'Gambia' => ['Gambia'];
        yield 'Gambia The' => ['Gambia The'];
        yield 'Georgia' => ['Georgia'];
        yield 'Germany' => ['Germany'];
        yield 'Ghana' => ['Ghana'];
        yield 'Gibraltar' => ['Gibraltar'];
        yield 'Greece' => ['Greece'];
        yield 'Greenland' => ['Greenland'];
        yield 'Grenada' => ['Grenada'];
        yield 'Guadeloupe' => ['Guadeloupe'];
        yield 'Guam' => ['Guam'];
        yield 'Guatemala' => ['Guatemala'];
        yield 'Guernsey' => ['Guernsey'];
        yield 'Guinea' => ['Guinea'];
        yield 'Guinea-Bissau' => ['Guinea-Bissau'];
        yield 'Guyana' => ['Guyana'];
        yield 'Haiti' => ['Haiti'];
        yield 'Heard Island and McDonald Islands' => ['Heard Island and McDonald Islands'];
        yield 'Holy See' => ['Holy See'];
        yield 'Honduras' => ['Honduras'];
        yield 'Hong Kong' => ['Hong Kong'];
        yield 'Hong Kong SAR China' => ['Hong Kong SAR China'];
        yield 'Hungary' => ['Hungary'];
        yield 'Iceland' => ['Iceland'];
        yield 'India' => ['India'];
        yield 'Indonesia' => ['Indonesia'];
        yield 'Iran' => ['Iran'];
        yield 'Iraq' => ['Iraq'];
        yield 'Ireland' => ['Ireland'];
        yield 'Isle of Man' => ['Isle of Man'];
        yield 'Israel' => ['Israel'];
        yield 'Italy' => ['Italy'];
        yield 'Jamaica' => ['Jamaica'];
        yield 'Japan' => ['Japan'];
        yield 'Jersey' => ['Jersey'];
        yield 'Johnston Island' => ['Johnston Island'];
        yield 'Jordan' => ['Jordan'];
        yield 'Kazakhstan' => ['Kazakhstan'];
        yield 'Kenya' => ['Kenya'];
        yield 'Kiribati' => ['Kiribati'];
        yield 'Korea North' => ['Korea North'];
        yield 'Korea South' => ['Korea South'];
        yield 'Kosovo' => ['Kosovo'];
        yield 'Kuwait' => ['Kuwait'];
        yield 'Kyrgyzstan' => ['Kyrgyzstan'];
        yield 'Laos' => ['Laos'];
        yield 'Latvia' => ['Latvia'];
        yield 'Lebanon' => ['Lebanon'];
        yield 'Lesotho' => ['Lesotho'];
        yield 'Liberia' => ['Liberia'];
        yield 'Libya' => ['Libya'];
        yield 'Liechtenstein' => ['Liechtenstein'];
        yield 'Lithuania' => ['Lithuania'];
        yield 'Luxembourg' => ['Luxembourg'];
        yield 'Macau' => ['Macau'];
        yield 'Macedonia' => ['Macedonia'];
        yield 'Madagascar' => ['Madagascar'];
        yield 'Malawi' => ['Malawi'];
        yield 'Malaysia' => ['Malaysia'];
        yield 'Maldives' => ['Maldives'];
        yield 'Mali' => ['Mali'];
        yield 'Malta' => ['Malta'];
        yield 'Marshall Islands' => ['Marshall Islands'];
        yield 'Martinique' => ['Martinique'];
        yield 'Mauritania' => ['Mauritania'];
        yield 'Mauritius' => ['Mauritius'];
        yield 'Mayotte' => ['Mayotte'];
        yield 'Metropolitan France' => ['Metropolitan France'];
        yield 'Mexico' => ['Mexico'];
        yield 'Micronesia' => ['Micronesia'];
        yield 'Midway Islands' => ['Midway Islands'];
        yield 'Moldova' => ['Moldova'];
        yield 'Monaco' => ['Monaco'];
        yield 'Mongolia' => ['Mongolia'];
        yield 'Montenegro' => ['Montenegro'];
        yield 'Montserrat' => ['Montserrat'];
        yield 'Morocco' => ['Morocco'];
        yield 'Mozambique' => ['Mozambique'];
        yield 'Myanmar [Burma]' => ['Myanmar [Burma]'];
        yield 'Namibia' => ['Namibia'];
        yield 'Nauru' => ['Nauru'];
        yield 'Nepal' => ['Nepal'];
        yield 'Netherlands' => ['Netherlands'];
        yield 'Netherlands Antilles' => ['Netherlands Antilles'];
        yield 'Neutral Zone' => ['Neutral Zone'];
        yield 'New Caledonia' => ['New Caledonia'];
        yield 'Nicaragua' => ['Nicaragua'];
        yield 'Niger' => ['Niger'];
        yield 'Nigeria' => ['Nigeria'];
        yield 'Niue' => ['Niue'];
        yield 'Norfolk Island' => ['Norfolk Island'];
        yield 'Northern Mariana Islands' => ['Northern Mariana Islands'];
        yield 'North Korea' => ['North Korea'];
        yield 'North Vietnam' => ['North Vietnam'];
        yield 'Norway' => ['Norway'];
        yield 'Oman' => ['Oman'];
        yield 'Pakistan' => ['Pakistan'];
        yield 'Palau' => ['Palau'];
        yield 'Palestinian Territories' => ['Palestinian Territories'];
        yield 'Panama' => ['Panama'];
        yield 'Papua New Guinea' => ['Papua New Guinea'];
        yield 'Paraguay' => ['Paraguay'];
        yield '"Peoples Democratic Republic of Yemen"' => ['"Peoples Democratic Republic of Yemen"'];
        yield 'Peru' => ['Peru'];
        yield 'Philippines' => ['Philippines'];
        yield 'Pitcairn Islands' => ['Pitcairn Islands'];
        yield 'Poland' => ['Poland'];
        yield 'Portugal' => ['Portugal'];
        yield 'Puerto Rico' => ['Puerto Rico'];
        yield 'Qatar' => ['Qatar'];
        yield 'Réunion' => ['Réunion'];
        yield 'Romania' => ['Romania'];
        yield 'Russia' => ['Russia'];
        yield 'Rwanda' => ['Rwanda'];
        yield 'Saint Barthélemy' => ['Saint Barthélemy'];
        yield 'Saint Helena' => ['Saint Helena'];
        yield 'Saint Kitts and Nevis' => ['Saint Kitts and Nevis'];
        yield 'Saint Lucia' => ['Saint Lucia'];
        yield 'Saint Martin' => ['Saint Martin'];
        yield 'Saint Pierre and Miquelon' => ['Saint Pierre and Miquelon'];
        yield 'Saint Vincent and the Grenadines' => ['Saint Vincent and the Grenadines'];
        yield 'Samoa' => ['Samoa'];
        yield 'San Marino' => ['San Marino'];
        yield 'São Tomé and Príncipe' => ['São Tomé and Príncipe'];
        yield 'Saudi Arabia' => ['Saudi Arabia'];
        yield 'Senegal' => ['Senegal'];
        yield 'Serbia' => ['Serbia'];
        yield 'Serbia and Montenegro' => ['Serbia and Montenegro'];
        yield 'Seychelles' => ['Seychelles'];
        yield 'Sierra Leone' => ['Sierra Leone'];
        yield 'Singapore' => ['Singapore'];
        yield 'Slovakia' => ['Slovakia'];
        yield 'Slovenia' => ['Slovenia'];
        yield 'Solomon Islands' => ['Solomon Islands'];
        yield 'Somalia' => ['Somalia'];
        yield 'South Africa' => ['South Africa'];
        yield 'South Georgia and the South Sandwich Islands' => ['South Georgia and the South Sandwich Islands'];
        yield 'South Korea' => ['South Korea'];
        yield 'Spain' => ['Spain'];
        yield 'Sri Lanka' => ['Sri Lanka'];
        yield 'Sudan' => ['Sudan'];
        yield 'Suriname' => ['Suriname'];
        yield 'Svalbard and Jan Mayen' => ['Svalbard and Jan Mayen'];
        yield 'Swaziland' => ['Swaziland'];
        yield 'Sweden' => ['Sweden'];
        yield 'Switzerland' => ['Switzerland'];
        yield 'Syria' => ['Syria'];
        yield 'Taiwan' => ['Taiwan'];
        yield 'Tajikistan' => ['Tajikistan'];
        yield 'Tanzania' => ['Tanzania'];
        yield 'Thailand' => ['Thailand'];
        yield 'Timor-Leste' => ['Timor-Leste'];
        yield 'Togo' => ['Togo'];
        yield 'Tokelau' => ['Tokelau'];
        yield 'Tonga' => ['Tonga'];
        yield 'Trinidad and Tobago' => ['Trinidad and Tobago'];
        yield 'Tunisia' => ['Tunisia'];
        yield 'Turkey' => ['Turkey'];
        yield 'Turkmenistan' => ['Turkmenistan'];
        yield 'Turks and Caicos Islands' => ['Turks and Caicos Islands'];
        yield 'Tuvalu' => ['Tuvalu'];
        yield 'U.S. Minor Outlying Islands' => ['U.S. Minor Outlying Islands'];
        yield 'U.S. Miscellaneous Pacific Islands' => ['U.S. Miscellaneous Pacific Islands'];
        yield 'U.S. Virgin Islands' => ['U.S. Virgin Islands'];
        yield 'Uganda' => ['Uganda'];
        yield 'Ukraine' => ['Ukraine'];
        yield 'Union of Soviet Socialist Republics' => ['Union of Soviet Socialist Republics'];
        yield 'United Arab Emirates' => ['United Arab Emirates'];
        yield 'United Kingdom' => ['United Kingdom'];
        yield 'United States of America' => ['United States of America'];
        yield 'Uruguay' => ['Uruguay'];
        yield 'Uzbekistan' => ['Uzbekistan'];
        yield 'Vanuatu' => ['Vanuatu'];
        yield 'Vatican City' => ['Vatican City'];
        yield 'Venezuela' => ['Venezuela'];
        yield 'Vietnam' => ['Vietnam'];
        yield 'Wake Island' => ['Wake Island'];
        yield 'Wallis and Futuna' => ['Wallis and Futuna'];
        yield 'Western Sahara' => ['Western Sahara'];
        yield 'Yemen' => ['Yemen'];
        yield 'Zambia' => ['Zambia'];
        yield 'Zimbabwe' => ['Zimbabwe'];
        yield 'Unknown or Invalid Region' => ['Unknown or Invalid Region'];
        yield 'Unlisted Country' => ['Unlisted Country'];
        yield 'Null' => [null];
    }
}
