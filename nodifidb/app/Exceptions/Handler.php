<?php

namespace App\Exceptions;

use App\Http\Helpers\Response\Format\JsonApi\Response;
use Exception;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Routing\Route;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array
     */
    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    /**
     * Report or log an exception.
     *
     * @param  \Exception  $exception
     * @return void
     */
    public function report(Exception $exception)
    {
        parent::report($exception);
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Exception  $exception
     * @return \Illuminate\Http\Response
     */
    public function render($request, Exception $exception)
    {
        $headers = $request->headers->all();
        if($headers['content-type'][0] === 'application/vnd.api+json' && $headers['accept'][0] == 'application/vnd.api+json') {
            $response = new Response();

            $response->setErrorFields('title', 'Application Error : Code ' . $exception->getCode());
            $response->setErrorFields('details', $exception->getMessage());
            $response->setErrorFields('code', '500');

            if($exception->getCode() != '23000') {
                $response->setErrorFields('file', $this->removeServerPathFromErrorFilePath($exception->getFile()));
                $response->setErrorFields('line', $exception->getLine());
            } else {
                $response->setErrorFields('file', $exception->getTrace());
            }

            return \Illuminate\Support\Facades\Response::make($response->response(), 500);
        }

        return parent::render($request, $exception);
    }

    private function removeServerPathFromErrorFilePath($file)
    {
        $path_arr = explode("\\", $file);

        if(in_array('app', $path_arr) || in_array('vendor', $path_arr)) {
            foreach($path_arr as $k => $v) {
                if($v == 'app' || $v == 'vendor') {
                    break;
                } else {
                    unset($path_arr[$k]);
                }
            }
        }

        return implode("\\", $path_arr);
    }

}
