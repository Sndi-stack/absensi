<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Auth;

class PetugasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function read(){
        $petugas = DB::table('petugas')->orderBy('id','DESC')->get();

        return view('admin.petugas.index',['petugas'=>$petugas]);
    }

    public function add(){
        return view('admin.petugas.tambah');
    }

    public function create(Request $request){
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no-hp' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('petugas', 'public');
        }

        DB::table('petugas')->insert([
            'nama' => $validated['nama'],
            'no-hp' => $validated['no-hp'],
            'foto' => $fotoPath,
        ]);

        return redirect('/admin/petugas')->with("success","Data Berhasil Ditambah !");
    }

    public function edit($id){
        $petugas = DB::table('petugas')->where('id',$id)->first();

        return view('admin.petugas.edit',['petugas'=>$petugas]);
    }

    public function update(Request $request, $id) {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no-hp' => 'required|string',
            'foto' => 'nullable|image|max:2048',
        ]);

        $petugas = DB::table('petugas')->where('id', $id)->first();

        $fotoPath = $petugas->foto ?? null;
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($petugas->foto) {
                Storage::disk('public')->delete($petugas->foto);
            }
            $fotoPath = $request->file('foto')->store('petugas', 'public');
        }

        DB::table('petugas')
            ->where('id', $id)
            ->update([
                'nama' => $validated['nama'],
                'no-hp' => $validated['no-hp'],
                'foto' => $fotoPath,
            ]);

        return redirect('/admin/petugas')->with("success","Data Berhasil Diupdate !");
    }

    public function delete($id)
    {
        $petugas = DB::table('petugas')->where('id',$id)->first();
        
        // Hapus foto jika ada
        if ($petugas->foto) {
            Storage::disk('public')->delete($petugas->foto);
        }
        
        DB::table('petugas')->where('id',$id)->delete();

        return redirect('/admin/petugas')->with("success","Data Berhasil Dihapus !");
    }
}
