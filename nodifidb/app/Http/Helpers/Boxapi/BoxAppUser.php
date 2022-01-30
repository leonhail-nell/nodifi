<?php

namespace App\Http\Helpers\Boxapi;

use Lcobucci\JWT\Builder;
use Lcobucci\JWT\Signer\Key;
use Lcobucci\JWT\Signer\Rsa\Sha256;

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
            'au_client_id'     	=> '',
            'au_client_secret' 	=> '',
            'su_client_id'         => '',
            'su_client_secret'     => '',
            'redirect_uri'  	=> '',
            'enterprise_id' 	=> '',
            'app_user_name'     => '',
            'app_user_id'       => '',
            'expiration'    	=> 60,
            'public_key_id'     => '',
            'private_key_file'  => '',
            'passphrase'        => '',
    ];

    protected $access_token = '';
    protected $auth_header = '';

    // These urls below used for Box Content API
    protected $token_url = 'https://www.box.com/api/oauth2/token';
    protected $api_url = 'https://api.box.com/2.0';
    protected $upload_url = 'https://upload.box.com/api/2.0';

    // This url below used for get App User access_token in JWT
    protected $audience_url = 'https://api.box.com/oauth2/token';

    public function __construct(array $config = [])
    {
        $config = config('boxapi');
        $this->configure($config);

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
     *
     * @param array $config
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

        $signer = new Sha256();

        // Set path of private_key.pem. Overwrite the default file as sample.
        $privateKeyString = new Key(
            'file://'.$this->config['private_key_file'], $this->config['passphrase']
        );

        $assertion = (new Builder())
            ->setHeader('kid', $this->config['public_key_id'])
            ->setIssuer($this->config['au_client_id'])
            ->setSubject($id)
            ->set('box_sub_type', $type)
            ->setAudience($this->audience_url)
            ->setId(uniqid('ABC'))
            ->setIssuedAt(time())
            ->setExpiration(time() + $this->config['expiration'])
            ->sign($signer, $privateKeyString)
            ->getToken();

        $attributes = "-d 'grant_type=urn:ietf:params:oauth:grant-type:jwt-bearer";

        $cid = $this->config['au_client_id'];
        $csc = $this->config['au_client_secret'];

        // $result = shell_exec("curl $this->token_url $attributes&client_id=$cid&client_secret=$csc&assertion=$assertion' -X POST");

        $post = [
                    'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                    'client_id' => $cid,
                    'client_secret' => $csc,
                    'assertion' => $assertion,
                ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $this->token_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $result = curl_exec($ch);
        curl_close($ch);

        try {
            $this->access_token = json_decode($result, true)['access_token'];
        } catch (\Exception $exception) {
            throw new \Exception("Can't get the access_token for this user configuration...");
        }

        $this->auth_header = "-H \"Authorization: Bearer $this->access_token\"";

        $this->auth_header_php = "Authorization: Bearer $this->access_token";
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
