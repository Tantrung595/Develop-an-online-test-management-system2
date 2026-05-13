@extends('admin/index')
@section('noidung')

                  @if(session('thongbao'))
                      <div class="alert alert-danger">
                        {{session('thongbao')}}
                      </div>
                  @endif
	<h1>Chi tiết đơn hàng #{{$booking->id}}</h1>

<div class="row">
	<div class="col-md-3">
		<h5>Thông tin người đặt</h5>
	</div>
</div>
<div class="row">

	<div style="background-color: white; border: solid 1px black;" class="col-md-3">
		@foreach($booking->User as $name) 
		<p>Tên:{{$name->FullName}}</p>
		<p><span>SĐT :{{$name->phone}}</span></p>
		@endforeach

	</div>
	<div style="background-color: white; border: solid 1px black;" class="col-md-4">
	<p>Mail Address:</p>	
		<p><span>{{$name->email}}</span></p>	
	</div>
  <div style="background-color: white; border: solid 1px black;" class="col-md-3">
    <p>Số phòng: {{$booking->slRoom}} </p>
    <p>Tổng tiền: {{$booking->SumPrice}} VNĐ</p>
  </div>
	<div style="background-color: white; border: solid 1px black;" class="col-md-2">
		<p>Ngày nhận phòng:</p>
   
		<p><span>{{date("d-m-Y", strtotime($booking->date))}}</span></p>
	</div>

</div>

<div style="padding-top: 20px;" class="row">
	<div class="col-md-12">
		<table class="table table-borderless">
    <thead>
      <tr>
        <th>Phòng</th>
        <th>Địa Chỉ</th>
        <th>Giá</th>
        <th>Tình trạng</th>
      </tr>
    </thead>
    <tbody>
      <tr>
      	@foreach($booking->nguoidang as $nguoidang)
      	@endforeach
      	@foreach($booking->Room as $room)
      	@endforeach
        <td><a href="detail/{{$room->id}}"><img style="width: 100px;height: 100px;" src="room/{{$room->img}}"></a></td>
        <td><a href="detail/{{$room->id}}">{{$room->address}}</a></br>Người đăng:{{$nguoidang->FullName}}</td>
        <td>{{number_format($room->price)}} VNĐ</td>
        @if($booking->status === 1)
        	<td style="color: #000;">Chưa xác nhận booking</td>
        @endif
        @if($booking->status === 4)
          <td style="color: #000;">Đã xác nhận booking</td>
        @endif
        @if($booking->status === 2)
        	<td style="color: #8fd19e;">Thành công</td>
        @endif
        @if($booking->status === 3)
        	<td style="color: red;">Đã Huỷ</td>
        @endif
        <td></td>
      </tr>
    </tbody>
  </table>
  @if($booking->status ===3 )
  <p>Lý do : <span style="color: red;">{{$booking->noi_dung}}</span></p><br>
  <p>Người huỷ: 
    @if($booking->nguoiviet == 0)
    Hệ thống tự động huỷ
    @else
     @foreach($booking->User1 as $nguoiviet)
    {{$nguoiviet->FullName}} 
    @endforeach   
    @endif

    
  </p>
  @endif
  @if($booking->status ===1)
    <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                    <button style="" id="" onclick="Huybooking()" class="btn btn-primary">Huỷ Đơn</button>

          </div>

        </div>
        <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                <a href="info/User/done/{{$booking->id}}">Đã nhận phòng</a>
          </div>

        </div>


  @endif
	</div>
</div>

<script type="text/javascript">
  function Huybooking()
  {
    $('#MybtnHuy').modal('toggle')
  }
</script>
<div class="modal" id="MybtnHuy">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">

      <!-- Modal Header -->
      <div class="modal-header">
        <h4 class="modal-title">Huỷ booking</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <!-- Modal body -->
      <div class="modal-body">
                    <form id="MyForm" action="admin/huydon/{{$booking->id}}" method="post">
                      <input type="hidden" name="_token" value="{{csrf_token()}}"/>
                        <label>Lý do huỷ đơn</label>
                      <input style="width: 100%" type="text" name="huy" placeholder=""/></br>
                      <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                        <input type="submit" class="btn btn-default" name="submit" value="Submit"/>
                    </form>
      </div>

      <!-- Modal footer -->
      <div class="modal-footer">
        
      </div>

    </div>
  </div>
</div>
@endsection