
<?php
    	//share
    	$coll = json_encode($Allroom, true);
    	echo '<div style="display: none;" id="allData" >' .$coll. '</div>'; 
?>
<script type="text/javascript">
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
          styles:
         [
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
]
        });


    var AllData = JSON.parse(document.getElementById('allData').innerHTML);//show all data
    showAllData(AllData);
    //
    
    //
 }

 function showAllData(AllData){
  
 	var infoWind = new google.maps.InfoWindow;
 	Array.prototype.forEach.call(AllData, function(data){
 		var content = document.createElement('div');
 		var strong = document.createElement('strong');
 		strong.textContent = data.address;
 		content.appendChild(strong);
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

    </script>