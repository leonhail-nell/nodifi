<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Encryption\Encrypter;
use App\Nodifi\Initialisers\ConsumerIndividual;
use App\User;
use CloudCreativity\LaravelJsonApi\Auth\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthoriseSalesForceCanvas extends Controller
{
    use AuthorizesRequests;

    protected Application $application;

    protected string $signingSecret;

    protected Request $request;

    protected User $user;

    public function __invoke(Request $request)
    {
        $this->request = $request;

        $this->ensureSecretConfigured();
        $this->ensureContextPresent();
        $this->ensureSignatureValid();
        $this->ensureValidContext();
        $this->ensureUserExists();
        $this->ensureApplicationExists();
        $this->ensureUserCanAccessApplication();

        $this->updateApplication();

        return Redirect::away(
            getNodifiCloudUrl().'/login/salesforce/redirect?'.http_build_query(array_filter([
                'access_token' => $this->fetchPersonalAccessToken(),
                'guid' => $this->application->guid,
                'group' => data_get($this->application->group, 'slug'),
            ]))
        );
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSecretConfigured(): void
    {
        abort_unless(
            $secret = data_get(tenant()->data, 'salesforce.canvas.secret'),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            sprintf('Integration not configured for tenant `%s`.', tenant()->name)
        );

        $this->signingSecret = App::make(Encrypter::class)->decrypt($secret);
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureContextPresent(): void
    {
        abort_unless(
            $this->request->filled('signed_request'),
            Response::HTTP_UNAUTHORIZED,
            'Invalid request.'
        );

        abort_unless(
            Str::contains($this->request->input('signed_request'), '.'),
            Response::HTTP_BAD_REQUEST,
            'Invalid request.'
        );
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSignatureValid(): void
    {
        [$signature, $context] = explode('.', $this->request->input('signed_request'));

        $calculated = base64_encode(hash_hmac('sha256', $context, $this->signingSecret, true));

        abort_unless(hash_equals($calculated, $signature), Response::HTTP_UNAUTHORIZED);

        $this->request->merge(
            Arr::get(json_decode(base64_decode($context), true), 'context.environment.parameters') ?: []
        );
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidContext(): void
    {
        $this->request->validate([
            'nodifiUserData' => [
                'required',
            ],
            'nodifiUserData.nodifiUsername' => [
                'required',
                Rule::exists(User::class, 'username')->where('active', 1),
            ],
            'nodifiUserData.active' => [
                'required',
                'boolean',
                'accepted',
            ],
            'opportunityData.Nodifi_Application_GUID__c' => [
                'required',
                'uuid',
            ],
        ]);
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureUserExists(): void
    {
        // Log in the request user, such that they are attached as the application owner
        Auth::login(
            $this->user = Resources::getModel('users')::with('groups')
                 ->firstWhere('username', $this->request->input('nodifiUserData.nodifiUsername'))
        );
    }

    private function ensureApplicationExists(): void
    {
        $guid = $this->request->input('opportunityData.Nodifi_Application_GUID__c');

        if (! $application = Resources::getModel('applications')::firstWhere('guid', $guid)) {
            $application = Resources::getModel('applications')->create([
                'guid' => $guid,
            ]);

            ConsumerIndividual::make($application)
                ->withGroup($this->user->groups->first->canOwnApps())
                ->withLoan([
                    'loan_type' => 'Asset Finance',
                ])
                ->withAssisterSub([
                    'active' => 1,
                    'external_data' => [
                        'sf-opportunity' => $this->request->input('opportunityData.Id'),
                    ],
                ])
                ->withApplicant([
                    'first_name' => $this->request->input('opportunityData.Primary_Applicant__r.FirstName'),
                    'last_name' => $this->request->input('opportunityData.Primary_Applicant__r.LastName'),
                    'mobile_phone' => $this->request->input('opportunityData.Primary_Applicant__r.MobilePhone'),
                    'email' => $this->request->input('opportunityData.Primary_Applicant__r.Email'),
                ])
                ->withCurrentOccupancy([
                    'street_name' => $this->request->input('opportunityData.Primary_Applicant__r.MailingStreet'),
                    'suburb' => $this->request->input('opportunityData.Primary_Applicant__r.MailingCity'),
                    'state' => $this->request->input('opportunityData.Primary_Applicant__r.MailingState'),
                    'postcode' => $this->request->input('opportunityData.Primary_Applicant__r.MailingPostalCode'),
                    'country' => $this->request->input('opportunityData.Primary_Applicant__r.MailingCountry'),
                ])
                ->handle();
        }

        $this->application = $application;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureUserCanAccessApplication(): void
    {
        abort_unless($this->application->accessible('update', $this->user), Response::HTTP_FORBIDDEN);
    }

    private function fetchPersonalAccessToken(): string
    {
        return $this->user->createToken('SalesForce Canvas')->accessToken;
    }

    private function updateApplication(): void
    {
        $this->application->assisterSubmissions()->active()->whereNull('external_data->sf-opportunity')->update([
            'external_data' => [
                'sf-opportunity' => $this->request->input('opportunityData.Id'),
            ],
        ]);
    }
}
