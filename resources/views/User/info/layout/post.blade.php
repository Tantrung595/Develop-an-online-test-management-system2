@extends('User/info/index')
@section('data')

	<table class="table table-bordered">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Tiêu Đề</th>
        <th scope="col">Địa Chỉ</th>
        <th scope="col">Giá</th>
        <th scope="col">Số phòng</th>
        <th scope="col">Tính trạng</th>
        @foreach($room as $r)
        @endforeach

        
        
      </tr>
    </thead>
    <tbody>
      <?php $a =1; ?>
      @foreach($room as $r)
      <tr>
        <th scope="row">{{$a++}}</th>
        <td><a style="color: black" href="info/User/Edit/{{$r->id}}">{{$r->title}}</a></td>
        <td><a style="color: black" href="info/User/Edit/{{$r->id}}">{{$r->address}}</a></td>
        <td>{{$r->price}}</td>
        <td>{{$r->soluong}}</td>
        @if($r->status ==1)
        <td style="color: blue;">Chưa Duyệt</td>
        <td><a href="info/User/Edit/{{$r->id}}"><i class="fas fa-edit"></i></a></td>
        @endif
        @if($r->status ==2)
        <td style="color: #7cbd1e;">OK</td>
        <td><a href="info/User/Edit/{{$r->id}}"><i class="fas fa-edit"></i></a></td>
        @endif
        @if($r->status ==3)
        <td style="color: red;">Đã Khoá</td>
        @endif
        @if($r->status ==5)
        <td style="color: red;">Đã Từ chối duyệt</td>
        @endif
        
      </tr>
      @endforeach
    </tbody>
  </table>
  {{$room->links()}}

@endsection