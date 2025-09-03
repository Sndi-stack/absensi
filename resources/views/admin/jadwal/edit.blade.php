@extends('admin.layouts.app', [
'activePage' => 'jadwal',
])
@section('content')
<div class="min-height-200px">
   <div class="page-header">
      <div class="row">
         <div class="col-md-6 col-sm-12">
            <div class="title">
               <h4>Data Jadwal</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Data Input</a></li>
                  <li class="breadcrumb-item"><a href="/admin/jadwal">Data Jadwal</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Data Jadwal</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
   <div class="pd-20 card-box mb-30">
      <div class="clearfix">
         <div class="pull-left">
            <h2 class="text-primary h2"><i class="icon-copy dw dw-edit-1"></i> Edit Data Jadwal</h2>
         </div>
         <div class="pull-right">
            <a href="/admin/jadwal" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
         </div>
      </div>
      <hr style="margin-top: 0px">
      <form action="/admin/jadwal/update/{{$jadwal->id}}" method="POST">
         {{ csrf_field() }}
         <div class="row">
            <div class="col-md-4">
               <div class="form-group">
                  <label>Hari<span class="text-danger">*</span></label>
                  <select class="form-control" name="hari" required>
                     <option value="">-- Pilih Hari --</option>
                     @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)
                        <option value="{{$h}}" @if($jadwal->hari==$h) selected @endif>{{$h}}</option>
                     @endforeach
                  </select>
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Jam Mulai<span class="text-danger">*</span></label>
                  <input type="time" name="jam_mulai" required class="form-control" value="{{$jadwal->jam_mulai}}">
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Jam Keluar<span class="text-danger">*</span></label>
                  <input type="time" name="jam_keluar" required class="form-control" value="{{$jadwal->jam_keluar}}">
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Lokasi<span class="text-danger">*</span></label>
                  <select class="form-control" name="lokasi_id" required>
                     <option value="">-- Pilih Lokasi --</option>
                     @foreach($lokasi as $l)
                        <option value="{{$l->id}}" @if($jadwal->lokasi_id==$l->id) selected @endif>{{$l->nama}}</option>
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
                        <option value="{{$p->id}}" @if($jadwal->petugas_id==$p->id) selected @endif>{{$p->nama}}</option>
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
                        <option value="{{$m->id}}" @if($jadwal->mandor_id==$m->id) selected @endif>{{$m->nama}}</option>
                     @endforeach
                  </select>
               </div>
            </div>
         </div>
         <button type="submit" class="btn btn-primary mt-1 mr-2"><span class="icon-copy ti-save"></span> Update Data</button>
      </form>
   </div>
</div>
@endsection
