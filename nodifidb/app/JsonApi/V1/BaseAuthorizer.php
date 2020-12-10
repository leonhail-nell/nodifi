<?php

namespace App\JsonApi\V1;

use CloudCreativity\LaravelJsonApi\Auth\AbstractAuthorizer;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BaseAuthorizer extends AbstractAuthorizer
{
    protected $authUser = null;

    // * PARENT ATTRIBUTES / HELPERS

    protected function accessible() {
        return;
    }

    protected function forbidden($message = 'Forbidden Access') {
        abort(403, $message);
    }

    protected function isGuest() {
        return is_null($this->authUser);
    }

    protected function authUser()
    {
        $this->authenticate();

        $this->authUser = Auth::user();

        config(['auth.user' => $this->authUser]);
    }

    protected function authUserOptional()
    {
        try {
            $this->authenticate();

            $this->authUser = Auth::user();

            config(['auth.user' => $this->authUser]);
        }
        catch(\Illuminate\Auth\AuthenticationException $ex) {
            return;
        }
    }

    protected function limitToRoles(Array $roles)
    {
        if ($this->isGuest()) return;

        $this->authUser->hasRoles($roles) ? $this->accessible() : $this->forbidden();
    }

    protected function excludeFromRoles(Array $roles)
    {
        if ($this->isGuest()) return;

        $this->authUser->hasRoles($roles) ? $this->forbidden() : $this->accessible();
    }

    protected function limitToOwn(Array $users)
    {
        if ($this->isGuest()) return;

        $higherRoles = [
            '1-1', // admin
            '2-1', // tenant-app-viewer
            '2-2', // tenant-app-manager
        ];

        // if authenticated user does not have higher role, check if he is related to the resource
        if (!$this->authUser->hasRoles($higherRoles))
        {
            $isAuthUserDifferent = !in_array($this->authUser->id, $users);

            if ($isAuthUserDifferent) {
                $this->forbidden();
            }
        }

        $this->accessible();
    }

    /**
     * NOTE:
     * * BELOW ARE REQUIRED ABSTRACT CLASSES
     *
     * * BY DEFAULT: WE DO NOT ALLOW ACCESS (FOR SECURITY)
     *
     * * CAN BE OVERWRITTEN IN CHILD AUTHORIZERS
     * */

    /**
     * Authorize a resource index request.
     *
     * @param string $type
     *      the domain record type.
     * @param Request $request
     *      the inbound request.
     * @return void
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function index($type, $request) {
        $this->forbidden();
    }

    /**
     * Authorize a resource create request.
     *
     * @param string $type
     *      the domain record type.
     * @param Request $request
     *      the inbound request.
     * @return void
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function create($type, $request) {
        $this->forbidden();
    }

    /**
     * Authorize a resource read request.
     *
     * @param object $record
     *      the domain record.
     * @param Request $request
     *      the inbound request.
     * @return void
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function read($record, $request) {
        $this->forbidden();
    }

    /**
     * Authorize a resource update request.
     *
     * @param object $record
     *      the domain record.
     * @param Request $request
     *      the inbound request.
     * @return void
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function update($record, $request) {
        $this->forbidden();
    }

    /**
     * Authorize a resource read request.
     *
     * @param object $record
     *      the domain record.
     * @param Request $request
     *      the inbound request.
     * @return void
     * @throws AuthenticationException|AuthorizationException
     *      if the request is not authorized.
     */
    public function delete($record, $request) {
        $this->forbidden();
    }

    /**
     * @param object $record
     * @param string $field
     * @param \Illuminate\Http\Request $request
     */
    public function readRelationship($record, $field, $request)
    {
        /**
         * NOTE:
         * * Must define a relationship method in the resource authorizer.
         * * The name of the method should be read + {the relationship name as defined in the api route; minus hyphens and uppercased words}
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
        $readRelationship = 'read' . $relationship;

        /**
         * NOTE:
         * * if the relationship method does not exist, it defaults to forbidden access
         */
        if (method_exists($this, $readRelationship)) {
            $this->{$readRelationship}($record, $request);
        } else {
            /**
             * note:
             * * default to the authorizer read method of the resource
             * * since access to the related resource will be dependent on the access to the primary resource
             */

            $this->read($record, $request);
        }
    }

    /**
     * @param object $record
     * @param string $field
     * @param \Illuminate\Http\Request $request
     */
    public function modifyRelationship($record, $field, $request) {
        $this->forbidden();
    }
}
