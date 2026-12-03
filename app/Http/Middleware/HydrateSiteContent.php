<?php

namespace App\Http\Middleware;

use App\Support\Cms;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Merges database CMS overrides from `site_contents` onto config('kedia.*')
 * for every incoming web request so Blade views reflect live CMS updates.
 */
class HydrateSiteContent
{
    public function handle(Request $request, Closure $next): Response
    {
        Cms::hydrateConfig();

        return $next($request);
    }
}
