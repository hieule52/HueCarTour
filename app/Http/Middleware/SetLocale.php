<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    private const SUPPORTED_LOCALES = ['vi', 'en', 'ko', 'ja', 'zh-cn', 'zh-tw'];
    private const DEFAULT_LOCALE = 'vi';

    public function handle(Request $request, Closure $next): Response
    {
        // Get locale from URL prefix
        $segment = $request->segment(1);
        $nonViLocales = ['en', 'ko', 'ja', 'zh-cn', 'zh-tw'];

        if (in_array($segment, $nonViLocales)) {
            $locale = $segment;
        } else {
            $locale = self::DEFAULT_LOCALE;
        }

        App::setLocale($locale);
        Session::put('locale', $locale);

        // Share locale data with all views
        view()->share('currentLocale', $locale);
        view()->share('supportedLocales', self::SUPPORTED_LOCALES);

        return $next($request);
    }
}
