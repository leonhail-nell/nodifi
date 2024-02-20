<?php

declare(strict_types=1);

namespace App\Lenders\Credentials\Soap;

use App\Lenders\Credentials\PasswordDigest;
use Spatie\DataTransferObject\DataTransferObject;

/**
 * We use a DTO here for easier transformation to an array, which is then passed
 * to Spatie's ArrayToXml package, which wil serialise the array to valid XML.
 */
class WsSecurityHeaders extends DataTransferObject
{
    public const ENCODING_BINARY = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-soap-message-security-1.0#Base64Binary';

    public const NAMESPACE_WSSE = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';

    public const NAMESPACE_WSU = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd';

    public const TYPE_PASSWORD_DIGEST = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordDigest';

    public function __construct(
        public readonly PasswordDigest $digest,
    ) {
    }

    public static function fromCredentials(string $username, string $password, ?callable $generator = null): self
    {
        return new static(new PasswordDigest(...func_get_args()));
    }

    public function toArray(): array
    {
        return [
            'wsse:Security' => [
                '_attributes' => [
                    'soapenv:mustUnderstand' => 1,
                    'xmlns:wsse' => static::NAMESPACE_WSSE,
                    'xmlns:wsu' => static::NAMESPACE_WSU,
                ],
                'wsse:UsernameToken' => [
                    '_attributes' => [
                        'wsu:Id' => $this->digest->token,
                    ],
                    'wsse:Username' => $this->digest->username,
                    'wsse:Password' => [
                        '_attributes' => [
                            'Type' => static::TYPE_PASSWORD_DIGEST,
                        ],
                        '_value' => $this->digest->password,
                    ],
                    'wsse:Nonce' => [
                        '_attributes' => [
                            'EncodingType' => static::ENCODING_BINARY,
                        ],
                        '_value' => base64_encode($this->digest->packed->nonce),
                    ],
                    'wsu:Created' => $this->digest->timestamp,
                ],
            ],
        ];
    }
}
