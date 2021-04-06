<?php
/**
 * Created by PhpStorm.
 * User: dpeixoto
 * Date: 8/11/16
 * Time: 6:23 PM
 * 
 * Modified by Vianca Denice Aquino
 * Date: 3/26/21
 */

namespace App\Http\Helpers\SalesforceApi;

use Symfony\Component\HttpKernel\Exception\HttpException;

use Exception;

class SalesforceException extends Exception
{
    
    /** Default HTTP code */
    const HTTP_CODE_BAD_REQUEST = 400;

    const HTTP_CODE_FORBIDDEN = 403;

    const HTTP_CODE_NOT_ACCEPTABLE = 406;

    const HTTP_CODE_CONFLICT = 409;

    const HTTP_CODE_UNSUPPORTED_MEDIA_TYPE = 415;
    
    private $errorMessage;
    private $httpCode;
    
   
    public function __construct($errorMessage, $httpCode = self::HTTP_CODE_BAD_REQUEST)
    {
        $this->httpCode = $httpCode;
        $this->errorMessage = $errorMessage;
    }
    
    /**
     * @return int
     */
    public function getHttpCode()
    {
        return $this->httpCode;
    }
   
    /**
     * Prepare Salesforce exception.
     *
     * @param SalesforceException $e
     * @return HttpException
     */
    public function prepareSalesforceException(SalesforceException $e)
    {
        return new HttpException($this->getHttpCode(), $this->errorMessage, $e);
    }
    
    /**
     * @param SalesforceException $exception
     */
    public function throwException(SalesforceException $exception)
    {
        throw $exception;
    }
}
