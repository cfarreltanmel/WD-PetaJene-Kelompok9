<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SumurController extends Controller
{
    /**
     * Display details and validation history for a specific well.
     */
    public function show(string $id): View
    {
        return view('sumur.show', ['sumurId' => $id]);
    }

    /**
     * Record a resident confirmation for the water source's current status.
     */
    public function konfirmasi(string $id): RedirectResponse
    {
        return back()->with('status', 'Validasi warga belum terhubung ke database.');
    }
}
