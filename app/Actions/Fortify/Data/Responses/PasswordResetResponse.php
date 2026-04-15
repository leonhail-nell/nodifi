<?php

declare(strict_types=1);

namespace App\Actions\Fortify\Data\Responses;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Pipeline;
use Laravel\Fortify\Contracts\PasswordResetResponse as PasswordResetResponseContract;
use Laravel\Fortify\Fortify;
use Symfony\Component\HttpFoundation\Response;

final class PasswordResetResponse implements PasswordResetResponseContract
{
    /**
     * The response status language key.
     *
     * @var string
     */
    protected $status;

    /**
     * Create a new response instance.
     *
     * @return void
     */
    public function __construct(
        string $status,
    ) {
        $this->status = $status;
    }

    /**
     * Create an HTTP response that represents the object.
     *
     * @param  Request  $request
     * @return Response
     */
    public function toResponse($request)
    {
        return $this->handleLoginPipeline($request)->then(fn ($request) => response()->json(['message' => trans($this->status)], 200));
    }

    public function handleLoginPipeline($request)
    {
        if (is_null($authenticationMiddleware = Fortify::$authenticateThroughCallback)) {
            return null;
        }

        return Pipeline::send($request)
            ->through(array_filter(call_user_func($authenticationMiddleware, $request)));
    }
}
