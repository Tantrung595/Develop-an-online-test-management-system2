@extends('User/index')
@section('content')
<br>
<div class="col-md-12">
  @php
  //var_dump(session('thongbao1'));
  @endphp
  @if($code == 1)
  <div class="alert alert-danger">
    {{$message}}
  </div>
  @endif
</div>
  @if($code == 2)
  <div class="alert alert-success">
    {{$message}}
  </div>
  @endif
  @if($code == 3)
  <div class="alert alert-danger">
    {{$message}}
  </div>
  @endif
  <a href="Home/Index">Quay về trang chủ</a>
@endsection