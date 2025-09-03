<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function read()
    {
        $jadwal = DB::table('jadwal as j')
            ->leftJoin('lokasi as l', 'l.id', '=', 'j.lokasi_id')
            ->leftJoin('petugas as p', 'p.id', '=', 'j.petugas_id')
            ->leftJoin('mandor as m', 'm.id', '=', 'j.mandor_id')
            ->orderBy('j.id', 'DESC')
            ->select('j.*', 'l.nama as lokasi_nama', 'p.nama as petugas_nama', 'm.nama as mandor_nama')
            ->get();

        return view('admin.jadwal.index', ['jadwal' => $jadwal]);
    }

    public function add()
    {
        $lokasi = DB::table('lokasi')->orderBy('nama')->get();
        $petugas = DB::table('petugas')->orderBy('nama')->get();
        $mandor = DB::table('mandor')->orderBy('nama')->get();

        return view('admin.jadwal.tambah', [
            'lokasi' => $lokasi,
            'petugas' => $petugas,
            'mandor' => $mandor,
        ]);
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'hari' => 'required|string|max:20',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'lokasi_id' => 'required|integer',
            'petugas_id' => 'required|integer',
            'mandor_id' => 'required|integer',
        ]);

        DB::table('jadwal')->insert($validated);

        return redirect('/admin/jadwal')->with('success', 'Data Berhasil Ditambah !');
    }

    public function edit($id)
    {
        $data = DB::table('jadwal')->where('id', $id)->first();
        $lokasi = DB::table('lokasi')->orderBy('nama')->get();
        $petugas = DB::table('petugas')->orderBy('nama')->get();
        $mandor = DB::table('mandor')->orderBy('nama')->get();

        return view('admin.jadwal.edit', [
            'jadwal' => $data,
            'lokasi' => $lokasi,
            'petugas' => $petugas,
            'mandor' => $mandor,
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'hari' => 'required|string|max:20',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'lokasi_id' => 'required|integer',
            'petugas_id' => 'required|integer',
            'mandor_id' => 'required|integer',
        ]);

        DB::table('jadwal')->where('id', $id)->update($validated);

        return redirect('/admin/jadwal')->with('success', 'Data Berhasil Diupdate !');
    }

    public function delete($id)
    {
        DB::table('jadwal')->where('id', $id)->delete();

        return redirect('/admin/jadwal')->with('success', 'Data Berhasil Dihapus !');
    }
}
