<?php

declare(strict_types=1);

namespace App\Values;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Date;

final readonly class ImpersonationToken
{
    private const SESSION_KEY = 'impersonation_token';

    private const MAX_LIFETIME_SECONDS = 14400; // 4 hours

    public function __construct(
        public int $impersonatorId,
        public int $impersonatedUserId,
        public int $createdAt,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            impersonatorId: (int) $data['impersonator_id'],
            impersonatedUserId: (int) $data['impersonated_user_id'],
            createdAt: (int) $data['created_at'],
        );
    }

    public static function store(Request $request, int $impersonatorId, int $impersonatedUserId): void
    {
        $token = new self(
            impersonatorId: $impersonatorId,
            impersonatedUserId: $impersonatedUserId,
            createdAt: (int) Date::now()->timestamp,
        );

        $request->session()->put(
            self::SESSION_KEY,
            Crypt::encryptString(json_encode($token->toArray(), JSON_THROW_ON_ERROR)),
        );
    }

    public static function resolve(Request $request): ?self
    {
        if (! $request->hasSession()) {
            return null;
        }

        $encrypted = $request->session()->get(self::SESSION_KEY);

        if (! is_string($encrypted)) {
            return null;
        }

        try {
            $decrypted = Crypt::decryptString($encrypted);
        } catch (DecryptException) {
            return null;
        }

        $data = json_decode($decrypted, true);

        if (! is_array($data) || ! isset($data['impersonator_id'], $data['impersonated_user_id'], $data['created_at'])) {
            return null;
        }

        if ((int) $data['created_at'] + self::MAX_LIFETIME_SECONDS < Date::now()->timestamp) {
            return null;
        }

        return self::fromArray($data);
    }

    public static function clear(Request $request): void
    {
        $request->session()->forget(self::SESSION_KEY);
    }

    public function toArray(): array
    {
        return [
            'impersonator_id' => $this->impersonatorId,
            'impersonated_user_id' => $this->impersonatedUserId,
            'created_at' => $this->createdAt,
        ];
    }
}
