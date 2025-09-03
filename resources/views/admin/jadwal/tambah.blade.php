@extends('admin.layouts.app', [
'activePage' => 'jadwal',
])
@section('content')
<div class="min-height-200px">
   <div class="page-header">
      <div class="row">
         <div class="col-md-12 col-sm-12">
            <div class="title">
               <h4>Data Jadwal</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Data Input</a></li>
                  <li class="breadcrumb-item"><a href="/admin/jadwal">Data Jadwal</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Tambah Data Jadwal</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
   <div class="pd-20 card-box mb-30">
      <div class="clearfix">
         <div class="pull-left">
            <h2 class="text-primary h2"><i class="icon-copy dw dw-add-file-1"></i> Tambah Data Jadwal</h2>
         </div>
         <div class="pull-right">
            <a href="/admin/jadwal" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
         </div>
      </div>
      <hr style="margin-top: 0px">
      <form action="/admin/jadwal/create" method="POST">
         {{ csrf_field() }}
         <div class="row">
            <div class="col-md-4">
               <div class="form-group">
                  <label>Hari<span class="text-danger">*</span></label>
                  <select class="form-control" name="hari" required>
                     <option value="">-- Pilih Hari --</option>
                     <option>Senin</option>
                     <option>Selasa</option>
                     <option>Rabu</option>
                     <option>Kamis</option>
                     <option>Jumat</option>
                     <option>Sabtu</option>
                     <option>Minggu</option>
                  </select>
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Jam Mulai<span class="text-danger">*</span></label>
                  <input type="time" name="jam_mulai" required class="form-control">
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Jam Keluar<span class="text-danger">*</span></label>
                  <input type="time" name="jam_keluar" required class="form-control">
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Lokasi<span class="text-danger">*</span></label>
                  <select class="form-control" name="lokasi_id" required>
                     <option value="">-- Pilih Lokasi --</option>
                     @foreach($lokasi as $l)
                        <option value="{{$l->id}}">{{$l->nama}}</option>
                     @endforeach
                  </select>
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Petugas<span class="text-danger">*</span></label>
                  <select class="form-control" name="petugas_id" required>
                     <option value="">-- Pilih Petugas --</option>
                     @foreach($petugas as $p)
                        <option value="{{$p->id}}">{{$p->nama}}</option>
                     @endforeach
                  </select>
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Mandor<span class="text-danger">*</span></label>
                  <select class="form-control" name="mandor_id" required>
                     <option value="">-- Pilih Mandor --</option>
                     @foreach($mandor as $m)
                        <option value="{{$m->id}}">{{$m->nama}}</option>
                     @endforeach
                  </select>
               </div>
            </div>
         </div>
         <button type="submit" class="btn btn-primary mt-1 mr-2"><span class="icon-copy ti-save"></span> Tambah Data</button>
      </form>
   </div>
</div>
@endsection
