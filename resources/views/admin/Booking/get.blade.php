@extends('admin/index')
@section('noidung')
<div class="agile-grids">	
				<!-- tables -->
				
				<div class="agile-tables">
					<div class="w3l-table-info">
					  <h2>Danh sách các Booking</h2>
					  	
					  
					    <table class="table">
						    <thead>
						      <tr>
						        <th>Id</th>
						        <th>Địa Chỉ </th>
						        <th>Người Đăng</th>
						        <th>Người Đặt</th>
						        <th>Tình trạng</th>
						        <th>Xem</th>

						      </tr>
						    </thead>
						    <tbody>
@foreach($booking as$bk)
	@foreach($bk->User as $nguoidat)
		@foreach($bk->nguoidang as $nguoidang)
			@foreach($bk->Room as$room)
						    <tr>
						    <?php $date = date('Y-m-d H:i:s'); ?>
						    <td>{{$bk->id}}</td>
						    <td>{{$room->address}}</td>
						    <td>{{$nguoidang->FullName}}</td>
						    <td>{{$nguoidat->FullName}}</td>
						    @if($bk->status ===1)
						    	@if($bk->date < $date)
						            <td style="color: #8a6d3b;">Hết hạn</td>
						            @else
						            <td style="color: #000 ">Đang tiến hành xác nhận</td>
						          @endif
						    @endif
						    @if($bk->status ===4)
						    	@if($bk->date < $date)
						            <td style="color: #8a6d3b;">Hết hạn</td>
						            @else
						            <td style="color: blue ">Đã xác nhận booking</td>
						          @endif
						    @endif
						    @if($bk->status ===2)
						    <td style="color: green;">Thành Công</td>
						    @endif
						    @if($bk->status ===3)
						    <td style="color: red;">Đã Huỷ</td>
						    @endif
						    <td><a href="admin/booking/view/{{$bk->id}}"> Xem</a></td>
						    </tr>
			@endforeach
		@endforeach
	@endforeach					    
@endforeach
						    </tbody>
						  </table>
						  {{$booking->links()}}
					</div>
				</div>
</div>@endsection