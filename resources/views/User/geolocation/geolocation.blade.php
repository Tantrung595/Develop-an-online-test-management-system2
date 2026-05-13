@extends('User/index')
@section('content')
@if(Auth::check())
<input type="hidden" id="id_user" name="" value="{{Auth::user()->id}}">
@else
<input type="hidden" id="id_user" name="" value="-1">
@endif
<div style="width: 100%; height: 600px" id="map"></div>
<div class="site-section site-section-sm bg-light">
      <div class="container">
        <h5 id="MessIndex"></h5>
        <div class="row mb-5" id="RoomBody1">

        </div>
      </div>
</div>

		<?php
    	//share
    	$coll = json_encode($room, true);
    	echo '<div style="display: none;" id="allData" >' .$coll. '</div>'; 
		?>
		<input type="hidden" id="url" name="" value="detail/">
<script type="text/javascript">
    	var map;
		  var geocoder;
      function initMap() {
        map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: 10.8231, lng: 106.6297},
          zoom: 15,
          MapTypeControl:false,
        });

        infoWindow = new google.maps.InfoWindow;

        // Try HTML5 geolocation.
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(function(position) {
            var pos = {
              lat: position.coords.latitude,
              lng: position.coords.longitude
            };

            //infoWindow.setPosition(pos);
            //infoWindow.setContent('Vị Trí Của bạn');
            infoWindow.open(map);
            map.setCenter(pos);
            var marker = new google.maps.Marker({
            position: pos,
            //animation: google.maps.Animation.BOUNCE,
            map: map,
            center:pos,
            icon:'room/map/location__.png',
            //title: 'Uluru (Ayers Rock)'
          });
              var circleOption = {
                      center: pos,
                      fillColor: '#3878c7',
                      fillOpacity: 0.6,
                      map: map,
                      radius: 1000,
                      strokeColor: '#3878c7',
                      strokeOpacity: 1,
                      strokeWeight: 0.5
                  };
              var circleOption1 = {
                      center: pos,
                      fillColor: '#D7E7FB',
                      fillOpacity: 0.5,
                      map: map,
                      radius: 1000,
                      strokeColor: '#3625FA',
                      strokeOpacity: 1,
                      strokeWeight: 0.5
                  };
              var cityCircle = new google.maps.Circle(circleOption);
              var cityCircle1 = new google.maps.Circle(circleOption1);
              //hieeuj ung cho vong tron
              var _radius = 1000;
              var rMin = _radius * 1/5;
              var rMax = _radius;
              var direction = 1;
               var circleTimer = setInterval(function(){
              var radius = cityCircle.getRadius();
                          
                          if ((radius > rMax) || (radius < rMin)) {
                              direction *= -1;
                          }        
                          var _par = (radius/_radius);
                          
                          circleOption.radius = radius + direction * 10;
                          circleOption.fillOpacity = 0.6 * _par;
                          
                          cityCircle.setOptions(circleOption);
                      }, 20);
               //het hieu ung 
               //them cac marrker 
              var GetData = JSON.parse(document.getElementById('allData').innerHTML);
              console.log(GetData);
              var index = 0;

              GetData.forEach(function(value){//lặp các phòng để tìm phòng gần nhất
                
                var khoangcach = KhoangCach(pos.lat,pos.lng,value.lat,value.lng);
                console.log(value.id);

                if(khoangcach <= 1000)
                {
                  console.log('Trong phạm vi');
                  console.log(value.id);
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
                  index ++;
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
          $('#RoomBody1').append(app);
          }
              });//end vòng lặp
             console.log(index);
             if(index >0)
             {
              $('#MessIndex').text('Có ' +index+ ' căn phòng gần bạn');
             }else
             {
              $('#MessIndex').text('Không có căn phòng nào');
             }
          }, function() {
            handleLocationError(true, infoWindow, map.getCenter());
          });
        } else {
          // Browser doesn't support Geolocation
          handleLocationError(false, infoWindow, map.getCenter());
        }
    var AllData = JSON.parse(document.getElementById('allData').innerHTML);//show all data
    showAllData(AllData);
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
      function formatNumber(num) {
        return num.toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, '$1,')
      }
 function KhoangCach(la1,lg1,la2,lg2)// hàm tính khoảng cách
 {
  var R =6378137;
  var dLa =(la2 - la1) * (Math.PI / 180);
  var dLg = (lg2 - lg1) * (Math.PI / 180);
  var la1ToRad= la1 * (Math.PI / 180);
  var la2ToRad =la2 * (Math.PI / 180);

  var a = Math.sin(dLa / 2) * Math.sin(dLa / 2) + Math.cos(la1ToRad)* Math.cos(la2ToRad) * Math.sin(dLg / 2) * Math.sin(dLg / 2);
  var c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
  var d = R * c;
  return d;
    
 }
 function showAllData(AllData){
  
 	var infoWind = new google.maps.InfoWindow;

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

    <script src="https://maps.googleapis.com/maps/api/js?key=AAIzaSyBaqnDUwWOKCUQ8z6YOlNxhN_uGEhtlL8U&libraries=places&callback=initMap"
        async defer></script>
        @endsection