<?php

namespace App\Http\Middleware;

use App\Models\School;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(
            School::query()->where('admin_user_id', $request->user()->id)->exists(),
            Response::HTTP_FORBIDDEN
        );

        return $next($request);
    }
}
