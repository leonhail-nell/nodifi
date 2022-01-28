<?php

namespace Tests\Feature;

use App\Http\Helpers\JsonApi\Resources;
use CloudCreativity\LaravelJsonApi\Testing\MakesJsonApiRequests;
use Tests\Concerns\CreatesGuestTokens;
use Tests\TenantedTestCase;

class GuestTokenAuthenticationTest extends TenantedTestCase
{
    use CreatesGuestTokens;
    use MakesJsonApiRequests;

    /** @test */
    public function it_allows_a_guest_to_create_an_application()
    {
        $client = $this->createClient();

        $this
            ->withResourceType('applications')
            ->doCreate([
                'type' => 'applications',
                'attributes' => (object) [],
                'relationships' => [
                    'group' => [
                        'data' => [
                            'type' => 'groups',
                            'id' => (string) Resources::getModel('groups')->value('id'),
                        ],
                    ],
                ],
            ], [], [
                'Authorization' => "Bearer {$this->guestToken($client)}",
            ])
            ->assertStatusCode(201);
    }

    /** @test */
    public function it_allows_a_guest_to_access_their_guest_application_with_a_guid_key()
    {
        $application = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertOk()
            ->assertFetchedOne($application);
    }

    /** @test */
    public function it_disallows_a_guest_to_access_a_guest_application_with_an_invalid_guid_key()
    {
        $application = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => 'this-guid-is-invalid',
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertStatusCode(403);
    }

    /** @test */
    public function it_disallows_a_guest_to_access_a_guest_application_without_a_guid_key()
    {
        $application = factory(Resources::getClass('applications'))->state('guest')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertStatusCode(400);
    }

    /** @test */
    public function it_disallows_guest_access_to_an_application_that_is_owned_by_a_user()
    {
        /** @var \App\Models\Application\Application $application */
        $application = factory(Resources::getClass('applications'))->state('owned')->create();

        $this
            ->withResourceType('applications')
            ->doRead($application->id, [
                'key' => [
                    'guid' => $application->guid,
                ],
            ], [
                'Authorization' => "Bearer {$this->guestToken()}",
            ])
            ->assertForbidden();
    }

    /** @test */
    public function it_requires_a_guest_token_in_order_to_create_a_guest_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate([])
            ->assertUnauthorized();
    }

    /** @test */
    public function it_requires_a_valid_guest_token_in_order_to_create_a_guest_application()
    {
        $this
            ->withResourceType('applications')
            ->doCreate([], [], [
                'Authorization' => 'Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJSUzI1NiJ9.eyJhdWQiOiIyMzgiLCJqdGkiOiJhMjNiMDIyMTdiNTdjMWI1M2NiYTM5MTAzMGQyMTA3NjU5NmIxNTRmMmQ4YWY3ODJmY2EwYTJhOWE4NGZlNjEyYTkzYmNlYjc4MzcwODQ0ZSIsImlhdCI6MTY0MzM0MzI4NiwibmJmIjoxNjQzMzQzMjg2LCJleHAiOjE2NDM0Mjk2ODQsInN1YiI6IiIsInNjb3BlcyI6W119.aNJeYx_WUaGL5WRpRsQOjbZBN4DfzP7g8R2vWzLyo2y4LBN_6NxHVOWuj-N9gwn384LruuLo5K_hGI1nhdeQtqlysTVqQcADNhBjEE1AbbPHZgDXZxs_2pEdmMwekH4ST7RSgbliaI1D4fURYRGP3fCTj6m5Xc_TOaCDMUQSj_tvgiz-JGWFkF08j5vDhpvI6eh04stzY4Vrq3oGo6V6ajyX1Xr-er4wc000ADeKfiwoiVnMaUZdfVkaomPR7XXcqlyPaXr5IlUjYW4-2mKtyqOUc_UoyYBYIy47jRwyrzOiNsaM3zG2R49blFnpLurqbz3HMrLT_hgDuYQiPMFzlGuDAHuKnSU_crotq0q6qSFwQelLzmXtmvbraXhoSEupSCgYV-TYiHwEOOMGoHZkl2ZFPDbOA6Kmb_uljM8z6y_Y7sRk0MgYaXpbwSn14JlPaDQ3YQicsFR9ZEOahnrtDOlciJEPvJ6b6-AP9WBEQeOfLRlW9tm1sQCvfVF633X2rMx0cceWeLuF4ozmzQYV1shhdg97PldBwnMK3SezplBph43MwocHptymKLG1KWVa4Dz0U5nwB29PUgS-pAAzoZuH1mMxfYjD0zTQzJHpj2LaHWpnFsseJxALbb7FN3lBk9eKwi11Sg4lUIRp_MPqKpE39Bmkh3kY9onmP7NFa-E',
            ])
            ->assertUnauthorized();
    }
}
