@extends('admin.layouts.app', [
'activePage' => 'petugas',
])
@section('content')
<div class="min-height-200px">
   <div class="page-header">
      <div class="row">
         <div class="col-md-12 col-sm-12">
            <div class="title">
               <h4>Data petugas</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Data Input</a></li>
                  <li class="breadcrumb-item"><a href="/admin/petugas">Data petugas</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Tambah Data petugas</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
   <!-- Striped table start -->
   <div class="pd-20 card-box mb-30">
      <div class="clearfix">
         <div class="pull-left">
            <h2 class="text-primary h2"><i class="icon-copy dw dw-add-file-1"></i> Tambah Data petugas</h2>
         </div>
         <div class="pull-right">
            <a href="/admin/petugas" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
         </div>
      </div>
      <hr style="margin-top: 0px">
      <form action="/admin/petugas/create" method="POST" enctype="multipart/form-data">
         {{ csrf_field() }}
         <div class="row">
            <div class="col-md-6">
               <div class="form-group">
                  <label>Nama petugas<span class="text-danger">*</span></label>
                  <input type="text" autofocus name="name" required class="form-control" placeholder="Masukkan Nama petugas .....">
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label>Type petugas<span class="text-danger">*</span></label>
                  <select class="form-control" required name="level">
                     <option value="">-- Pilih Type petugas --</option>
                     <option value="3">Petugas</option>
                  </select>
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label>Username petugas<span class="text-danger">*</span></label>
                  <input type="text" name="username" required class="form-control" placeholder="Masukkan Username petugas .....">
               </div>
            </div>
            <div class="col-md-6">
               <div class="form-group">
                  <label>Password petugas<span class="text-danger">*</span></label>
                  <input type="text" name="password" required class="form-control" placeholder="Masukkan Password petugas ....." value="Presensi2025">
               </div>
            </div>
         </div>
         <button type="submit" class="btn btn-primary mt-1 mr-2"><span class="icon-copy ti-save"></span> Tambah Data</button>               
      </form>
   </div>
   <!-- Striped table End -->
</div>
<script>
   function formatNumber(input) {
       // Menghapus semua karakter kecuali angka
       let value = input.value.replace(/\D/g, '');
       
       // Menambahkan format pemisah ribuan
       input.value = new Intl.NumberFormat().format(value);
   }
</script>
@endsection