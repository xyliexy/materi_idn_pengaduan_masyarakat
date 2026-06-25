<?php

namespace App\Http\Controllers;

use App\Models\Taneman;
use Illuminate\Http\Request;

class TanemanController extends Controller
{
    public function taneman()
    {
        $tanaman = Taneman::all();
        return view('belajar.taneman', compact('tanaman'));
    }

    public function tanemanNewTable(Request $request)
    {
        Taneman::create([
            'nama_tanaman' => $request->nama_tanaman,
            'warna' => $request->warna,
            'harga' => $request->harga
        ]);

        return redirect()->route('akses.taneman');
    }
}
