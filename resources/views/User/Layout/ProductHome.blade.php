@extends('User/index')
@section('content')
@include('timeago/timeago')
<style type="text/css">
#a{
  padding-right: 50px;
}
</style>
{{-- phần bản đồ trên cùng --}}
     <div class="col-md-12" style="width: 100% ; height: 500px; " id="map"></div>

    <?php
      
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
            animation: google.maps.Animation.BOUNCE,
            //draggable: true,
            center:pos,
            
            icon:'room/map/location__.png',
            title: 'Uluru (Ayers Rock)'

          });

            //tao vong trong
              // var cityCircle = new google.maps.Circle({
              //             strokeColor: '#FF0000',
              //             strokeOpacity: 0.8,
              //             strokeWeight: 2,
              //             fillColor: '#FF0000',
              //             fillOpacity: 0.35,
              //             map: map,
              //             center: pos,
              //             radius: 500
              //           });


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
    
    var getloaihinh = "<?php  ?>";
    var lh="";
    data.loai_hinh.forEach(function(valueLH){
     lh= valueLH.name;
    });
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
    img.style.height='100%';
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
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBaqnDUwWOKCUQ8z6YOlNxhN_uGEhtlL8U&libraries=places&callback=initMap"
        async defer></script>

{{--  kiểm tra like --}}
@if(Auth::check())
<input type="hidden" id="id_user" name="" value="{{Auth::user()->id}}">
@else
<input type="hidden" id="id_user" name="" value="-1">
@endif
{{-- end kiểm tra like --}}
{{-- phần tìm kiếm --}}
<div class="site-section site-section-sm pb-0">
      <div class="container">
        <div class="row">
          <form class="form-search col-md-12" style="margin-top: -100px;" action="search" method="get">
            <input type="hidden" name="_token" id="token" value="{{ csrf_token() }}">
            <div class="row  align-items-end">
              <div class="col-md-3">
                <label for="list-types">Loại Hình</label>
                <div class="select-wrap">
                  <span class="icon icon-arrow_drop_down"></span>
                  <select id="loai_hinhSearch" name="loai_hinh" id="list-types" class="form-control d-block rounded-0">
                    <option value="0">--Mọi loại hình</option>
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
                <input id="bt" class="btn btn-success text-white btn-block rounded-0" value="Search">
              </div>
            </div>
          </form>
        </div>  
      </div>
    </div>
    @section('js')
    {{-- js bắt đầu --}}
<script type="text/javascript">
  $('#bt').click(function(){
    // var lh = $('#loai_hinhSearch').val();
    // var tp = $('#cyti').val();
    // var qh =  $('#tp').val();
    var lh = document.getElementById('loai_hinhSearch').value;
    console.log(lh);
    var tp = $("#city option:selected").text();
    var qh = $("#quanhuyen option:selected").text();
    
    $.get('search1/'+lh+'/'+tp+'/'+qh+'',function(request){
      console.log(request);
          if(request.data.length == 0)
          {
            $('#RoomBody').empty();
            $('#RoomBody').text('Không có kết quả nào');
          }else
          {
          $('#loadmore1').empty();
          $('#RoomBody').empty();
          LoopDataRoomHome(request);
          }

    });
  });
</script>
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
//
         $.get("loaihinh/{{$lh1}}",function(request){
          $('#RoomBody').empty();
          LoopDataRoomHome(request);
      });
       });
      var demclick = 0;
      //click hot va new
function GetRoomByHN(value)
{
  $.get("Home/GetRoomByHN/"+value+"",function(request){
    console.log(request);
    $('#RoomBody').empty();
    $('#LoadMore').attr("onclick","LoadMore1('asc')");
    LoopDataRoomHome(request);
  });
}
function LoadMore1(oderby)// truyền vào sắp xếp
{
  demclick++;
  var skip = demclick*12;
  var url = 'Home/GetRoomByHN/Hot/'+skip+'';
  console.log(oderby);
  $.get(url,function(request){
    console.log(request);
    LoopDataRoomHome(request);
  });
}
      //end
      function formatNumber(num) {
        return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
      }
      function LoadMore()
      {
        demclick++;
        var skip = demclick*12;
        console.log(window.location.href);
        console.log(demclick);
        var url = window.location.href+'/'+skip;
        $.get(url,function(value){
LoopDataRoomHome(value);
        });
        // var skip
      }
      function LikeRoom(value)
      {
      
        var id =$(value).data('room');
        var idroom =$(value).data('idroom');
        $.get("like/"+id+"",function(request)
        {
          if (request.code ==1) 
          {
            console.log(request);
$('#1countlike_'+idroom).text(request.countlike);
            $('#Like_'+idroom).addClass('active');
            $('#Like_'+idroom).attr('onclick','DiskLikeRoom(this)');
          }else
          {
            window.location.href="User/sign_in";
          }
        });
        
      }
      function DiskLikeRoom(value)
      {
        var id =$(value).data('room');
        var idroom = $(value).data('idroom');//Like_
        $.get("dislike/"+idroom+"",function(request)
        {
          if(request.code == 1)
          {
          console.log(request);
          $('#1countlike_'+idroom).text(request.countlike);
            $('#Like_'+idroom).removeClass('active');
            $('#Like_'+idroom).attr('onclick','LikeRoom(this)');
          }

        });
      }    
      function LoopDataRoomHome(request)
      {
        if(request.data.length == 0)
        {
          $('#loadmore1').empty();
        }

            request.data.forEach(function(value){
             //console.log(value);

              var countKtcomment = 0;
              //console.log(countKtcomment);
              value.comment.forEach(function(valuee){
                  countKtcomment = valuee.kt_comment.length;
              });
              console.log(countKtcomment);
              // value.comment.kt_comment.forEach(function(valuecomment){
              //     var countKtcomment = valuecomment.length;
              //      console.log(valuecomment.id);
              // });
              // var countKtComment = value.comment.kt_comment.length;
              var countCmt = value.comment.length + countKtcomment;
              var countlike = value.like.length;              
              
var app ='<div class="col-md-6 col-lg-4 mb-4">'+
            '<div class="property-entry h-100">'
              +'<a href="detail/'+value.id+'" class="property-thumbnail">'
                +'<div class="offer-type-wrap">'
                  +checkSL(value.soluong)
                  +CheckHot(value.hot)
                +'</div>'
                +'<img src="room/'+value.img+'" alt="Image" style="height: 218px" class="img-fluid">'
              +'</a>'
              +'<div class="p-4 property-body">'
                +CheckLike(value.like,value.id)//property-favorite active
                +'<h2 class="property-title"><a href="detail/'+value.id+'">'+value.title+'</a></h2>'
                +'<span class="property-location d-block mb-3"><span class="property-icon icon-room"></span>'+value.address+'</span>'
                +'<p class="property-location d-block mb-3">'+loaihinh(value.loai_hinh)+'</p>'
                +'<strong class="property-price text-primary mb-3 d-block text-success">'+formatNumber(value.price)+' VNĐ</strong>'
                +'<ul class="property-specs-wrap mb-3 mb-lg-0">'
                  +'<li>'
                    +'<span id="a" class="property-specs"><i class="fas fa-home fa-3x"></i></span>&nbsp;'
                    +'<span id="a" class="property-specs-number">'+value.soluong+'</sup></span>'
                    
                  +'</li>'
                  +'<li>'
                    +'<span id="a" class="property-specs"><i class="fas fa-comments fa-3x"></i></span>&nbsp;'
                    +'<span id="a" class="property-specs-number">'+countCmt+'</span>'
                    
                  +'</li>'
                  +'<li>'
                    +'<span id="a" class="property-specs"><i class="fas fa-heart fa-3x"></i></span>&nbsp;'
                    +'<span id="1countlike_'+value.id+'" class="property-specs-number">'+countlike+'</span>'
                    
                  +'</li>'
                +'</ul>'

              +'</div>'
            +'</div>'
          +'</div>';
          
          $('#RoomBody').append(app);

            });
         
      }
      function loaihinh(data)
      {
        var name ="";
        
        data.forEach(function(value){
          name = value.name;
        });

        return '<td>'+name+'</td>';
      }
      function checkSL(sl)
      {
          var text = "";
          if(sl > 0)
          {
            text ='<span class="offer-type bg-success">Còn phòng</span>';
          }else
          {
            text ='<span class="offer-type bg-danger">Hết phòng</span>';
          }
          return text;
      }
      function CheckLike(data,id_room)
      {

        var id= document.getElementById('id_user').value;
        var like = 0;
        var id_like = 0
        data.forEach(function(value){
          like = value.id_user;
          id_like = value.id;
        });
        if(id == like)
        {
        var ketqua = '<a style="cursor: pointer;" onclick="DiskLikeRoom(this)" id="Like_'+id_room+'" data-idroom="'+id_room+'" data-room="'+id_like+'" class="property-favorite active"><span class="icon-heart-o"></span></a>';          
        }else
        {
        var ketqua = '<a style="cursor: pointer;" onclick="LikeRoom(this)" id="Like_'+id_room+'" data-idroom="'+id_room+'" data-room="'+id_room+'" class="property-favorite"><span class="icon-heart-o"></span></a>';
        }
        return ketqua;
      }
      function CheckHot(hot)
      {
          var text = "";
          if(hot == 2)
          {
            text ='<span class="offer-type bg-warning">Hot</span>';
          }else
          {
            
          }
          return text;          
      }
    </script>
    <script type="text/javascript">

    </script>
    @endsection

    @section('js1')
    <script>
      $(document).ready(function(){
        $("#city").change(function(){// bắt sự kiện chọn seclect option ID city
          var Idcity = $(this).val();// lấy giá trị từ Id
          $.get("ajax/tp/"+Idcity,function(data1){
            //$("#tp").html('<option value="">Mọi Quận-huyện</option>');
            $("#tp").html(data1);//đổ dũ liệu về ID huyện
            });
        });
      });
    </script>
    
    @endsection

    <div class="site-section site-section-sm pb-0">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="view-options bg-white py-3 px-3 d-md-flex align-items-center">
{{--               <div class="mr-auto">
                  <select class="form-control form-control-sm d-block rounded-0">
                    <option selected="true" value="">Sắp xếp</option>
                    <option value="">Giá Tăng Dần</option>
                    <option value="">Giá Giảm Dần</option>
                  </select>
              </div> --}}
              <div class="ml-auto d-flex align-items-center">
                <div>
                  <a href="Home/Index" class="view-list px-3 border-right">All</a>
                  <a id="Hot" style="cursor: pointer;" onclick="GetRoomByHN(this.id)" class="view-list px-3 border-right">Hot</a>
                  <a href="SearchLocation" class="view-list px-3 border-right">Gần bạn</a>
                </div>
              </div>
            </div>
          </div>
        </div>
       
      </div>
    </div>
<div class="site-section site-section-sm bg-light">
      <div class="container">
      
        <div class="row mb-5" id="RoomBody">

        </div>
        <div class="row">
          <div id="loadmore1" class="col-md-12 text-center">
            <button style="background-color: #7cbd1e!important;color: #fff" id="LoadMore" onclick="LoadMore()" class="btn active">Xem thêm</button>
          </div>  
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