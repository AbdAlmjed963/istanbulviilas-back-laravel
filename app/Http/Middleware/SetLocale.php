<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        // مبرمج الـ React سيرسل Header باسم Accept-Language وقيمته ar أو en أو tr
        $locale = $request->header('Accept-Language', 'ar');

        if (in_array($locale, ['ar', 'en', 'tr'])) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}