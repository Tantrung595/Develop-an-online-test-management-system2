@extends('admin/index')
@section('noidung')
<style type="text/css">
	#st1{
		color: blue;
	}
	#st2{
		color: green;
	}
	#st3{
		color: orange;

	}
	#st4{
		color: red;
	}		
</style>
<script type="text/javascript">
	$(document).ready(function(){
	GetAllRoom(0);
	$('#textName').keyup(function(){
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
		$('#textName').val($(this).text());
		$('#listtt').fadeOut();
		var giatri = $(this).text();
		var res = giatri.replace("/", "@");
		console.log(res);
		$.get("admin/Room/SearchRoom1/"+res+"",function(request)
		{
			console.log(request.value);
			console.log(request);
			var data = request.data;
			$('#bodyGetRoom').empty();
			LapCacPhong(data);
			$('#singlebutton').remove();

		});
	});
	});
	function GetAllRoom(skip)
	{
		$.get("admin/Room/get/{{$check}}/"+skip+"",function(request){
			console.log(request);
			var arrayLength = request.data.length;
			var data = request.data;
			
			LapCacPhong(data);
				if(request.end == 1)
				{
					$('#singlebutton').remove();
				}
		});
	}
	function LapCacPhong(data)
	{
		var body = $('#bodyGetRoom');
			data.forEach(function(value){
				value.user.forEach(function(value1){
					body.append('<tr><td>'+value.id+'</td><td>'+value1.FullName+'</td><td><img style="width:50px;height:50px;" src="room/'+value.img+'"></td><td>'+value.address+'</td><td>'+value.price+'</td>'+tintrang(value.status)+'<td><a href="admin/Room/edit/'+value.id+'"">Xem</a></td></tr>');
				});

			});		
	}
	function tintrang(id)
	{
		var ketqua = "";
		if(id == 1)
		{
			ketqua ='<td><p id="st1">Chưa duyệt</p></td>';
		}
		if(id == 2)

		{
			ketqua ='<td><p id="st2">Đã duyệt</p></td>';
		}
		if(id == 3)
		{
			ketqua ='<td><p id="st3">Đã khoá </p></td>';
		}
		if(id == 4)
		{
				ketqua ='<td><p id="st4">Đã Xoá </p></td>';
		}
		if(id == 5)
		{
				ketqua ='<td><p id="st4">Đã từ chối duyệt bài </p></td>';
		}
		return ketqua;		
	}
	var count = 1;
	function Loadmore()
	{
		var skip = 5* count;
		GetAllRoom(skip)
		count++;
	}

</script>

				<div class="agile-tables">
					
					<div class="w3l-table-info">
						                  @if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  @endif
					  <h2 style="display: inline;">{{$name}}</h2>
					  <div style="display: inline-block;">
					<input type="text"  style="width: 700px; margin-left: 30px" class="form-control" id="textName" placeholder="Tìm kiếm..">
					<div id="listtt">
						
					</div>
					
					
										  	

					  </div>

					  <div id="mess"></div>					    
					  <table class="table" style="text-align: center;">
						    <thead>
						      <tr>
						        <th>Id</th>
						        <th>Người Đăng</th>
						        <th>Ảnh</th>
						        <th>Địa Chỉ</th>
						        <th>Giá</th>
						        <th>Tình Trạng</th>
						        <th>View/Edit</th>
						      </tr>
						    </thead>
						    <tbody id="bodyGetRoom">
{{-- @foreach($room as $r)
						@if($r->status !=4)
						    <tr id="something">
						        <td id="id">{{$r->id}}
						        	@foreach($r->User as $name)
						        	<td>{{$name->FullName}}</td>
						        	@endforeach
						        <td><img  style="width: 200px ; height: 100px;" src="room/{{$r->img}}"></td>
						        <td>{{$r->address}}</td>
						        <td>{{number_format($r->price)}} vnđ</td>
						        @if($r->status ==3)

						        <td style="color: red;">Đã Khoá</td>
						        @endif
						        @if($r->status ==2)
						        <td id="" style="color: green;" ><p>Đã Duyệt</p></td>
						        @endif
						        @if($r->status ==1)
						        <td style="color: blue;" id="daduyet{{$r->id}}">
						        	 
						        	
						        	 <button id="daduyet1_{{$r->id}}" onclick="duyet({{$r->id}})" class="btn btn-primary btn-xs">Duyệt</button> 

						        </td>

						        @endif
						        @if($r->status ==4)
						        @endif
						        <td><a href="admin/Room/edit/{{$r->id}}"><i class="fa fa-eye"></i></a></td>
						    </tr>
						@else
					<tr>
						<td style="color: red;"><strike>{{$r->id}}</strike></td>
						<td style="color: red;">					        	
									@foreach($r->User as $name)@endforeach
						        	<strike>{{$name->FullName}}</strike></td>
						<td style="color: red;"><strike><img style="width: 200px ; height: 100px;" src="room/{{$r->img}}"></strike></td>
						<td style="color: red;"><strike>{{$r->address}}</strike></td>
						<td style="color: red;"><strike>{{$r->price}}</strike></td>
						<td style="color: red;"><b>Đã Xoá</b></td>
						<td><a href="admin/Room/edit/{{$r->id}}"><i class="fa fa-eye"></i></a></td>
					</tr>
						@endif
@endforeach --}}
						    </tbody>

						  </table>
						  
					</div>
<div class="form-group">
   <label class="col-md-4 control-label" for="singlebutton"></label>
   <div class="col-md-4 center-block">
      <button id="singlebutton" name="singlebutton"onclick="Loadmore()" class="btn btn-primary center-block">
          Xem Thêm
       </button>
   </div>  
</div>					
					{{-- <button onclick="Loadmore()">Xem Thêm</button> --}}
				</div>
@endsection