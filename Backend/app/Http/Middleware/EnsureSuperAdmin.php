<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            in_array($request->user()->team_role, User::TEAM_ROLES, true),
            Response::HTTP_FORBIDDEN
        );

        return $next($request);
    }
}
