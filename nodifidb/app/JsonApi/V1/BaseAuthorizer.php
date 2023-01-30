<?php

namespace App\JsonApi\V1;

use App\Http\Helpers\JsonApi\Resources;
use App\User;
use CloudCreativity\LaravelJsonApi\Auth\AbstractAuthorizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\Resource;
use Illuminate\Support\Facades\Auth;

class BaseAuthorizer extends AbstractAuthorizer
{
    protected $resourceType;

    protected ?User $authUser;

    protected $forbiddenMessage = 'Forbidden Access';

    // * PARENT ATTRIBUTES / HELPERS

    protected function accessible()
    {
        return true;
    }

    protected function forbidden($message = null)
    {
        abort(403, $message ?? $this->forbiddenMessage);
    }

    protected function isGuest()
    {
        $isGuest = is_null($this->authUser);

        return $isGuest;
    }

    protected function authUser()
    {
        $this->authenticate();

        $this->authUser = Auth::user();
    }

    protected function hasPermission($action, $resource, $record = null, $request = null)
    {
        $action = ($action == 'index') ? 'read' : $action;

        if ($record) {
            $hasPermission = $this->hasRecordPermission($record, $action, $resource);
        } else {
            $hasPermission = $this->checkPermissions($action, $resource);
        }

        if ($hasPermission && in_array($action, ['create', 'update'])) {
            $this->checkAttributesPermissions($request, $action, $resource);
        }

        return $hasPermission ? $this->accessible() : $this->forbidden();
    }

    /**
     * note:
     * * DEFAULT: Specific records can only be accessed by admins, forbidden access to guests
     * * this function MUST be overwritten if a record should be given access to a user.
     *
     * * By default, if a user doesn't have 'action' permission on resource, show forbidden.
     */
    protected function hasRecordPermission($record, $action, $resource)
    {
        $hasResourcePermission = $this->checkPermissions($action, $resource);

        return $hasResourcePermission ? $this->checkPermissions($action, $resource, 'all') : $this->forbidden();
    }

    protected function checkAttributesPermissions($request, $action, $resource)
    {
        // - TEMPORARY LOGIC. Convert to be database driven.
        $guardedAttrs = config("api.guarded-attributes.$resource.$action") ?? [];

        [$attributes, $exempted] = array_pad($guardedAttrs, 2, null);

        $requestAttrs = $request->input()['data']['attributes'] ?? null;

        if (is_null($attributes) || is_null($requestAttrs) ||
             (! empty($exempted) && $hasPermission = $this->checkPermissions($action, $resource, $exempted))
        ) {
            return $this->accessible();
        }

        foreach ($attributes as $name) {
            if (array_key_exists($name, $requestAttrs)) {
                $this->forbidden("$this->forbiddenMessage. Cannot update attribute. [$name]");
            }
        }
    }

    protected function checkPermissions($actions, $resources, $levels = null)
    {
        return $this->isGuest() ?
                $this->hasBasePermissions($actions, $resources, $levels) :
                $this->authUser->hasPermission($actions, $resources, $levels);
    }

    protected function hasBasePermissions($actions, $resources, $levels = null)
    {
        return Resources::hasBasePermissions($actions, $resources, $levels);
    }

    /**
     * NOTE:
     * * BELOW ARE REQUIRED ABSTRACT CLASSES.
     *
     * * CAN BE OVERWRITTEN IN CHILD AUTHORIZERS
     * */

    /**
     * Authorize a resource index request.
     *
     * @param  string  $type
     *      the domain record type.
     * @param  Request  $request
     *      the inbound request.
     * @return void
     *
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function index($type, $request)
    {
        $this->authUser();

        $this->hasPermission('index', $this->resourceType);
    }

    /**
     * Authorize a resource create request.
     *
     * @param  string  $type
     *      the domain record type.
     * @param  Request  $request
     *      the inbound request.
     * @return void
     *
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function create($type, $request)
    {
        $this->authUser();

        $this->hasPermission('create', $this->resourceType, null, $request);
    }

    /**
     * Authorize a resource read request.
     *
     * @param  object  $record
     *      the domain record.
     * @param  Request  $request
     *      the inbound request.
     * @return void
     *
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function read($record, $request)
    {
        $this->authUser();

        $this->hasPermission('read', $this->resourceType, $record);
    }

    /**
     * Authorize a resource update request.
     *
     * @param  object  $record
     *      the domain record.
     * @param  Request  $request
     *      the inbound request.
     * @return void
     *
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function update($record, $request)
    {
        $this->authUser();

        $this->hasPermission('update', $this->resourceType, $record, $request);
    }

    /**
     * Authorize a resource read request.
     *
     * @param  object  $record
     *      the domain record.
     * @param  Request  $request
     *      the inbound request.
     * @return void
     *
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function delete($record, $request)
    {
        $this->authUser();

        $this->hasPermission('delete', $this->resourceType, $record);
    }

    /**
     * @param  object  $record
     * @param  string  $field
     * @param  \Illuminate\Http\Request  $request
     */
    public function readRelationship($record, $field, $request)
    {
        $this->authUser();

        $this->read($record, $request);

        /**
         * NOTE:
         * * Can define a relationship method in the resource authorizer.
         * * The name of the method should be read + {the relationship name as defined in the api route; minus hyphens and uppercased words}.
         *
         * e.g.
         *
         * * 1) resource/{id}/relationships/users or resource/{id}/users
         *  public function readUsers($record, $request) {
         *      do something
         *  }
         *
         * * 2) resource/{id}/relationships/parent-parts or resource/{id}/parent-parts
         *  public function readParentParts($record, $request) {
         *      do something
         *  }
         */
        $relationship = str_replace('-', '', ucwords($field, '-'));
        $readRelationship = 'read'.$relationship;

        if (method_exists($this, $readRelationship)) {
            $this->{$readRelationship}($record, $request);
        }
    }

    /**
     * @param  object  $record
     * @param  string  $field
     * @param  \Illuminate\Http\Request  $request
     */
    public function modifyRelationship($record, $field, $request)
    {
        $this->forbidden();
    }

    /**
     * note:
     * * Overwritten from CloudCreativity\LaravelJsonApi\Auth\AuthorizesRequests
     * * Update if package devs make a change to source.
     */
    public function authenticate()
    {
        if (empty($this->guards) && Auth::check()) {
            return;
        }

        foreach ($this->guards as $guard) {
            $authGuard = Auth::guard($guard);

            if ($authGuard->check()) {
                Auth::shouldUse($guard);

                return;
            } elseif ($authGuard->guest() && config('auth.token.active')) {
                return;
            } elseif (config('auth.token.invalid')) {
                throw new AuthenticationException('Invalid Token.', $this->guards);
            }
        }

        throw new AuthenticationException('Unauthenticated.', $this->guards);
    }
}
