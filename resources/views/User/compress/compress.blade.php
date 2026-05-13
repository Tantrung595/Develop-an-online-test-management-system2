@extends('User/index')
@section('content')
<div class="container">
	<br>
	<h2 style="text-align: center;">Cần 2 phòng để so sánh</h2>
	<br>
	@if(session('thongbao3'))
                      <div class="alert alert-danger">
                        {{session('thongbao3')}}
                      </div>
      @endif
	<div class="row">

		@foreach($count1 as $compress)
			@foreach ($compress->Room as $room) 
					<div class="col-md-6">
					<table id="compress_{{$compress->id}}" class="table table-bordered">
						  <thead>
						    <tr>
						      <th style="text-align: center;" scope="col" colspan="2"><a href="detail/{{$room->id}}">{{$room->title}}</a></th>
						      
						    </tr>
						  </thead>
						  <tbody>
						  	<tr>
						  		@foreach($room->Loai_hinh as $loaihinh)
						  		<th scope="row" style="width: 100px">Loại Hình</th>
						      	<td>{{$loaihinh->name}}</td>
						  		@endforeach
						      		   
						    </tr>
						    <tr>
						      <th scope="row" style="width: 100px;height: 80px">Địa Chỉ</th>
						      <td>{{$room->address}}</td>
						      
						      
						    </tr>
						    <tr>
						      <th scope="row">Giá</th>
						      <td>{{$room->price}}</td>
						      
						     
						    </tr>
						    <tr style="height: 80px;">
						      <th scope="row">Tiện Nghi</th>
						      <td colspan="2">{{$room->tien_nghi}}</td>
						      
						    </tr>
						    <tr>
						      <th scope="row">Diện Tích</th>
						      <td colspan="2">{{$room->area}}<span> / m2</span></td>
						      
						    </tr>
						    
						    <tr>
						      
						      <td colspan="3"><img style="width: 510px ; height: 260px;" src="room/{{$room->img}}"></td>
						      
						    </tr>
						    <tr style="height: 200px;">
						    	
						      <th scope="row">Mô tả</th>
						      @if(strlen($room->info)>50)
						      <input type="hidden" name="" id="info" value="{{$room->info}}">
						      <td style="height: 166px;"  id="dulieu" colspan="2">{{substr($room->info,0 ,250)}}...</td>
						     
						      @else
						      <td colspan="2">{{$room->info}}<span></span></td>
						       @endif
						    </tr>
						    <tr>
						    <form action="UnCompress/{{$room->id}}" method="post" >
						    	<input type="hidden" name="_token" value="{{csrf_token()}}"/>
						    	<td colspan="3" style="text-align: center;">
						    		<input style="margin: 5px;" onclick="UnCompress({{$compress->id}})" value="Bỏ So Sánh" class="btn btn-primary  py-2 px-4 rounded-0">
						    	</td>
						    </form>  
						      
						    
						    </tr>
						  </tbody>
					</table>
				</div>
				
			@endforeach
		@endforeach
				

	</div>

</div>
<h3 style="text-align: center;" ><a  href="Home/Index">Về Trang Chủ</a></h3>
@endsection
@section('js2')
<script type="text/javascript">
$(document).ready(function(){
  $("#link").click(function(){
  	var d = document.getElementById('info').value;
    $('#dulieu').html(d);
  });
});
function UnCompress(value)
{
	$.get("UnCompress/"+value+"",function(request){
		if(request.code == 1)
		{
			$('#compress_'+value).empty();
			alert(request.mess);
		}
		if(request.code == -1)
		{
			alert(request.mess);
		}
	});
}
</script>
@endsection