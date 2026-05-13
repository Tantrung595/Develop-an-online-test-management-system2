   @extends('User/index')
   @section('content')
    @include('timeago/timeago')      
  
{{-- phần bản đồ trên cùng --}}
     <div class="col-md-12" style="width: 100% ; height: 600px; " id="map"></div>

    <?php
      //share
      $coll = json_encode($room, true);
      echo '<div style="display: none;" id="allData" >' .$coll. '</div>'; 
    ?>

    <script type="text/javascript">
      var mapStyles = [
    {
        "featureType": "all",
        "stylers": [
            {
                "saturation": 0
            },
            {
                "hue": "#e7ecf0"
            }
        ]
    },
    {
        "featureType": "road",
        "stylers": [
            {
                "saturation": -70
            }
        ]
    },
    {
        "featureType": "transit",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "poi",
        "stylers": [
            {
                "visibility": "off"
            }
        ]
    },
    {
        "featureType": "water",
        "stylers": [
            {
                "visibility": "simplified"
            },
            {
                "saturation": -60
            }
        ]
    }
];
      function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: 10.8231, lng: 106.6297},
          zoom: 15,
          mapTypeControl:false,
          streetViewControl: false,
          styles:mapStyles
        });

        infoWindow = new google.maps.InfoWindow;

        // Try HTML5 geolocation.
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {
            var pos = {
              lat: position.coords.latitude,
              lng: position.coords.longitude
            };

            infoWindow.setPosition(pos);
            infoWindow.setContent('Bạn đang ở đây !!');
            infoWindow.open(map);
            map.setCenter(pos);
            var marker = new google.maps.Marker({
            position: pos,
            map: map,
            //draggable: true,
            center:pos,
            
            icon:'room/map/location__.png',
            title: 'Uluru (Ayers Rock)'

          });

            //tao vong trong

circle.bindTo('center', marker, 'position');
          }, function() {
            handleLocationError(true, infoWindow, map.getCenter());
          });
        } else {
          // Browser doesn't support Geolocation
          handleLocationError(false, infoWindow, map.getCenter());
        }
    var AllData = JSON.parse(document.getElementById('allData').innerHTML);//show all data
    showAllData(AllData);
    //
    
    //
 }
  function showAllData(AllData){
  
  var infoWind = new google.maps.InfoWindow;
  var url="detail/"
  Array.prototype.forEach.call(AllData, function(data){
        var content = document.createElement('div');
    var content1 = document.createElement('div');
    var strong = document.createElement('p');
    var br = document.createElement('br');
    var a = document.createElement('a');// tao the <a
    var p = document.createElement('p');
    var p1 = document.createElement('p');
    var span = document.createElement('span');
    var img = document.createElement('img');
    var br = document.createElement('br');

    var idroom = data.id;
    var urlRoom = "detail/"+idroom;
    var loaihinh= data.loai_hinh;
    var getloaihinh = "<?php  ?>";
    if (loaihinh==1)
    {
      var lh= "Nhà Trọ";

    }
    if(loaihinh==2)
    {
      var lh= "Bán Nhà";
    }
    if(loaihinh==6)
    {
      var lh= "Nhà Nghỉ";
    }
    if(loaihinh==5)
    {
      var lh= "Ở Ghép";
    }
    if(data.soluong ==0)
    {
      soluong ="Hết Phòng"
    }else{
      soluong = data.soluong;
    }
    var price="Giá"+":"+data.price+" VNĐ";
    strong.textContent = data.address;
    content.appendChild(strong);


    p.textContent=price;
    content.appendChild(p);
    p1.textContent="Mô hình : "+lh;
    content.appendChild(p1);
    span.textContent ="Số lượng phòng : "+soluong;
    span.setAttribute("style","float:right");
    p.appendChild(span);
    a.setAttribute('href',urlRoom);
    a.textContent = 'Xem chi tiết';
    a.setAttribute("style","float:right");
    p1.appendChild(a);
    img.src ='room/'+data.img;
    img.style.width='337px';
    content.appendChild(img);

      var marker = new google.maps.Marker({
      position: new google.maps.LatLng(data.lat , data.lng),
      icon:'room/map/location.png',
      //draggable: true,
      MapTypeControl:false,
      map:map
    })

      marker.addListener('click',function(){
        infoWind.setContent(content);
        infoWind.open(map,marker);
      })
  })
 }
 function handleLocationError(browserHasGeolocation, infoWindow, pos) {
        infoWindow.setPosition(pos);
        infoWindow.setContent(browserHasGeolocation ?
                              'Error: Bạn cần phải mở vị trí mới sữ dụng được chức năng này' :
                              'Error: Your browser doesn\'t support geolocation.');
        infoWindow.open(map);
      }

    
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCzlVX517mZWArHv4Dt3_JVG0aPmbSE5mE&libraries=places&callback=initMap"
        async defer></script>

{{-- phần tìm kiếm --}}

<div class="site-section site-section-sm pb-0">
      <div class="container">
        <div class="row">
          <form class="form-search col-md-12" style="margin-top: -100px;" action="search" method="get">
             {{csrf_field()}}
            <div class="row  align-items-end">
              <div class="col-md-3">
                <label for="list-types">Loại Hình</label>
                <div class="select-wrap">
                  <span class="icon icon-arrow_drop_down"></span>
                  <select name="loai_hinh" id="list-types" class="form-control d-block rounded-0">
                    <option value="">--Mọi loại hình</option>
                    @foreach($loai_hinh as$lh)
                    <option value="{{$lh->id}}">{{$lh->name}}</option>

                    @endforeach
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <label for="offer-types">Thành Phố</label>
                <div class="select-wrap">
                  <span class="icon icon-arrow_drop_down"></span>
                  <select name="city" id="city" class="form-control d-block rounded-0">
                    <option value="">--Chọn Thành Phố</option>
                    @foreach($tp as $thanhpho)
                    <option value="{{$thanhpho->id}}">{{$thanhpho->name}}</option>
                    @endforeach
                    
                    
                  </select>
                </div>
                <div style="display: none;">
                    <select  name="tp" id="tp" class="form-control d-block rounded-0">
                    <option value="">--Chọn Quận/Huyện</option>
                  </select>
                </div>
                
              </div>
              <div class="col-md-3">
                <label for="select-city">Quận Huyện</label>
                <div class="select-wrap">
                  <span class="icon icon-arrow_drop_down"></span>
                  
                  {{-- <select name="huyen" id="huyen" class="form-control d-block rounded-0">
                    @foreach($qh as $quanhuyen)
                    <option value="{{$quanhuyen->id}}">{{$quanhuyen->name}}</option>
                    @endforeach
                  </select> --}}
                  <select name="quanhuyen" id="quanhuyen" class="form-control d-block rounded-0">
                    <option value="">--Chọn Quận/Huyện</option>
                  </select>
                </div>
              </div>
              <div class="col-md-3">
                <input id="bt" type="submit" class="btn btn-success text-white btn-block rounded-0" value="Search">
              </div>
            </div>
          </form>
        </div>  
      </div>
    </div>
    @section('js')
    {{-- js bắt đầu --}}
    <script>
      $(document).ready(function(){
        $("#city").change(function(){// bắt sự kiện chọn seclect option ID city
          var Idcity = $(this).val();// lấy giá trị từ Id
          $.get("ajax/huyen/"+Idcity,function(data){
         
            $("#quanhuyen").html(data);//đổ dũ liệu về ID huyện
            });
        });
        $("#sapxep").change(function(){
          var selectchang = $(this).val();
          
            window.location="Select/"+selectchang;
          
        });
      });
    </script>

    @endsection

    @section('js1')
    <script>
      $(document).ready(function(){
        $("#city").change(function(){// bắt sự kiện chọn seclect option ID city
          var Idcity = $(this).val();// lấy giá trị từ Id
          $.get("ajax/tp/"+Idcity,function(data1){
         
            $("#tp").html(data1);//đổ dũ liệu về ID huyện
            });
        });
      });
    </script>
    
    @endsection

          {{--  --}}
          @if($room2->count()<0)
          <div class="site-section site-section-sm bg-light">
      <div class="container">
      
        <div class="row mb-5">
          <h1>Không có kết quả</h1>
        </div>
      </div>
    </div>


        
          @else

<div id="product">
<div id="" class="site-section site-section-sm pb-0">
      <div class="container">

        <div class="row">
          <div class="col-md-12">

            <div class="view-options bg-white py-3 px-3 d-md-flex align-items-center">
              
              <div class="ml-auto d-flex align-items-center">
                <div>
                  <a href="#" id="getAll" class="view-list px-3 border-right active">All</a>
                  <a title="Nổi Bật" href="hot" id="hot" class="view-list px-3 border-right"><i class="fas fa-fire"></i></a>
                  <a title="Mới" href="new" id="new" class="view-list px-3"><i class="fas fa-newspaper"></i></a>
                  
                </div>

                
              </div>
            <div class="select-wrap">
                  <span class="icon icon-arrow_drop_down"></span>
                  <select id="sapxep" class="form-control form-control-sm d-block rounded-0">
                    <option>Sắp xếp</option>
                    <option value="ASC">Giá tăng dần</option>
                    <option value="DESC">Giá giảm dần</option>
                  </select>
            </div>
            </div>
          </div>
        </div>
      </div>
    </div>
   <div class="site-section site-section-sm bg-light">
      <div class="container">
        <h3>Danh Sách Các Phòng
<?php $bodemphong = $room2->count(); ?>
<span style="font-size: 18px; float: right;">Có <span style="color: red">{{$bodemphong}}</span> kết quả trên trang này</span>
        </h3>  </br>
      @if(session('thongbao1'))
                      <div class="alert alert-success">
                        {{session('thongbao1')}}
                      </div>
          @endif
      @if(session('thongbao3'))
                      <div class="alert alert-danger">
                        {{session('thongbao3')}}
                      </div>
      @endif
        <div class="row mb-5">
          
          <?php
                  $a = Auth::user();
                  $thich = Null;
          ?>
                    @if(isset($a))
                      @foreach($a->getIduser as $value)
                        
                      @endforeach
                      
                    @endif
          @foreach($room2 as $r)

          <div class="col-md-6 col-lg-4 mb-4">
            <div class="property-entry h-100">
              <a href="detail/{{$r->id}}" class="property-thumbnail">
                <div class="offer-type-wrap">
                  @if($r->soluong == 0)
                  <span class="offer-type bg-danger">Hết Phòng</span>
                  @endif
                  @if($r->hot ==2)
                  <span class="offer-type bg-warning">Hot</span>
                  @endif

                </div>
                <input type="hidden" id="id_room" value="{{$r->id}}" name="">
                <img style="width: 100%; height: 168px;" src="room/{{$r->img}}" alt="Image" class="img-fluid">
              </a>
              {{-- <a style="background-color: pink;" href="dislike/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a> --}}

        <div class="p-4 property-body">
             @if(isset($a))
              <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                @foreach($r->like as $giatri)
                        @if(($giatri->id_user == $a->id) && ($giatri->id_room == $r->id ))
                          <a href="dislike/{{$giatri->id}}" class="property-favorite active"><span class="icon-heart-o"></span></a>
                          
                          
                        @else
                        <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                        @if($giatri->id_room <0)
                        <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                        @endif
                        @endif

                @endforeach
              @else
              <a  href="like/{{$r->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
              @endif
              

                
                
                <h2 class="property-title"><a href="detail/{{$r->id}}">{{$r->title}}</a></h2>
                <?php
                $r->price=str_replace(".","", $r->price)
                ?>
                <span class="property-location d-block mb-3"><span class="property-icon icon-room"></span> {{$r->address}}</span>
                @foreach($r->Loai_hinh as $loaihinh)
                  <span><i class="fab fa-typo3"></i>{{$loaihinh->name}}</span>
                @endforeach
                

                <strong class="property-price text-primary mb-3 d-block text-success">{{number_format($r->price)}} VNĐ 
                <?php // kiem tra bai nay co danh gia  sao hay ko . nêu chưa có thì hiển thi
                 $countRate=$r->Rate->count();
                 $rate=$r->Rate->sum('rate');
                 ?>
                 @if($countRate==0)
                 <?php 
                 $countRate=1; ?> 
                  
                  @else
                                   <i style="color: black; float: right;">{{$rate/$countRate}}&nbsp;<i style="color: yellow;" class="fas fa-star" aria-hidden="true"></i></i>
                  @endif

                   </strong>

                <ul class="property-specs-wrap mb-3 mb-lg-0">
                  <li>
                    <span class="property-specs"><i class="fas fa-home"></i></span>
                    <span class="property-specs-number">{{$r->soluong}}<sup>+</sup></span>
                    
                  </li>
                  
                  <li>
                    <span class="property-specs"><i style="font-size:15px" class="far fa-comments"></i></span>
                    <span class="property-specs-number"><?php 
                      $data = $r->comment->count();
                      
                    ?>{{$data}}+</span>
                    
                  </li>
                  <li>
                    <span class="property-specs"><i style="font-size:15px" class="icon-heart-o"></i></span>
                    <span class="property-specs-number"><?php 
                      $data = $r->like->count();
                      
                    ?>{{$data}}+</span>
                    
                  </li>
                  <li style="float: right;">
                    <span style="font-size: 10px;">Date:{{time_elapsed_string($r->created_at)}}</span>
                    
                    
                  </li>
                  <li style="float: right;">
                    <span style="" class="property-specs"><a style="font-size: 15px;" href="compress/{{$r->id}}">So Sánh</a></span>
                    <span class="property-specs-number"></span>
                  </li>
                  
                </ul>

        </div>
            </div>
          </div>
          
          @endforeach
        </div>
        @endif 
        <div style="float: right;" >
          {{$room2->links()}}
        </div>
                
      </div>
    </div>
</div>
{{-- phan cyti--}}
<div  style="background-color: #EEE ;padding:50px;" class="container">
  <div  class="row">
    <div class="col-md-6">{{-- hcm --}}
      <?php
        $hcm1 = $getCityHCM->count();
        $hcm2 = $getCityHCM->sum('price');
        $HN1 = $getCityHN->count();
        $HN2 = $getCityHN->sum('price');
        $HP1 = $getCityHP->count();
        $HP2 = $getCityHP->sum('price');
        $DN1 = $getCityDN->count();
        $DN2 = $getCityDN->sum('price');
        $CT1 = $getCityCT->count();
        $CT2 = $getCityCT->sum('price');
      ?>
      <a href="RoomTP/Ho Chi Minh"><img class="img-fluid" style="" src="User_asset/images/hcm-min.jpg"></a>
      <div style="  position: absolute ;top: 18px; left: 25px;" class="bottom-left"><b style="color: #fff">Thành PHố Hồ Chí Minh</b><p style="font-size: 13px; color: #fff;">{{$hcm1}} phòng</p></div>
      <div style=" position: absolute ;bottom: 18px; right: 25px;" class="bottom-left"><b style="color: #fff">Trung Bình : {{number_format(round($hcm2/$hcm1))}} đ/căn</b></div>
    </div>
    <div class="col-md-6">{{-- ha noi --}}
      <a href="RoomTP/Ha Noi">      <img class="img-fluid" style="" src="User_asset/images/hanoi-min.jpg"></a>
      <div style="  position: absolute ;top: 18px; left: 25px;" class="bottom-left"><b style="color: #fff">Thủ Đô hà nội</b>
        <p style="font-size: 13px; color: #fff;">{{$HN1}} phòng</p></div>
      <div style=" position: absolute ;bottom: 18px; right: 25px;" class="bottom-left"><b style="color: #fff">Trung Bình : {{number_format(round($HN2/$HN1))}} đ/căn</b></div>
    </div>
  </div>
  <div style="margin-top: 50px;" class="row">
    <div class="col-md-4">{{-- da nang --}}
      <a href="RoomTP/Da Nang">     <img class="img-fluid" style="" src="User_asset/images/danang-min.jpg"></a>
      <div style="  position: absolute ;top: 18px; left: 25px;" class="bottom-left"><b style="color: #fff">Thành phố đà nẵng</b><p style="font-size: 13px; color: #fff;">{{$DN1}} phòng</p></div>
      <div style=" position: absolute ;bottom: 18px; right: 25px;" class="bottom-left"><b style="color: #fff">Trung Bình : {{number_format(round($DN2/$DN1))}} đ/căn</b></div>
    </div>
    <div class="col-md-4">{{-- hai phong --}}
      <a href="RoomTP/Hai Phong">     <img class="img-fluid" style="" src="User_asset/images/haiphong-min.jpeg"></a>
      <div style="  position: absolute ;top: 18px; left: 25px;" class="bottom-left"><b style="color: #fff">Thành phố Hải Phòng</b><p style="font-size: 13px; color: #fff;">{{$HP1}} phòng</p></div>
      <div style=" position: absolute ;bottom: 18px; right: 25px;" class="bottom-left"><b style="color: #fff">Trung Bình : {{number_format(round($HP2/$HP1))}} đ/căn</b></div>
    </div>
    <div class="col-md-4">{{-- can tho --}}
      <a href="RoomTP/Can Tho">     <img class="img-fluid" style="" src="User_asset/images/cantho-min.jpg"></a>
      <div style="  position: absolute ;top: 18px; left: 25px;" class="bottom-left"><b style="color: #fff">Thành phố Cần Thơ</b><p style="font-size: 13px; color: #fff;">{{$CT1}}</p></div>
      <div style=" position: absolute ;bottom: 18px; right: 25px;" class="bottom-left"><b style="color: #fff">Trung Bình : {{number_format(round($CT2/$CT1))}} đ/căn</b></div>
    </div>
  </div>
</div>
{{-- phan gioi thieu  --}}
<div class="site-section">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-md-7 text-center">
            <div class="site-section-title">
              <h2>TẠI SAO BẠN CHỌN CHÚNG TÔI ?? </h2>
            </div>
            <p>Bạn không biết tìm nhà trọ ở đâu ? <br> Bạn sợ tìm nhà trọ không ưng ý và tốn thơi gian ? <br>Và chúng tôi sẽ bạn với những vấn đề trên. Chúng tôi cung cấp cho bạn những nơi cho thuê nhà để ở trên mọi vùng miền Việt Nam<br></p>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 col-lg-4">
            <a  href="#" class="service text-center">
              <span style="font-size: 60px;" class="fas fa-bolt"></span>
              
              <p>Nhanh chóng và tiện lợi không tốn nhiều thời gian</p>
            </a>
          </div>
          <div class="col-md-6 col-lg-4">
            <a href="#" class="service text-center">
              <span class="icon fas fa-broadcast-tower"></span>

              <p>Có mặt tại 63 tỉnh thành và 713 quận huyện trên toàn quốc</p>

            </a>
          </div>
          <div class="col-md-6 col-lg-4">
            <a href="#" class="service text-center">
              <span class="icon fas fa-building"></span>

              <p>Với nhiều mô hình cho thuê khác nhau</p>

            </a>
          </div>
        </div>
      </div>
    </div>
    @endsection
{{--     @section('js3')
    <script>
      $(document).ready(function(){
        $("#hot").click(function(){
          $.get("{{ URL::to('ajax/Hot')}}",function(data){
            $('#product').emty().html(data);
          });
        });
      });
    </script>
    @endsection --}}