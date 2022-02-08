<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\JsonApi\V1\Applications\Authorizer;
use App\Models\Application\Application;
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

    protected Request $request;

    protected User $user;

    public function __invoke(Request $request)
    {
        $this->request = $request;

        $this->ensureSecretConfigured();
        $this->ensureContextPresent();
        $this->ensureSignatureValid();
        $this->ensureValidContext();
        $this->ensureUserCanAccessApplication();

        return Redirect::away(
            getNodifiCloudUrl().'/login/salesforce/redirect?'.http_build_query([
                'access_token' => $this->fetchPersonalAccessToken(),
                'guid' => $this->request->input('context.environment.parameters.oppData.guid'),
            ])
        );
    }

    private function ensureSecretConfigured(): void
    {
        abort_if(blank(config('salesforce.canvas.consumer_secret')), 500, 'Integration not configured.');
    }

    private function ensureContextPresent(): void
    {
        abort_unless($this->request->filled('signed_request'), 401, 'Invalid request.');

        abort_unless(Str::contains($this->request->input('signed_request'), '.'), 400, 'Invalid request.');
    }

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

    private function ensureValidContext(): void
    {
        $this->request->validate([
            'context' => [
                'required',
            ],
            'context.environment.parameters.nodUserData' => [
                'required',
            ],
            'context.environment.parameters.nodUserData.nodifiUsername' => [
                'required',
                Rule::exists(User::class, 'username')->where('active', 1),
            ],
            'context.environment.parameters.nodUserData.active' => [
                'required',
                'boolean',
                'accepted',
            ],
            'context.environment.parameters.oppData.guid' => [
                'required',
                Rule::exists(Application::class, 'guid'),
            ],
        ]);
    }

    private function fetchPersonalAccessToken(): string
    {
        return $this->user->createToken('SalesForce Canvas')->accessToken;
    }

    private function ensureUserCanAccessApplication()
    {
        $this->user = User::firstWhere('username', $this->request->input('context.environment.parameters.nodUserData.nodifiUsername'));

        // Force the current user to be authenticated for this request
        Auth::guard('api')->setUser($this->user);

        // Check the user has access to read the application in the request
        (new Authorizer)->read(Application::firstWhere([
            'guid' => $this->request->input('context.environment.parameters.oppData.guid'),
        ]), $this->request);
    }
}
