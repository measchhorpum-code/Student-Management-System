<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use DateTimeZone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class SetSchoolTimezone
{
    public function handle(Request $request, Closure $next): Response
    {
        $timezone = config('app.timezone');

        if (Schema::hasTable('settings')) {
            $configuredTimezone = Setting::query()->where('key', 'timezone')->value('value');
            if (is_string($configuredTimezone) && in_array($configuredTimezone, DateTimeZone::listIdentifiers(), true)) {
                $timezone = $configuredTimezone;
            }
        }

        config(['app.timezone' => $timezone]);
        date_default_timezone_set($timezone);

        return $next($request);
    }
}
