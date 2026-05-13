@extends('admin/index')
@section('noidung')
<div class="agile-grids">	
				<!-- tables -->
				
				<div class="agile-tables">
					<div class="w3l-table-info">
					@if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  	@endif
					  <h2>Danh sách các báo cáo</h2>
					  	
					  
					    <table class="table">
						    <thead>
						      <tr>
						        <th>Id</th>
						        <th>Địa Chỉ phòng</th>
						        <th>Người Report</th>
						        <th>nội dung</th>
						        <th>Tình Trạng</th>
						        <th>View</th>
						      </tr>
						    </thead>
						    <tbody>
				@foreach($report as $rp)
					@foreach($rp->Room as $room)
						@foreach($rp->User as $user)
						    <tr>
						    	<td>{{$rp->id}}</td>
						    	<td><a href="detail/{{$rp->id_room}}"> {{$room->address}}</a></td>
						    	<td>{{$user->FullName}}</td>
						    	<td>{{$rp->noi_dung}}</td>
						    	@if($rp->status == 1)
						    		<td style="color: red;">Chưa xử lí</td>
						    		@else
						    		<td style="color: green">Đã Xử lí</td>
						    	@endif
						    		
						        <td><a href="admin/Report/viewRP/{{$rp->id}}">View</a></td>
							</tr>
						@endforeach
					@endforeach	    	
				@endforeach		
						    </tbody>
						  </table>
						  {{$report->links()}}
					</div>
				</div>
</div>

@endsection