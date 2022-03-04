<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Initialisers\ConsumerIndividual;
use App\User;
use CloudCreativity\LaravelJsonApi\Auth\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthoriseSalesForceCanvas extends Controller
{
    use AuthorizesRequests;

    protected Application $application;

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
            getNodifiCloudUrl().'/login/salesforce/redirect?'.http_build_query([
                'access_token' => $this->fetchPersonalAccessToken(),
                'guid' => $this->request->input('context.environment.parameters.opportunityData.Nodifi_Application_GUID__c'),
            ])
        );
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSecretConfigured(): void
    {
        abort_if(blank(config('salesforce.canvas.consumer_secret')), 500, 'Integration not configured.');
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureContextPresent(): void
    {
        abort_unless($this->request->filled('signed_request'), 401, 'Invalid request.');

        abort_unless(Str::contains($this->request->input('signed_request'), '.'), 400, 'Invalid request.');
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSignatureValid(): void
    {
        [$signature, $context] = explode('.', $this->request->input('signed_request'));

        $calculated = base64_encode(hash_hmac(
            'sha256',
            $context,
            config('salesforce.canvas.consumer_secret'),
            true
        ));

        abort_unless(hash_equals($calculated, $signature) === true, 401);

        $this->request->merge(json_decode(base64_decode($context), true));
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidContext(): void
    {
        $this->request->validate([
            'context' => [
                'required',
            ],
            'context.environment.parameters.nodifiUserData' => [
                'required',
            ],
            'context.environment.parameters.nodifiUserData.nodifiUsername' => [
                'required',
                Rule::exists(User::class, 'username')->where('active', 1),
            ],
            'context.environment.parameters.nodifiUserData.active' => [
                'required',
                'boolean',
                'accepted',
            ],
            'context.environment.parameters.opportunityData.Nodifi_Application_GUID__c' => [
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
        $this->user = Resources::getModel('users')::firstWhere('username', $this->request->input('context.environment.parameters.nodifiUserData.nodifiUsername'));

        abort_if(is_null($this->user), 400, 'User does not exist.');

        // Log in the request user, such that they are attached as the application owner
        Auth::login($this->user);
    }

    private function ensureApplicationExists(): void
    {
        $guid = $this->request->input('context.environment.parameters.opportunityData.Nodifi_Application_GUID__c');

        if (! $application = Resources::getModel('applications')::firstWhere('guid', $guid)) {
            $application = Resources::getModel('applications')->create([
                'guid' => $guid,
            ]);

            ConsumerIndividual::make($application)
                ->withLoan([
                    'loan_type' => 'Asset Finance',
                ])
                ->withSub([
                    'sf_opportunity' => $this->request->input('context.environment.parameters.opportunityData.Id'),
                ])
                ->withApplicant([
                    'first_name' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.FirstName'),
                    'last_name' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.LastName'),
                    'mobile_phone' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.MobilePhone'),
                    'email' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.Email'),
                ])
                ->withCurrentOccupancy([
                    'street_name' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.MailingStreet'),
                    'suburb' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.MailingCity'),
                    'state' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.MailingState'),
                    'postcode' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.MailingPostalCode'),
                    'country' => $this->request->input('context.environment.parameters.opportunityData.Primary_Applicant__r.MailingCountry'),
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
        abort_unless($this->application->accessible('update', $this->user), 403);
    }

    private function fetchPersonalAccessToken(): string
    {
        return $this->user->createToken('SalesForce Canvas')->accessToken;
    }

    private function updateApplication(): void
    {
        $this->application->sub()->whereNull('sf_opportunity')->update([
            'sf_opportunity' => $this->request->input('context.environment.parameters.oppData.oppId'),
        ]);
    }
}
