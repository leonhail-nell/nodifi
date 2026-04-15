<?php

declare(strict_types=1);

namespace App\ApplicationForms\People\Middleware;

use App\Models\Application\Person;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

final readonly class AuthorizeBusinessDetails
{
    public function __invoke(Request $request, Closure $next)
    {
        /** @var Person|null $person */
        $person = $request->route('person');

        throw_if(
            is_null($person),
            'No person in context!'
        );

        throw_unless(
            $person->is_sole_trader,
            ValidationException::withMessages([
                'person' => 'Person must be a sole trader to retrieve business details.',
            ])
        );

        return $next($request);
    }
}
