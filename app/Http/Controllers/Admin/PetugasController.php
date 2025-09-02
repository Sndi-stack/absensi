<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;

class PetugasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function read(){
        $petugas = DB::table('users')
        ->where('level','3')
        ->orderBy('id','DESC')
        ->get();

        return view('admin.petugas.index',['petugas'=>$petugas]);
    }

    public function add(){
        return view('admin.petugas.tambah');
    }

    public function create(Request $request){
        DB::table('users')->insert([  
            'name' => $request->name,
            'password' => bcrypt($request->password),
            'username' => $request->username,
            'level' => $request->level
        ]);

        return redirect('/admin/petugas')->with("success","Data Berhasil Ditambah !");
    }

    public function edit($id){
        $petugas= DB::table('users')->where('id',$id)->first();

        return view('admin.petugas.edit',['petugas'=>$petugas]);
    }

    public function update(Request $request, $id) {
        DB::table('users')  
            ->where('id', $id)
            ->update([
            'name' => $request->name,
            'username' => $request->username,
            'level' => $request->level
        ]);

        return redirect('/admin/petugas')->with("success","Data Berhasil Diupdate !");
    }

    public function delete($id)
    {
        DB::table('users')->where('id',$id)->delete();

        return redirect('/admin/petugas')->with("success","Data Berhasil Dihapus !");
    }

    public function reset($id){
        DB::table('users')  
            ->where('id', $id)
            ->update([
            'password' => bcrypt('Presensi2025')]);

        return redirect('/admin/petugas')->with("success","Password Berhasil Direset ! | Password Default : Presensi2025");
    }
}
