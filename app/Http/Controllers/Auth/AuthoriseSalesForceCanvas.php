<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\Nodifi\Encryption\Encrypter;
use App\Nodifi\Initialisers\ConsumerIndividual;
use App\Tenant;
use App\User;
use CloudCreativity\LaravelJsonApi\Auth\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Stancl\Tenancy\Tenancy;

class AuthoriseSalesForceCanvas extends Controller
{
    use AuthorizesRequests;

    public const REDIRECT_FLOW_MY_APP = 'my-app';

    public const REDIRECT_FLOW_SNAPSHOT = 'snapshot';

    protected Application $application;

    protected string $signingSecret;

    protected User $user;

    private ?string $context;

    private string $signature;

    private Tenant $tenant;

    public function __construct(
        protected Request $request,
        protected Tenancy $tenancy,
    ) {}

    public function __invoke(): RedirectResponse
    {
        $this->tenant = $this->tenancy->tenant;

        $this->setRequest();

        $this->ensureContextPresent();
        $this->ensureSecretConfigured();
        $this->ensureSignatureValid();
        $this->ensureValidContext();
        $this->ensureUserExists();
        $this->ensureApplicationExists();
        $this->ensureUserCanAccessApplication();

        $this->updateApplication();

        if ($this->request->boolean('nodifiUserData.enablement')) {
            Auth::login($this->user);

            return Redirect::route('inertia.applications.v2.show', ['application' => $this->application, 'embed' => 'salesforce', '/loan-details']);
        }

        return Redirect::away(
            getNodifiCloudUrl().'/login/salesforce/redirect?'.http_build_query(array_filter([
                'access_token' => $this->fetchPersonalAccessToken(),
                'guid' => $this->application->guid,
                'group' => data_get($this->application->group, 'slug'),
                'target' => $this->resolveFlowTarget(),
            ]))
        );
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSecretConfigured(): void
    {
        abort_unless(
            $secret = Arr::get($this->tenant, "salesforce.canvas.secret.{$this->request->input('nodifiUserData.organisationId')}"),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            sprintf('Integration not configured for tenant `%s`.', $this->tenant->name)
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
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSignatureValid(): void
    {
        $calculated = base64_encode(hash_hmac('sha256', $this->context, $this->signingSecret, true));

        abort_unless(hash_equals($calculated, $this->signature), Response::HTTP_UNAUTHORIZED);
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
            $this->user = User::query()
                ->with('groups')
                ->where('username', $this->request->input('nodifiUserData.nodifiUsername'))
                ->firstOrFail()
        );
    }

    private function ensureApplicationExists(): void
    {
        $guid = $this->request->input('opportunityData.Nodifi_Application_GUID__c');

        if (! $application = Application::firstWhere('guid', $guid)) {
            $application = Application::create([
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

    private function setRequest(): void
    {
        if ($this->request->filled('signed_request')) {
            [$this->signature, $this->context] = array_pad(explode('.', $this->request->input('signed_request')), 2, null);

            $this->request->merge(
                Arr::get(json_decode(base64_decode($this->context), true), 'context.environment.parameters') ?: []
            );
        }
    }

    private function resolveFlowTarget(): string
    {
        if (Str::is($this->request->input('nodifiUserData.organisationId'), config('salesforce.organisations.levin'))) {
            return static::REDIRECT_FLOW_SNAPSHOT;
        }

        return static::REDIRECT_FLOW_MY_APP;
    }
}
