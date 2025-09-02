<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Auth;

class MandorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    public function read(){
        $mandor = DB::table('users')
        ->where('level',['2'])
        ->orderBy('id','DESC')
        ->get();

        return view('admin.mandor.index',['mandor'=>$mandor]);
    }

    public function add(){
        return view('admin.mandor.tambah');
    }

    public function create(Request $request){
        DB::table('users')->insert([  
            'name' => $request->name,
            'password' => bcrypt($request->password),
            'username' => $request->username,
            'level' => $request->level
        ]);

        return redirect('/admin/mandor')->with("success","Data Berhasil Ditambah !");
    }

    public function edit($id){
        $mandor= DB::table('users')->where('id',$id)->first();

        return view('admin.mandor.edit',['mandor'=>$mandor]);
    }

    public function update(Request $request, $id) {
        DB::table('users')  
            ->where('id', $id)
            ->update([
            'name' => $request->name,
            'username' => $request->username,
            'level' => $request->level
        ]);

        return redirect('/admin/mandor')->with("success","Data Berhasil Diupdate !");
    }

    public function delete($id)
    {
        DB::table('users')->where('id',$id)->delete();

        return redirect('/admin/mandor')->with("success","Data Berhasil Dihapus !");
    }

    public function reset($id){
        DB::table('users')  
            ->where('id', $id)
            ->update([
            'password' => bcrypt('Presensi2025')]);

        return redirect('/admin/mandor')->with("success","Password Berhasil Direset ! | Password Default : Presensi2025");
    }
}
