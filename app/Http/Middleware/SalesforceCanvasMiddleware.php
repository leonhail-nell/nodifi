<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class SalesforceCanvasMiddleware
{
    private string $context;

    private string $signature;

    /** @var string[] */
    private array $signingSecrets = [];

    private User $user;

    private Request $request;

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $this->setRequest($request);
        $this->ensureContextPresent();
        $this->ensureSecretConfigured();
        $this->ensureSignatureValid();
        $this->ensureValidContext();
        $this->ensureUserExists();

        Auth::login($this->user);

        return $next($this->request);
    }

    private function setRequest(Request $request): void
    {
        if ($request->filled('signed_request')) {
            [$signature, $context] = array_pad(explode('.', $request->input('signed_request')), 2, null);

            $this->signature = $signature ?? '';
            $this->context = $context ?? '';
            $decodedContext = json_decode(base64_decode($this->context), true);
            $request->merge(data_get($decodedContext, 'context.environment.parameters') ?: []);
        }

        $this->request = $request;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureSecretConfigured(): void
    {
        abort_unless(
            config('services.salesforce.instances.nodificrm.canvas_secret'),
            Response::HTTP_INTERNAL_SERVER_ERROR,
            'Integration not configured',
        );

        $this->signingSecrets = explode(',', config('services.salesforce.instances.nodificrm.canvas_secret'));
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
        abort_unless(
            collect($this->signingSecrets)->map(fn (string $secret) => hash_equals(base64_encode(hash_hmac('sha256', $this->context, $secret, true)), $this->signature))->filter()->isNotEmpty(),
            Response::HTTP_UNAUTHORIZED
        );
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidContext(): void
    {
        $this->request->validate([
            'user_id' => [
                'required',
                Rule::exists(User::class, 'id')->where('active', 1),
            ],
        ]);
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureUserExists(): void
    {
        Auth::login(
            $this->user = User::query()
                ->with('groups')
                ->where('id', $this->request->input('user_id'))
                ->firstOrFail()
        );
    }
}
