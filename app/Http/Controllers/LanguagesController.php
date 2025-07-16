<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Cache;

class LanguagesController extends Controller
{
    /*public function __invoke(Request $request)
    {
        $locale = $request->input('locale');

        if (in_array($locale, ['en', 'ro'])) {
            Session::put('locale', $locale);
            App::setLocale($locale);
        }

        return redirect()->back();
    }*/

    /*public function languageSwitch(Request $request)
    {
        $language = $request->input(key: 'language');

        session( key: ['language' => $language]);

        return redirect()->back()->with( key: ['language_switched' => $language]);
    }*/

    /*public function languageSwitch(Request $request)
    {
        $language = $request->input('language');

        // Dynamically get all languages from lang/ folder
        $availableLocales = array_map('basename', File::directories(resource_path('lang')));

        if (!in_array($language, $availableLocales)) {
            return redirect()->back()->with('error', 'Invalid language selected');
        }

        session(['language' => $language]);

        if (auth()->check()) {
            auth()->user()->update(['language' => $language]);
        }

        return redirect()->back()->with('language_switched', $language);
    }*/

    // We use this function to give the user posibility to decide the default language - with cache
    public function languageSwitch(Request $request)
    {
        $language = $request->input('language');
        //dd($language);

        // Dynamically get all languages from lang/ folder and keep them in cache for fast access
        $availableLocales = Cache::remember('available_locales', 1440, function () {
            return array_map('basename', File::directories(resource_path('lang')));
        });

        if (!in_array($language, $availableLocales)) {
            return redirect()->back()->with('error', 'Invalid language selected');
        }

        session(['language' => $language]);

        if (auth()->check()) {
            auth()->user()->update(['language' => $language]);
        }

        return redirect()->back()->with('language_switched', $language);
    }
}

