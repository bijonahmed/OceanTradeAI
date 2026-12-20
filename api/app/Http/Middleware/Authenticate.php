<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     *
     * This is an API only application, so we never redirect. Returning null lets
     * the AuthenticationException bubble up to App\Exceptions\Handler::unauthenticated()
     * which answers with a proper JSON 401 the frontend can act on.
     *
     * (The previous implementation did `echo response()->json(...); exit;` which
     * sent the JSON body with HTTP status 200 and killed the request mid-flight.)
     *
     * @return string|null
     */
    protected function redirectTo($request)
    {
        return null;
    }
}
