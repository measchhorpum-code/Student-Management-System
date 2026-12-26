<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function update(Request $request)
    {
        $data = $request->validate(['locale' => ['required', 'in:km,en']]);
        $request->session()->put('locale', $data['locale']);

        return redirect()->back()->withCookie(cookie(
            'locale',
            $data['locale'],
            60 * 24 * 365,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax'
        ));
    }
}
