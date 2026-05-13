@extends('User/info/index')
@section('data')
<h1>Chi tiết booking số #{{$datphong->id}}</h1>
                  @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        
                         @foreach($errors->all() as $er)
                        {{$er}}<br>
                        @endforeach 
                      </div>
                    
                  @endif
                      @if(session('thongbao'))
                      <div class="alert alert-danger">
                        {{session('thongbao')}}
                      </div>
                  @endif
                      @if(session('thongbao1'))
                      <div class="alert alert-success">
                        {{session('thongbao1')}}
                      </div>
                  @endif
<div class="row">
	<div class="col-md-3">
		<h5>Thông tin người đặt</h5>
	</div>
</div>
<div class="row">

	<div style="background-color: white; border: solid 1px black;" class="col-md-3">
		@foreach($datphong->User as $name) 
		<p>Tên:{{$name->FullName}}</p>
		<p><span>SĐT :{{$name->phone}}</span></p>
		@endforeach

	</div>

  <div style="background-color: white; border: solid 1px black;" class="col-md-3">
  <p>Số phòng: {{$datphong->slRoom}}</p>  
  
  <p>Tổng tiền: {{$datphong->SumPrice}} VNĐ</p>  
   
  </div>
	<div style="background-color: white; border: solid 1px black;" class="col-md-3">
		<p>Ngày nhận phòng:</p>
   
		<p><span>
      {{-- {{$datphong->date}}(YYYY-mm-dd) --}}
      {{date("d/m/Y", strtotime($datphong->date))}}
    </span></p>
	</div>

</div>
<div class="row">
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
      	@foreach($datphong->nguoidang as $nguoidang)
      	@endforeach
      	@foreach($datphong->Room as $room2)
      	@endforeach
        <td><a href="detail/{{$datphong->id_room}}"><img style="width: 100px;height: 100px;" src="room/{{$room2->img}}"></a></td>
        <td><a href="detail/{{$datphong->id_room}}">{{$room2->address}}</a></br>Người đăng:{{$nguoidang->FullName}}</td>
        <td>{{number_format($room2->price)}} VNĐ</td>
        @if($datphong->status == 1)
        	<td style="color: #000;">Chưa xác nhận booking</td>
        @endif
        @if($datphong->status == 2)
        	<td style="color: #8fd19e;">Thành công</td>
        @endif
        @if($datphong->status == 3)
        	<td style="color: red;">Đã Huỷ</td>
        @endif
        @if($datphong->status == 4)
          <td style="color: blue;">Đã xác nhận booking</td>
        @endif
        <td></td>
      </tr>
    </tbody>
  </table>
  @if($datphong->status ===3)
    <p>Lý do : <span style="color: red;">{{$datphong->noi_dung}}</span></p><br>
    @if(Auth::user()->id == $datphong->nguoiviet)
    <p>Người huỷ :<span style="color: blue">Bạn đã từ chối booking này</span> </p>
    @elseif($datphong->nguoiviet == 0)
    <p>Người huỷ :<span style="color: blue">Hệ thống tự động huỷ</span> </p>
    @else
    <p>Người huỷ: @foreach($datphong->User1 as $nguoiviet)<span style="color: blue"> {{$nguoiviet->FullName}}</span> @endforeach </p>    
    @endif
    
  @endif
  @if($datphong->status ===2)
    <p style="color: green">Đơn hàng thành công</p> 
  @endif
  @if($datphong->status ===1 || $datphong->status ===4)
    <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                    <button style="" id="Mybtn" class="btn btn-primary">Huỷ Đơn</button>
                    <form id="MyForm" action="info/User/huydon/{{$datphong->id}}" method="post">
                      <input type="hidden" name="_token" value="{{csrf_token()}}"/>
                        <label>Lý do huỷ đơn</label>
                      <input style="width: 100%" type="text" name="huy" placeholder=""/></br>
                        <input type="submit" class="btn btn-default" name="submit" value="Submit"/>
                    </form>
          </div>

        </div>
        @if(Auth::user()->id === $datphong->id_nguoidang)
        <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                <a href="info/User/done/{{$datphong->id}}">Đã nhận phòng</a>
          </div>

        </div>
        @endif

  @endif
{{--   @if($datphong->status ===3 )
  <p>Lý do : <span style="color: red;">{{$datphong->noi_dung}}</span></p><br>
  <p>Người huỷ: {{$datphong->nguoiviet}} </p>
          @if($datphong->status == 2)

        
         <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                <p style="color: red;">Đơn này đã xong</p>
          </div>
        @endif
  @else
        <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                    <button style="" id="Mybtn" class="btn btn-primary">Huỷ Đơn</button>
                    <form id="MyForm" action="info/User/huydon/{{$datphong->id}}" method="post">
                      <input type="hidden" name="_token" value="{{csrf_token()}}"/>
                        <label>Lý do huỷ đơn</label>
                      <input style="width: 100%" type="text" name="huy" placeholder=""/></br>
                        <input type="submit" class="btn btn-default" name="submit" value="Submit"/>
                    </form>
          </div>

        </div>
                <div style="padding-top: 5px;" class="col-md-4">
          <div class="form-group">
                <a href="info/User/done/{{$datphong->id}}">Đã nhận phòng</a>
          </div>

        </div> 

 
  @endif
 --}}
	</div>

</div>
@endsection
@section('js')
<script>
$(document).ready(function(){
  $('#Mybtn').click(function(){
      $('#MyForm').toggle(500);
  });
});
</script>
@endsection