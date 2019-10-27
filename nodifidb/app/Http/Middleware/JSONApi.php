<?php

namespace App\Http\Middleware;

use App\Http\Helpers\Response\Format\JsonApi\Response;
use Closure;

class JSONApi
{

//    private $content_type = 'application/vnd.api+json';
//    private $accept = 'application/vnd.api+json';

    private $content_type = 'application/json';
    private $accept = 'application/json';

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $headers = $request->headers->all();

        if ($headers['accept'][0] === $this->accept && $headers['content-type'][0] === $this->content_type) {
            return $next($request);
        }

        $response = new Response();
        $response->setErrorFields('title', '400 Bad Request');
        $response->setErrorFields('details', 'Invalid headers');
        $response->setErrorFields('code', '400');

        return \Illuminate\Support\Facades\Response::make($response->response(), 400);
    }
}
