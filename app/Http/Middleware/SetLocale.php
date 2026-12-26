<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->session()->get('locale', $request->cookie('locale', config('app.locale', 'km')));
        if (! in_array($locale, ['km', 'en'], true)) {
            $locale = 'km';
        }

        App::setLocale($locale);
        Carbon::setLocale($locale === 'km' ? 'km' : 'en');

        return $next($request);
    }
}
