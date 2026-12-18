<?php

namespace App\Http\Controllers;

use App\Models\WaterSource;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Show the quick water condition report form.
     */
    public function create(Request $request): View
    {
        return view('laporan.create', [
            'sources'  => WaterSource::orderBy('name')->get(['id', 'name', 'dusun']),
            'selected' => (int) $request->query('sumber'),
        ]);
    }

    /**
     * Store a newly submitted water condition report.
     */
    public function store(Request $request): RedirectResponse
    {
        return redirect()
            ->route('home')
            ->with('status', 'Pengiriman laporan belum terhubung ke database.');
    }
}
