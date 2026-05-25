<?php

namespace App\Http\Middleware;

use App\Models\Site;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveSiteByHost
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();

        $site = Site::query()
            ->where('domain', $host)
            ->enabled()
            ->first();

        if (! $site) {
            abort(404);
        }

        app()->instance('currentSite', $site);
        view()->share('site', $site);

        return $next($request);
    }
}
