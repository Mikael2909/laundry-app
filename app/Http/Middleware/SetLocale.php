<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = session('locale');

        if (!$locale) {
            $locale = $request->getPreferredLanguage(['id', 'en']) ?: 'id';
            session(['locale' => $locale]);
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
