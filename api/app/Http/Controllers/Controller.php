<?php

namespace App\Http\Controllers;

use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Resolve the authenticated API user.
     *
     * IMPORTANT: Laravel instantiates the controller (runs __construct) while it
     * is *gathering* route middleware — i.e. BEFORE the `auth:api` middleware has
     * run. So inside a constructor `auth('api')->user()` is simply whatever the
     * token in the request resolves to, and it is null when the token is missing,
     * expired or blacklisted (which is exactly what happens after logout).
     *
     * Calling `->id` on that null used to blow up with:
     *   ErrorException: Attempt to read property "id" on null
     *   (500 instead of 401)
     *
     * This helper throws AuthenticationException instead, which
     * App\Exceptions\Handler::unauthenticated() renders as a JSON 401 so the
     * frontend can clear the stale token and send the user back to the login form.
     *
     * @return \App\Models\User
     *
     * @throws \Illuminate\Auth\AuthenticationException
     */
    protected function apiUser()
    {
        $user = auth('api')->user();

        if (! $user) {
            throw new AuthenticationException('Unauthenticated.', ['api']);
        }

        return $user;
    }
}
