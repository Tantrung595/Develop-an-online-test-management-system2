@extends('admin/index')
@section('noidung')
<div class="agile-grids">	
				<!-- tables -->

				<div class="agile-tables">
					<div class="w3l-table-info">
					  <h2>{{-- Danh sách các phòng #hot --}}</h2>
					  <div id="mess"></div>
					  	
					@if(session('thongbao'))
                      <div class="alert alert-success">
                        {{session('thongbao')}}
                      </div>
                  @endif
                  @if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  @endif
					    <table class="table" style="text-align: center;">
						    <thead>
						      <tr>
						        <th>Id</th>
						        <th>Người Đăng</th>
						        <th>Ảnh</th>
						        <th>Địa Chỉ</th>
						        <th>Giá</th>
						        <th>Off/On</th>
						      </tr>
						    </thead>
						    <tbody >
						    	@foreach($room as $r)
						    <tr id="hotroom{{$r->id}}">
						        <td>{{$r->id}}</td>
						        	@foreach($r->User as $name)
						        	<td>{{$name->FullName}}</td>
						        	@endforeach

						        <td><img style="width: 200px ; height: 100px;" src="room/{{$r->img}}"></td>
						        <td>{{$r->address}}</td>
						        <td>{{number_format($r->price)}} vnđ</td>
						        @if($r->hot === 2)
						       {{--  <td style="color: red;">Đang hot</td>
						        <td id="HOT{{$r->id}}">
						        	<button id="off{{$r->id}}" type="button" onclick="off({{$r->id}})" class="btn btn-danger">Tắt</button>
						        	
								</td>
						        <td style="color: red;"><a href="admin/Room/bohot/{{$r->id}}"> Bỏ</a></td> --}}
						        <td>
						        	<p style="color: green">Đang hot</p>
						        </td>
						        @endif
						        
						        @if($r->hot === 1)
						        	<td id="HOT{{$r->id}}">
						        	<button id="on{{$r->id}}" type="button" onclick="on({{$r->id}})" class="btn btn-success">Bật</button>
						        	
								</td>
						        @endif
						    </tr>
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
 function on(id)
 {
				    	$.ajax({
				   		type:'get',
				   		url:'admin/Room/addhot/'+id,
				   		data:{duyet:id},
				   		success:function(reponse){
				   			$('#mess').html("<p class='alert alert-success'> Đã bật</p>");
				   			$('#hotroom'+id).hide();
				   			
				   				
				   			
				   		}

				   		});
}
</script>
@endsection