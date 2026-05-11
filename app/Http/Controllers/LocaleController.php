<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function switch(Request $request, string $locale)
    {
        $supported = ['fr', 'en', 'ar'];
        if (!in_array($locale, $supported)) {
            $locale = config('app.locale');
        }
        session(['locale' => $locale]);
        return redirect()->back();
    }
}