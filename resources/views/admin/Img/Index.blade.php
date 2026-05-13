@extends('admin/index')
@section('noidung')
<style type="text/css">
	#st2{
		color: green;
	}
		#st4{
		color: red;
	}
	#view{
		border-color: green;
	}
</style>
<br>
<button id="delall" class="btn btn-success">Xoá tất cả các ảnh không sữ dụng</button>
@php
$i =0;
$a =0;
$b =0;
@endphp
<h1>Ảnh đại diện không sữ dụng</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Link</th>
      <th scope="col">Tình trạng</th>
      <th scope="col">View</th>
    </tr>
  </thead>
  <tbody id="User">
  	{{-- @if(empty($itemsUser))
  	
  		{{"Không có ảnh nào"}}
  	@else
  		@foreach($itemsUser as $User)
	  	<tr>
	      <th scope="row">{{$b++}}</th>
	      <td>{{$User}}</td>
	      <td id="st4">Ngưng sữ dụng</td>
	      <td id="{{$User}}" onclick="Showpopup(this)" value="{{$User}}"><button id="view">Xem</button></td>
	    </tr>
		@endforeach
  	@endif --}}
  	
  </tbody>
</table>
<h1>Ảnh nền người dùng không sữ dụng</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Link</th>
      <th scope="col">Tình trạng</th>
      <th scope="col">View</th>
    </tr>
  </thead>
  <tbody id="User1">
  	{{-- @if(empty($itemsUser1))
  		{{"Không có ảnh nào"}}
  	@else
  		  	@foreach($itemsUser1 as $User1)
		  	<tr>
		      <th scope="row">{{$a++}}</th>
		      <td>{{$User1}}</td>
		      <td id="st4">Ngưng sữ dụng</td>
		      <td id="{{$User1}}" onclick="Showpopup(this)" value="{{$User1}}"><button id="view">Xem</button></td>
		    </tr>
			@endforeach
  	@endif --}}

  </tbody>
</table>


<h1>Ảnh các phòng không còn sữ dụng</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Link</th>
      <th scope="col">Tình trạng</th>
      <th scope="col">View</th>
    </tr>
  </thead>
  <tbody id="Room1">
  {{-- 	@if(empty($img1))
  	{{"Không có ảnh nào"}}
  	@else
  	@foreach($img1 as $value1)
    <tr>
      <th scope="row">{{$a++}}</th>
      <td>{{$value1}}</td>
      <td id="st4">Ngưng sữ dụng</td>
      <td id="{{$value1}}" onclick="Showpopup(this)" value=""><button id="view">Xem</button></td>
    </tr>
  	@endforeach
  	@endif --}}


  </tbody>
</table>
<h1>Đang sữ dụng</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Link</th>
      <th scope="col">Tình trạng</th>
      <th scope="col">View</th>
    </tr>
  </thead>
  <tbody id="Room">
  	{{-- @foreach($img as $value)
    <tr>
      <th scope="row">{{$i++}}</th>
      <td>{{$value}}</td>
      <td id="st2">Đang sữ dụng</td>
      <td id="{{$value}}" onclick="Showpopup(this)" value=""><button id="view">Xem</button></td>
    </tr>
  	@endforeach --}}

  </tbody>
</table>
<script type="text/javascript">
  $(document).ready(function(){
    $.get("admin/quan-ly-anh1",function(request){
      console.log(request);
      if(request.img.length >0)
      {
        LoopRoom(request.img ,'#Room');
      }
      if(request.img1.length >0)
      {
        LoopValue(request.img1 ,'#Room1');
      }
      if(request.itemsUser1.length >0)
      {
        LoopValue(request.itemsUser1 ,'#User1');
      }
      if(request.itemsUser.length >0)
      {
        LoopValue(request.itemsUser ,'#User');
      }
      
      
    });
  });
  var i = 0;
  function LoopValue(data,body)
  {
    var body = $(body);
    data.forEach(function(value){
      i++;
      body.append('<tr>');
      body.append('<td scope="row">'+i+'</td>');
      body.append('<td scope="row">'+value+'</td>');
      body.append('<td id="st4" scope="row">Ngưng sữ dụng</td>');
      body.append('<td id="'+value+'" onclick="Showpopup(this)" value=""><button class="btn btn-success" id="view">Xem</button></td>');
      body.append('</tr>');
    });
  }
  function LoopRoom(data,body)
  {
    var body = $(body);
    data.forEach(function(value){
      i++;
      body.append('<tr>');
      body.append('<td scope="row">'+i+'</td>');
      body.append('<td scope="row">'+value+'</td>');
      body.append('<td id="st2" scope="row">OK</td>');
      body.append('<td id="'+value+'" onclick="Showpopup(this)" value=""><button class="btn btn-success" id="view">Xem</button></td>');
      body.append('</tr>');
    });
  }
	function Showpopup(giatri)
	{
		var link = giatri.id;
		$('#img_modal').attr("src",link);
		$('#p_modal').text(link);
		$('#myModal').modal('toggle');//img_modal
	}
	$('#delall').click(function(){
		$.get("admin/quan-ly-anh/DelImg/",function(data){
          if(data.code ==1)
          {
          	alert("Đã xoá thành công");
          	window.location.reload(true);
          }
          if(data.code ==-1)
          {
          	alert("Lỗi không xác định!!");
          }
          if(data.code == -2)
          {
            alert("Bạn không có quyền!!");
          }
        
        });
	})

</script>
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <p id="p_modal"></p>
        <br>
      </div>
      <div class="modal-body">
      	<p></p>
        <img width="568" id="img_modal" src="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
@endsection