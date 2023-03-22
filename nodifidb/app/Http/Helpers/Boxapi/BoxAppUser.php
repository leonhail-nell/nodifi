<?php

namespace App\Http\Helpers\Boxapi;

use Exception;
use Illuminate\Config\Repository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Date;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Encoding\ChainedFormatter;

class BoxAppUser
{
    use BoxContent;
    use Helper;

    /**
     * Config.
     *
     * @var array
     */
    public $config = [
        'au_client_id' => '',
        'au_client_secret' => '',
        'su_client_id' => '',
        'su_client_secret' => '',
        'redirect_uri' => '',
        'enterprise_id' => '',
        'app_user_name' => '',
        'app_user_id' => '',
        'expiration' => 60,
        'public_key_id' => '',
        'private_key_file' => '',
        'passphrase' => '',
    ];

    protected $access_token = '';

    protected $auth_header = '';

    // These urls below used for Box Content API
    protected $token_url = 'https://www.box.com/api/oauth2/token';

    protected $api_url = 'https://api.box.com/2.0';

    protected $upload_url = 'https://upload.box.com/api/2.0';

    // This url below used for get App User access_token in JWT
    protected $audience_url = 'https://api.box.com/oauth2/token';

    public function __construct(
        protected Repository $configuration,
        protected Configuration $jwtConfiguration
    ) {
        $this->configure($configuration->get('boxapi'));

        // get enterprise admin token to check if app_user_name exist
        // if exist, get the id and put it on app_user_id
        $this->getToken($this->config['enterprise_id'], 'enterprise');
        $this->checkUser($this->config['app_user_name']);

        // user exist, and get token for the user to access box content
        $this->getToken();
    }

    public function getAccessToken()
    {
        return $this->access_token;
    }

    public function getInstance()
    {
        return $this;
    }

    /**
     * Overrides configuration settings.
     */
    public function configure(array $config = [])
    {
        // Backwards compatible for old public_key_id config name
        if (empty($config['public_key_id'])) {
            if (! empty($config['kid_value'])) {
                $config['public_key_id'] = $config['kid_value'];
            }
        }
        $this->config = array_replace($this->config, $config);

        return $this;
    }

    protected function getToken($id = '', $type = '')
    {
        if (empty($id)) {
            $id = $this->config['app_user_id'];
            $type = 'user';
        }

        return Cache::remember(sprintf('box_token.%s.%s', $id, $type), data_get($this->config, 'expiration', 30), function () use ($id, $type) {
            retry(3, function () use ($id, $type) {
                /** @var \Carbon\CarbonImmutable */
                $now = Date::now();

                $assertion = $this->jwtConfiguration->builder(ChainedFormatter::withUnixTimestampDates())
                    ->withHeader('kid', $this->config['public_key_id'])
                    ->issuedBy($this->config['au_client_id'])
                    ->relatedTo($id)
                    ->withClaim('box_sub_type', $type)
                    ->permittedFor($this->audience_url)
                    ->identifiedBy(uniqid('ABC'))
                    ->issuedAt($now)
                    ->expiresAt($now->addSeconds($this->config['expiration']))
                    ->getToken($this->jwtConfiguration->signer(), $this->jwtConfiguration->signingKey());

                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL => $this->token_url,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => [
                        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                        'client_id' => $this->config['au_client_id'],
                        'client_secret' => $this->config['au_client_secret'],
                        'assertion' => $assertion->toString(),
                    ],
                    CURLOPT_RETURNTRANSFER => true,
                ]);

                $result = curl_exec($ch);
                curl_close($ch);

                try {
                    $this->access_token = json_decode($result, true)['access_token'] ?? null;
                    $this->auth_header = "-H \"Authorization: Bearer $this->access_token\"";

                    throw_if(is_null($this->access_token), "Can't get the access_token for this user configuration");
                } catch (Exception $exception) {
                    throw new Exception("Can't get the access_token for this user configuration");
                }
            }, rand(0, 100), function (Exception $e) {
                return $e->getMessage() == "Can't get the access_token for this user configuration";
            });

            throw new Exception("Can't get the access_token for this user configuration after 3 attempts.");
        });
    }

    public function get_token()
    {
        return  $this->access_token;
    }

    public function createAppUser($name, $json = false)
    {
        $url = $this->api_url.'/users';
        $attributes = "-d '{\"name\": \"$name\", \"is_platform_access_only\": true}'";
        $result = shell_exec("curl $url $this->auth_header $attributes -X POST");
        if ($json) {
            return $result;
        } else {
            return json_decode($result, true);
        }
    }

    public function getEnterpriseUsers($json = false)
    {
        $url = $this->api_url.'/users';
        $result = shell_exec("curl $url $this->auth_header");
        if ($json) {
            return $result;
        } else {
            return json_decode($result, true);
        }
    }

    protected function checkUser($name)
    {
        // Get all enterprise users with name like in config.app_user_name.
        //$users = $this->getEnterpriseUsers()['entries'];
        // $response = $this->multiArraySearch($users, ['name' => $name]);

        // // If not exist, create it.
        // if (count($response) <= 0) {
        // 	$app_user_id = $this->createAppUser($name)["id"];
        // 	$this->config['app_user_id'] = $app_user_id;
        // }  else {
        // 	// If exist, get the id
        // 	$this->config['app_user_id'] = $users[$response[0]]["id"];
        // }

        //		$this->config['app_user_id'] = "2436439530";

        return $this->config['app_user_id'];
    }
}
