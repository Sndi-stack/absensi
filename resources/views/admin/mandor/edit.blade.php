@extends('admin.layouts.app', [
'activePage' => 'mandor',
])
@section('content')
<div class="min-height-200px">
   <div class="page-header">
      <div class="row">
         <div class="col-md-6 col-sm-12">
            <div class="title">
               <h4>Data mandor</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Data Input</a></li>
                  <li class="breadcrumb-item"><a href="/admin/mandor">Data mandor</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Data mandor</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
   <!-- Striped table start -->
   <div class="pd-20 card-box mb-30">
      <div class="clearfix">
         <div class="pull-left">
            <h2 class="text-primary h2"><i class="icon-copy dw dw-edit-1"></i> Edit Data mandor</h2>
         </div>
         <div class="pull-right">
            <a href="/admin/mandor" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
         </div>
      </div>
      <hr style="margin-top: 0px">
      <form action="/admin/mandor/update/{{$mandor->id}}" method="POST" enctype="multipart/form-data">
         {{ csrf_field() }}
         <div class="row">
            <div class="col-md-4">
               <div class="form-group">
                  <label>Nama mandor<span class="text-danger">*</span></label>
                  <input type="text" autofocus name="name" required class="form-control" value="{{$mandor->name}}" placeholder="Masukkan Nama mandor .....">
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Type mandor<span class="text-danger">*</span></label>
                  <select class="form-control" required name="level">
                     <option value="">-- Pilih Type mandor --</option>
                     <option value="2" @if($mandor->level == '2') selected @endif>Mentor</option>
                  </select>
               </div>
            </div>
            <div class="col-md-4">
               <div class="form-group">
                  <label>Username mandor<span class="text-danger">*</span></label>
                  <input type="text" name="username" required class="form-control" value="{{$mandor->username}}" placeholder="Masukkan Username mandor .....">
               </div>
            </div>
         </div>
         <button type="submit" class="btn btn-primary mt-1 mr-2"><span class="icon-copy ti-save"></span> Update Data</button>               
      </form>
   </div>
   <!-- Striped table End -->
</div>
@endsection