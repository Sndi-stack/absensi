<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mandor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MandorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function read()
    {
        $mandor = Mandor::orderBy('id', 'DESC')->get();

        return view('admin.mandor.index', ['mandor' => $mandor]);
    }

    public function add()
    {
        return view('admin.mandor.tambah');
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no-hp' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('mandor', 'public');
        }

        Mandor::create([
            'nama' => $validated['nama'],
            'no-hp' => $validated['no-hp'],
            'foto' => $fotoPath,
        ]);

        return redirect('/admin/mandor')->with('success', 'Data Berhasil Ditambah !');
    }

    public function edit($id)
    {
        $mandor = Mandor::findOrFail($id);

        return view('admin.mandor.edit', ['mandor' => $mandor]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no-hp' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $mandor = Mandor::findOrFail($id);

        $fotoPath = $mandor->foto ?? null;
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($mandor->foto) {
                Storage::disk('public')->delete($mandor->foto);
            }
            $fotoPath = $request->file('foto')->store('mandor', 'public');
        }

        $mandor->update([
            'nama' => $validated['nama'],
            'no-hp' => $validated['no-hp'],
            'foto' => $fotoPath,
        ]);

        return redirect('/admin/mandor')->with('success', 'Data Berhasil Diupdate !');
    }

    public function delete($id)
    {
        $mandor = Mandor::findOrFail($id);
        
        // Hapus foto jika ada
        if ($mandor->foto) {
            Storage::disk('public')->delete($mandor->foto);
        }
        
        $mandor->delete();

        return redirect('/admin/mandor')->with('success', 'Data Berhasil Dihapus !');
    }
}
