<?php

namespace App\Http\Controllers;

use App\Models\Daftar;
use Illuminate\Http\Request;

class DaftarController extends Controller
{
    public function daftar()
    {
        $daftar = Daftar::all();
        return view('belajar.daftar', compact('daftar'));
    }

    public function daftarCreate(Request $request)
    {
        Daftar::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('daftar.index');
    }
}
