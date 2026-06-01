<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    public function switchLang($lang)
    {
        if (in_array($lang, ['en', 'fr'])) {
            Session::put('applocale', $lang);
            Session::save();
            App::setLocale($lang);
            Cookie::queue('applocale', $lang, 60 * 24 * 365); // 1 year
        }
        return redirect()->back();
    }
}
