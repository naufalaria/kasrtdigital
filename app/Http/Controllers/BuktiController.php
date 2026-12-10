<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BuktiController extends Controller
{
    public function show(Request $request): View
    {
        $validated = $request->validate([
            'path' => ['required', 'string', 'max:255'],
        ]);

        $path = $validated['path'];
        $isAllowedPath = preg_match('#^(bukti-transfer|bukti-donasi|nota-pengeluaran)/[A-Za-z0-9][A-Za-z0-9._-]*$#D', $path) === 1;

        abort_unless($isAllowedPath && Storage::disk('public')->exists($path), 404);
        abort_unless(str_starts_with(Storage::disk('public')->mimeType($path) ?? '', 'image/'), 404);

        return view('bukti.show', [
            'imageUrl' => Storage::disk('public')->url($path),
        ]);
    }
}
