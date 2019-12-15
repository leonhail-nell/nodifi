<?php

namespace App\Http\Middleware;

use App\Http\Helpers\Response\Format\JsonApi\Response;
use App\Models\Application\Group;
use Closure;

class GroupTenants
{

    /**
     * Handle an incoming request.
     *
     * @param \Illuminate\Http\Request $request
     * @param \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if($request->user()) {
            if (isset($request->user()->role)) {
                $role = $request->user()->role->name;
            } else {
                $role = '';
            }

            if ($role == 'tenant_manager') {
                return $next($request);
            }

            return $this->validateUserGroup($request, $next, $role);
        }

        return $next($request);
    }

    private function validateUserGroup($request, $next)
    {
        /*
         *  TODO: CLEAN THIS CODE
         *  This code does :
         *  - checking if user have the matching group with the url group slug
         *  - checking if the user don't have groups and the url is not including a group slug
         *
         * */
        if (is_countable($request->user()->groups)) {
            $userGroups = $request->user()->groups->toArray();
            if (count($userGroups) > 0) {
                foreach ($userGroups as $g) {
                    if (strpos($request->path(), '/' . strtolower($g['slug']) . '/') !== false) {
                        return $next($request);
                    }
                }
            } elseif ($request->user()->role->name != 'group_manager') {
                $groups = Group::all();
                $slugs  = [];
                foreach ($groups as $g) {
                    if (strpos($request->path(), '/' . strtolower($g['slug']) . '/') !== false) {
                        $slugs[] = $g['slug'];
                    }
                }

                if (count($slugs) == 0) {
                    return $next($request);
                }
            }
        }

        $errors = [];
        $errors['status'] = '403';
        $errors['title'] = 'Unauthorized request';
        $errors['message'] = 'User does not belong to the group.';
        $response['errors'][] = $errors;

        return \Illuminate\Support\Facades\Response::make($response, 403);
    }
}
