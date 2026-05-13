@extends('admin/index')
@section('noidung')
<div class="agile-grids">	
				<!-- tables -->
<script type="text/javascript">

</script>
				<div class="agile-tables">
					<div class="w3l-table-info">
					  <h2 style="display: inline;">Danh sách các phòng</h2>
					  <div style="display: -webkit-inline-box; margin-left: 350px">
					<input type="text" class="form-control" id="textName" placeholder="Tìm kiếm..">

					<button style="width: 100px" id="SearchRoom1" class="form-control btn-primary">Tìm</button>					  	

					  </div>

					  				 @if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  @endif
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
						    <tbody >
@foreach($room as $r)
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
						        	 
						        	 {{--  <a href="admin/Room/duyet/{{$r->id}}"> Duyệt</a> --}}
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
@endforeach
						    </tbody>
						  </table>
						  {{$room->links()}}
					</div>
				</div>
</div>


@endsection

 @section('js')
<script type="text/javascript">
	    
   function duyet(id)
   {
   	$.ajax({
   		type:'get',
   		url:'admin/Room/duyet/'+id,
   		data:{duyet:id},
   		success:function(reponse){
   			$('#mess').html("<p class='alert alert-success'> Đã duyệt</p>");
   			$('#daduyet1_'+id).hide();
   			$('#daduyet'+id).html("<p style='color:green'>Đã Duyệt</p>");
   		}

   	});
   }
   function GetAllRoom()
   {
   	$.get("",function(data){
   		
   	});
   }
</script>
<script type="text/javascript">
	$(document).ready(function(){

	});
</script>
@endsection 
