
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

    	var map;
		  var geocoder;
      function initMap() {
// nhớ xuất giá trị lat lng addres và kèm ID lat lng address để thực hiện các bước dưới
      var a = document.getElementById('lat').value;
		  var b = document.getElementById('lng').value;
		  var d = document.getElementById('address').value;
		  var lat = parseFloat(a);
		  var lng = parseFloat(b);
		  var uluru = {lat: lat, lng: lng};
      	///
        map = new google.maps.Map(document.getElementById('map'), {
          center: uluru,
          zoom: 15,
          mapTypeControl:false,
          streetViewControl: false,

          styles:mapStyles     
          //
        });


    var AllData = JSON.parse(document.getElementById('allData').innerHTML);//show all data
    showAllData(AllData);
    //
  //   var circle = new google.maps.Circle({
  //   map: map,
  //   clickable:true,
  //   fillColor:locations[i][4],
  //   //fillOpacity:0.3, 
  //   //strokeColor:locations[i][4],
  //   strokeOpacity:0.1,
  //   //strokeWeight:1,
  //   radius: locations[i][5] // 30 km
  // });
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

    </script>
    <script>
     
    </script>