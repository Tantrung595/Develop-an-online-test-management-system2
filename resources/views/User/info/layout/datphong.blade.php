@extends('User/info/index')
@section('data')
<h3>Phòng Bạn đặt</h3>
	<table class="table table-bordered">
    @if(session('thongbao'))
                      <div class="alert alert-danger">
                        {{session('thongbao')}}
                      </div>
                  @endif
    <thead>
      <tr>
        <th scope="col">Mã Đơn</th>
        <th scope="col">Ảnh</th>
        <th scope="col">Địa chỉ</th>
        <th scope="col">Giá</th>
        <th scope="col">Tình trạng</th>
        <th></th>
        
        
      </tr>
    </thead>
    <tbody>
      <?php $a =1; $date = date('Y-m-d H:i:s');?>
@foreach($datphong as $value)
  @foreach($value->Room as $r)
      <tr>
        <th scope="row"><a href="info/User/chitietdatphong/{{$value->id}}">{{$value->id}}</a></th>
        <td style="color: black; "><a  href="detail/{{$value->id_room}}"><img style="height: 100px ; width: 100px" src="Room/{{$r->img}}"></a></td>
        <td><a style="color: black" href="detail/{{$value->id_room}}">{{$r->address}}</a></td>
        <td>{{number_format($r->price)}}</td>
                @if($value->status === 3)
        <td style="color: red;">Đã huỷ</td>
        @endif
        @if($value->status === 2)
        <td style="color: green">Đã thành công</td>
        @endif
        @if($value->status == 4)
          @if($value->date < $date)
            <td style="color: #8a6d3b;">Hết hạn</td>
            @else
            <td style="color: blue">Đã xác nhận booking</td>
          @endif

        
        @endif       
        @if($value->status == 1)
          @if($value->date < $date)
            <td style="color: #8a6d3b;">Hết hạn</td>
            @else
            <td style="color: #000  ">Chưa xác nhận booking</td>
          @endif

        
        @endif    
        <td><a href="info/User/chitietdatphong/{{$value->id}}">Xem chi tiết</a> </td>


        
      </tr>
      @endforeach
      @endforeach
    </tbody>
  </table>
  {{$datphong->links()}}

@endsection