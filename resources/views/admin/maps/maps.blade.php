@extends('admin/index')
@section('noidung')
<h4>Maps</h4>
{{-- <input type="text" class="form-control" name="" id="textName1" placeholder="Tìm kiếm"><br>
          <div id="listtt" style="width: 100%">
            
          </div> --}}
<div style="width: 100% ;border-width:5px;  
    border-style:dashed; height: 500px " id="map"></div>
    <div>
      <h1>Thông tin:</h1>
      <img src="room/map/location.png"> <span>Phòng đã được duyệt</span><br>
      <img src="room/map/localtion3.png"> <span>Phòng chưa duyệt</span><br>
      <img src="room/map/localtion2.png"> <span>Phòng đã bị khóa</span><br>
      <img src="room/map/localtion4.png"> <span>Phòng bị từ chối duyệt</span><br>
      <img src="room/map/location__.png"> <span>Phòng đã xóa</span><br>
    </div>
 <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBaqnDUwWOKCUQ8z6YOlNxhN_uGEhtlL8U&libraries=places&callback=initMap"
        async defer></script>

<?php
    	//share
    	$coll = json_encode($roooooom, true);
    	echo '<div style="display: none;" id="allData" >' .$coll. '</div>'; 
?>
{{-- <script type="text/javascript">
  //auto search
  $('#textName1').keyup(function(){
    var query = $(this).val();
    if(query !='')
    {
      $.get("AutoSearch/"+query+"",function(data){
          $('#listtt').fadeIn();
          $('#listtt').html(data);

      });
    }
    });
  $(document).on('click','li',function(){
    $('#textName1').val($(this).text());
    $('#listtt').fadeOut();
    var giatri = document.getElementById('textName1').value;
    var res = giatri.replace("/", "@");
    console.log(res);
    $.get("admin/Room/SearchRoom2/"+res+"",function(request)
    {
      var lat = request.data.lat;
      var lng = request.data.lng;
        // map = new google.maps.Map(document.getElementById('map'), {
        //   center: {lat:lng},
        //   zoom: 15,
        //   mapTypeControl:false,
        //   streetViewControl: false,

        //   //styles:mapStyles     
        //   //
        // });      
    });
  });
</script> --}}
<script type="text/javascript">
    	var map;
		var geocoder;

      function initMap() {
// nhớ xuất giá trị lat lng addres và kèm ID lat lng address để thực hiện các bước dưới
      	///
        map = new google.maps.Map(document.getElementById('map'), {
          center: {lat: 16.4535435, lng: 107.5070723},
          zoom: 5,
          styles:
          [

  {
    "featureType": "water",
    "elementType": "geometry.fill",
    "stylers": [
      {
        "color": "#68ecfb"
      }
    ]
  },

  {
    "featureType": "road.arterial",
    "elementType": "geometry.fill",
    "stylers": [
      {
        "color": "#b8bfde"
      }
    ]
  },
  {
    "featureType": "road.arterial",
    "elementType": "geometry.stroke",
    "stylers": [
      {
        "color": "#b8bfde"
      }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "geometry.fill",
    "stylers": [
      {
        "color": "#7988c1"
      }
    ]
  },
  {
    "featureType": "road.highway",
    "elementType": "geometry.stroke",
    "stylers": [
      {
        "color": "#7988c1"
      }
    ]
  }
]

        });


    var AllData = JSON.parse(document.getElementById('allData').innerHTML);//show all data
    showAllData(AllData);
    //
    
    //location__
 }
      function drop() {
        clearMarkers();
        for (var i = 0; i < neighborhoods.length; i++) {
          addMarkerWithTimeout(neighborhoods[i], i * 200);
        }
      }
 function showAllData(AllData){
  
 	var infoWind = new google.maps.InfoWindow;
 	Array.prototype.forEach.call(AllData, function(data){
    console.log(data);
    var iconlocal1='room/map/';
    var iconlocal='';
    if(data.status == 1)
    {
      iconlocal =iconlocal1+'localtion3.png';
    }
    if(data.status == 2)
    {
      iconlocal =iconlocal1+'location.png';
    }
    if(data.status == 3)
    {
      iconlocal=iconlocal1+'localtion2.png'
    }
    if(data.status == 4)
    {
      iconlocal =iconlocal1+'location__.png';
    }
    if(data.status == 5)
    {
      iconlocal=iconlocal1+'localtion4.png'
    }
    console.log(iconlocal);
 		var content = document.createElement('div');
 		var strong = document.createElement('strong');
 		strong.textContent = data.address;
 		content.appendChild(strong);
 		 	var marker = new google.maps.Marker({
      MapTypeControl:false,
 			position: new google.maps.LatLng(data.lat , data.lng),
      animation: google.maps.Animation.DROP,
 			icon:iconlocal,
 			//draggable: true,
 			map:map
 		})
 		 	marker.addListener('click',function(){
 		 		infoWind.setContent(content);
 		 		infoWind.open(map,marker);
 		 	})
 	})
 }
    </script>
@endsection