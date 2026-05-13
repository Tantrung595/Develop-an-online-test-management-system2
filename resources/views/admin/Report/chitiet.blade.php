@extends('admin/index')
@section('noidung')
<h3>Report #{{$report->id}}@if($report->status===2)&nbsp;&nbsp;&nbsp;&nbsp;<span style="color: red;">Đã xử lí</span>@else <span style="color: green">Chưa Xử lí</span>@endif</h3>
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
<table class="table">
  <thead>
    <tr>
    </tr>
  </thead>
  <tbody>
    @foreach($report->User as $name)

    @endforeach
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <th scope="row">Người Báo cáo:&nbsp;&nbsp;&nbsp;&nbsp;{{$name->FullName}}</th>
      
    </tr>
    @foreach($report->Room as $room)
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <th scope="row">Mã bài viết # :&nbsp;&nbsp;&nbsp;&nbsp;<a href="detail/{{$room->id}}">{{$room->id}}</a></th>
    </tr>
        <tr>
      <td></td>
      <td></td>
      <td></td>
      <th scope="row">Tình trạng bài viết : 
      @if($room->status ===2)
        <span style="color: green;">OK</span>
      @endif
      @if($room->status ===3)
        <span style="color: red;">Đã Khoá</span>
      @endif
      @if($room->status ===1)
        <span style="color: blue;">Chưa Duyệt</span>
      @endif
    </th>
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <th scope="row">Địa Chỉ :&nbsp;&nbsp;&nbsp;&nbsp;<a href="admin/Room/edit/{{$room->id}}">{{$room->address}}</a></th>
      
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <th scope="row">Nội dung :&nbsp;&nbsp;&nbsp;&nbsp;<span style="color: red;">{{$report->noi_dung}}</span></th>
      
    </tr>
    <tr>
      <td></td>
      <td></td>
      <td></td>
      <th scope="row">Thời gian :&nbsp;&nbsp;&nbsp;&nbsp;<span style="">{{date("d-m-Y @@ H:i:s", strtotime($report->created_at))}}</span></th>
      
    </tr>
    
   
    
  </tbody>
</table>
<div class="row">
  <div class="col-md-2">
  </div>
  @if($report->status ===2)
  <div class="col-md-3">
    <p style="color: green">OK</p>
</div>
@else
<div class="col-md-3">
    <a href="admin/Report/xuli/{{$report->id}}"> Xử lí</a>
</div>

  @endif
  
  @if($room->status ===3)
    <div class="col-md-3">
    <p>Đã Khoá</p>
  </div>
  @else
  <div class="col-md-3">
    <a href="admin/Room/lock/{{$room->id}}">Khoá Bài</a>
  </div>
  @endif
  
</div>
@endforeach
 @endsection