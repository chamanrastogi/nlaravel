<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = config('app.locale', 'en');

        if ($request->hasSession()) {
            $locale = $request->session()->get('locale', $locale);
        }

        if ($request->has('lang') && in_array($request->lang, ['en', 'hi', 'ur', 'ar'])) {
            $locale = $request->lang;

            if ($request->hasSession()) {
                $request->session()->put('locale', $locale);
            }
        }

        if (auth()->check() && auth()->user()->locale) {
            $locale = auth()->user()->locale;
        }

        App::setLocale($locale);

        return $next($request);
    }
}
