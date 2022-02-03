<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthoriseSalesForceCanvas extends Controller
{
    public function __invoke(Request $request)
    {
        $this->ensureSecretConfigured();
        $this->ensureContextPresent($request);
        $this->ensureSignatureValid($request);
        $this->ensureValidContext();
        $this->ensureValidUser();

        return response()->json([], 204);
    }

    private function ensureSecretConfigured(): void
    {
        abort_if(blank(config('services.salesforce.canvas.consumer_secret')), 500, 'Integration not configured.');
    }

    private function ensureContextPresent(Request $request): void
    {
        abort_unless($request->filled('signed_request'), 401);
    }

    private function ensureSignatureValid(Request $request): void
    {
        [$signature, $this->context] = explode('.', $request->input('signed_request'));

        $calculated = base64_encode(hash_hmac(
            'sha256',
            $this->context,
            config('services.salesforce.canvas.consumer_secret'),
            true
        ));

        abort_unless(hash_equals($calculated, $signature) === true, 401);
    }

    private function ensureValidContext(): void
    {
        $this->context = json_decode(base64_decode($this->context), true);

        abort_if(json_last_error() !== JSON_ERROR_NONE, 400);

        Validator::make($this->context, [
            'context' => ['required'],
            'context.environment.parameters.nodUserData' => ['required'],
            'context.environment.parameters.nodUserData.nodUserId' => ['required', Rule::exists(User::class)],
            'context.environment.parameters.nodUserData.active' => ['required', 'boolean', 'accepted'],
            'context.environment.parameters.oppData.guid' => ['required', Rule::exists(Application::class, 'guid')],
        ])->validate();
    }

    private function ensureValidUser(): void
    {
        abort_unless(
            User::where('id', Arr::get($this->context, 'context.environment.parameters.nodUserData.nodUserId'))->exists(),
            400,
            'Invalid application user.'
        );
    }
}
