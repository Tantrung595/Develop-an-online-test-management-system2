        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
<script>
function format_curency(a) {
    a.value = a.value.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
}
</script>
<div class="container">
  <div class="row">
    <div class="col-md-12">
        <h1 style="text-align: center;">Đăng Tin</h1>
        
                  @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        
                         @foreach($errors->all() as $er)
                        {{$er}}<br>
                        @endforeach 
                      </div>
                    
                  @endif
                  @if(session('thongbao'))
                      <div class="alert alert-success">
                        {{session('thongbao')}}
                      </div>
                  @endif

                 

<input style="width: 100%" id="searchMapInput" class="col-md-12" name="addresss" type="text" placeholder="Nhập Địa Chỉ Cho Thuê">

<ul id="geoData">

</ul>
    <div class="col-md-12" style="height: 500px" id="map"></div>
    <script>
      var map;
      function initMap() {
        
        var input = document.getElementById('searchMapInput');
        var autocomplete = new google.maps.places.Autocomplete(input);
        autocomplete.addListener('place_changed', function() {

        var place = autocomplete.getPlace();

        document.getElementById('location-snap1').value = place.formatted_address;
        document.getElementById('location-snap').innerHTML = place.formatted_address;
        document.getElementById('lat').value = place.geometry.location.lat();
        document.getElementById('lng').value = place.geometry.location.lng();
        document.getElementById('lat-span').innerHTML = place.geometry.location.lat();
        document.getElementById('lon-span').innerHTML = place.geometry.location.lng();
        var lat =place.geometry.location.lat();
        var lng = place.geometry.location.lng();
        var uluru = {lat: lat, lng: lng};
        var map = new google.maps.Map(
      document.getElementById('map'), {zoom: 15, center: uluru});
  // The marker, positioned at Uluru
  var marker = new google.maps.Marker({position: uluru, map: map});
        
    });

        map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: 10.8231, lng: 106.6297},
          zoom: 15
        });

}
    </script>
    <form class="form-horizontal" action="post1" method="post" enctype="multipart/form-data"﻿>

              <input type="hidden" name="_token" value="{{csrf_token()}}"/>
              <ul id="geoData">

                

              <span id="lat-span"></span></li>

              <span id="lon-span"></span></li>

              </ul>
              <div class="row form-group">
                <div class="col-md-6 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Tiêu Đề</label>
                  <input type="text" id="fullname" class="form-control" name="title" placeholder="Tiêu đề bài viết">
                </div>
                <div class="col-md-6 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Loại Nhà Cho Thuê</label>
                  <select name="loai_hinh" id="offer-types" class="form-control d-block rounded-0">
                    @foreach($loai_hinh as $lh)
                    <option value="{{$lh->id}}">{{$lh->name}}</option>
                    @endforeach
                    
                  </select>
                </div>
              </div>
              

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="font-weight-bold" for="email">Giá Phòng / tháng</label>
                  <input onChange="format_curency(this);" type="text"name="price" id="price" class="form-control" placeholder="Nhập Giá Phòng (số)">
                  <input style="display: none;" type="text" name="idUser" value=" {{Auth::user()->id}}">
                </div>
              </div>
              <div class="row form-group">
                

                <div class="col-md-6">
                  <label class="font-weight-bold" for="email">Số Lượng Phòng</label>
                  <input  type="number" name="sl" id="price" class="form-control" value="1">
                  
                </div>
                <div class="col-md-6">
                  <label class="font-weight-bold" for="email">Diện tích</label>
                  <input  type="number" name="arena" id="price" class="form-control" value="1">
                  
                </div>
              </div>
              
              
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  
                  <input type="text" id="location-snap1" class="form-control" name="Address1" placeholder="" style="display: none">
                  <input type="text" id="lat" class="form-control" name="lat" placeholder="" style="display: none">
                  <input type="text" id="lng" class="form-control" name="lng" placeholder="" style="display: none">
                  <li>Địa Chỉ: <span id="location-snap"></span></li>
                </div>
              </div>

              <div class="row form-group">
                
              </div>
              

              <div class="row form-group">
                <div class="col-md-12">
                  <label class="font-weight-bold" for="message">Mô Tả</label> 
                  <textarea type="text"  name="info" id="message" cols="30" rows="5" class="form-control" placeholder="Gần chợ , trường học,..."></textarea>
                  
                </div>
              </div>
              <div class="row form-group">
                  <div class="col-md-12">
                  <label class="font-weight-bold" for="email">Hình Ảnh</label>
                  <input type="file" name="hinh" id="" class="form-control" placeholder="">
                </div>
              </div>
              <div class="row form-group">
              <div class="col-md-12">
                  <label class="font-weight-bold" for="email">Tiện Nghi</label>
                                    <label class="checkbox-inline"><input name="checkbox[]" type="checkbox" value="Có Wifi,"> Có Wifi</label>
                                    <label class="checkbox-inline"><input name="checkbox[]" type="checkbox" value="Có Bếp,"> Có Bếp</label>
                                    <label class="checkbox-inline"><input name="checkbox[]" type="checkbox" value="An ninh Trật tự,"> An ninh Trật tự</label>
                                    <label class="checkbox-inline"><input name="checkbox[]" type="checkbox" value="Có gác,"> Có gác</label>
                                    <label class="checkbox-inline"><input name="checkbox[]" type="checkbox" value="Giờ tự do,"> Giờ tự do</label>
                                    <label class="checkbox-inline"><input name="checkbox[]" type="checkbox" value="Có chổ để xe,"> Có chổ để xe</label>
                                    
                  

                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  <input style="float: right;" type="submit" value="Đăng Tin" class="btn btn-success">
                  <a href="Home"><u>Quay lại</u></a>
                </div>
              </div>
            </form>
    <script src="https://maps.googleapis.com/maps/api/js?key={{-- AIzaSyCzlVX517mZWArHv4Dt3_JVG0aPmbSE5mE --}}AIzaSyBptaDKT_ntSoNEytCnSang5JenaNAj_Us&libraries=places&callback=initMap"
        async defer></script>
    </div>
    
  </div>
</div>