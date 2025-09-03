<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LokasiController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function read()
    {
        $lokasi = DB::table('lokasi')->orderBy('id', 'DESC')->get();

        return view('admin.lokasi.index', ['lokasi' => $lokasi]);
    }

    public function add()
    {
        return view('admin.lokasi.tambah');
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'koordinat' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('lokasi', 'public');
        }

        DB::table('lokasi')->insert([
            'nama' => $validated['nama'],
            'alamat' => $validated['alamat'],
            'koordinat' => $validated['koordinat'],
            'foto' => $fotoPath,
        ]);

        return redirect('/admin/lokasi')->with('success', 'Data Berhasil Ditambah !');
    }

    public function edit($id)
    {
        $lokasi = DB::table('lokasi')->where('id', $id)->first();

        return view('admin.lokasi.edit', ['lokasi' => $lokasi]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'koordinat' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $lokasi = DB::table('lokasi')->where('id', $id)->first();

        $fotoPath = $lokasi->foto ?? null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('lokasi', 'public');
        }

        DB::table('lokasi')
            ->where('id', $id)
            ->update([
                'nama' => $validated['nama'],
                'alamat' => $validated['alamat'],
                'koordinat' => $validated['koordinat'],
                'foto' => $fotoPath,
            ]);

        return redirect('/admin/lokasi')->with('success', 'Data Berhasil Diupdate !');
    }

    public function delete($id)
    {
        DB::table('lokasi')->where('id', $id)->delete();

        return redirect('/admin/lokasi')->with('success', 'Data Berhasil Dihapus !');
    }
}
