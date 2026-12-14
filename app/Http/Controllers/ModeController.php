<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ModeController extends Controller
{
    /**
     * Switch between Lite and Normal rendering modes.
     */
    public function __invoke(Request $request): RedirectResponse
    {
        $mode = $request->input('mode') === 'normal' ? 'normal' : 'lite';

        $request->session()->put('app_mode', $mode);

        return back()->withCookie(cookie('app_mode', $mode, 60 * 24 * 30));
    }
}
