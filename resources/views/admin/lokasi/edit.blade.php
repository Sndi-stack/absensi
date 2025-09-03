@extends('admin.layouts.app', [
'activePage' => 'lokasi',
])
@section('content')
<div class="min-height-200px">
   <div class="page-header">
      <div class="row">
         <div class="col-md-6 col-sm-12">
            <div class="title">
               <h4>Data Lokasi</h4>
            </div>
            <nav aria-label="breadcrumb" role="navigation">
               <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="#">Data Master</a></li>
                  <li class="breadcrumb-item"><a href="/admin/lokasi">Data Lokasi</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Edit Data Lokasi</li>
               </ol>
            </nav>
         </div>
      </div>
   </div>
   <!-- Striped table start -->
   <div class="pd-20 card-box mb-30">
      <div class="clearfix">
         <div class="pull-left">
            <h2 class="text-primary h2"><i class="icon-copy dw dw-edit-1"></i> Edit Data Lokasi</h2>
         </div>
         <div class="pull-right">
            <a href="/admin/lokasi" class="btn btn-primary btn-sm"><i class="fa fa-arrow-left"></i> Back</a>
         </div>
      </div>
      <hr style="margin-top: 0px">
      <form action="/admin/lokasi/update/{{$lokasi->id}}" method="POST" enctype="multipart/form-data">
         {{ csrf_field() }}
         <div class="form-group">
            <label>Nama<span class="text-danger">*</span></label>
            <input type="text" autofocus name="nama" required class="form-control" value="{{$lokasi->nama}}" placeholder="Masukkan Nama Lokasi .....">     
         </div>
         <div class="form-group">
            <label>Alamat<span class="text-danger">*</span></label>
            <input type="text" name="alamat" required class="form-control" value="{{$lokasi->alamat}}" placeholder="Masukkan Alamat .....">
         </div>
         <div class="form-group">
            <label>Koordinat<span class="text-danger">*</span></label>
            <div id="map-edit" style="height: 320px; border-radius: 6px; overflow: hidden;"></div>
            <input type="hidden" name="koordinat" id="koordinat-edit" required value="{{$lokasi->koordinat}}">
         </div>
         <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" accept="image/*" class="form-control">
            @if(!empty($lokasi->foto))
            <div class="mt-2">
               <img src="{{ asset('storage/' . $lokasi->foto) }}" alt="foto" style="height:60px;object-fit:cover;">
            </div>
            @endif
         </div>
         <button type="submit" class="btn btn-primary mt-1 mr-2"><span class="icon-copy ti-save"></span> Update Data</button>               
      </form>
   </div>
   <!-- Striped table End -->
</div>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
   (function(){
      var initial = "{{$lokasi->koordinat}}";
      var parts = (initial || '').split(',');
      var lat = parseFloat((parts[0] || '').trim());
      var lng = parseFloat((parts[1] || '').trim());
      if(isNaN(lat) || isNaN(lng)){
         lat = -6.200000; lng = 106.816666;
      }

      var map = L.map('map-edit').setView([lat, lng], 13);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
         maxZoom: 19,
         attribution: '&copy; OpenStreetMap'
      }).addTo(map);

      var marker = L.marker([lat, lng]).addTo(map);
      function setMarker(latlng){
         if(marker){ map.removeLayer(marker); }
         marker = L.marker(latlng).addTo(map);
         document.getElementById('koordinat-edit').value = latlng.lat.toFixed(6) + ', ' + latlng.lng.toFixed(6);
      }

      map.on('click', function(e){
         setMarker(e.latlng);
      });
   })();
</script>
@endsection