<?php

namespace Tests\Concerns;

use App\Enums\ClientApi\Scope;
use App\Models\Passport\Client;
use App\User;
use Illuminate\Support\Facades\App;
use Laravel\Passport\ClientRepository;

trait AuthenticatesApiUsers
{
    use ResolvesTestingActors;

    public ?User $actor;

    public function b2cUser(array $attributes = []): ?User
    {
        return User::factory()->active()->b2c()->create($attributes);
    }

    /**
     * Convenience method when running tests as a global `$actor`.
     *
     * Set a `protected User $actor` property on the consuming class.
     */
    public function authenticateAsActor(): array
    {
        return $this->authenticateAs($this->actor);
    }

    /**
     * Generate a guest access token and return relevant authorisation header.
     *
     * @param  \App\Models\Passport\Client  $client  If no client provided, a new one will be created
     * @return array<string, string>
     */
    public function authenticateAsGuest(?Client $client = null, ?Scope $scope = null): array
    {
        $client ??= $this->createClient();

        $token = $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->plainSecret,
                'grant_type' => 'client_credentials',
                'scope' => $scope?->value ?: '',
            ])
            ->json('access_token');

        return ['Authorization' => "Bearer {$token}"];
    }

    /**
     * Generate a user personal access token with relevant scopes and return the relevant authorisation header.
     *
     * @return array<string, string>
     */
    public function authenticateAsPat(User $user, ?string $name = 'Personal Access Token', Scope ...$scopes): array
    {
        $token = $user->createToken(
            $name,
            collect($scopes)?->map?->value->toArray() ?: []
        )->accessToken;

        return ['Authorization' => "Bearer {$token}"];
    }

    /**
     * Generate a password grant token and return relevant authorisation header.
     *
     * @return array<string, string>
     */
    public function authenticateAs(User $user, string $password = 'secret'): array
    {
        $client = $this->createClient($user);

        $token = $this
            ->postJson(route('passport.token'), [
                'client_id' => $client->id,
                'client_secret' => $client->plainSecret,
                'username' => $user->username,
                'password' => $password,
                'grant_type' => 'password',
            ])
            ->json('access_token', '');

        return ['Authorization' => "Bearer {$token}"];
    }

    public function authenticateBasic(string $username = 'username', string $password = 'secret'): array
    {
        return ['Authorization' => 'Basic '.base64_encode("{$username}:{$password}")];
    }

    /**
     * Create a new client credentials OAuth Client.
     *
     * @param  \App\User|null  $user  When supplied, returns a password grant client, else return a client credentials client.
     * @param  bool  $personal  Whether or not to create a personal access client.
     */
    public function createClient(?User $user = null, bool $personal = false): Client
    {
        if ($personal) {
            return App::make(ClientRepository::class)->createPersonalAccessGrantClient('Personal Access Client');
        }

        if ($user) {
            return App::make(ClientRepository::class)->createPasswordGrantClient('Password grant client', confidential: true);
        }

        return App::make(ClientRepository::class)->createClientCredentialsGrantClient('Client credentials');
    }
}
