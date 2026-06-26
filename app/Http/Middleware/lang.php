<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Carbon\Carbon;

class lang
{
    public function handle(Request $request, Closure $next): Response
    {
        if (isset($_COOKIE['lang'])) {
            $locale = $_COOKIE['lang'];
            app()->setLocale($locale);

            $carbonLocale = match($locale) {
                'ar'  => 'ar',
                'ku'  => 'ckb',
                'ckb' => 'ckb', 
                default => 'en',
            };

            Carbon::setLocale($carbonLocale);
        }

        return $next($request);
    }
}