@extends('admin/index')
@section('noidung')
<h3>Thông tin tài khoản #{{$user->id}}@if($user->status===2)&nbsp;&nbsp;&nbsp;&nbsp;<span style="color: red;">Đang khoá</span>@endif</h3>
				@if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  @endif
                  @if(session('thongbao'))
                      <div class="alert alert-success">
                        {{session('thongbao')}}
                      </div>
                  @endif
                              @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        
                         @foreach($errors->all() as $er)
                        {{$er}}<br>
                        @endforeach 
                      </div>
                    
                  @endif
	<table class="table">
    <thead>
    </thead>
    <tbody>
    	<form action="admin/User/edit/{{$user->id}}" method="post">
    		<input type="hidden" name="_token" value="{{csrf_token()}}"/>
      <tr>
        <td>Tên đăng nhập</td>
        
        <td>{{$user->name}}</td>
      </tr>
      <tr>
        <td>Họ Và Tên</td>
                <td><input style="width: 70%"  type="text" name="fullname" value="{{$user->FullName}}"></td>
      </tr>
      <tr>
        <td>Ngày Sinh</td>
        
        <td colspan=""><input style="width: 70%" type="date" name="date" value="{{$user->date}}"></td>
      </tr>
      <tr>
        <td>Email</td>
        
        <td colspan=""><input style="width: 70%" type="email" name="email" value="{{$user->email}}"></td>
        <td></td>
        <td></td>
        <td></td>
      </tr>
      <tr>
        <td>Phone</td>
        
        <td colspan=""><input style="width: 70%" type="text" name="phone" value="{{$user->phone}}"></td>
      </tr>
      <tr>
        <td></td>
        
        <td colspan=""><input style="width: 70%" type="submit" name="" value="Cập Nhật"></td>
      </tr>
      </form>
      @if($user->status ===1)
      <tr>
        <td><a href=""></a></td>
        
        <td><a href="admin/User/lock/{{$user->id}}">Khoá Tài khoản</a></td>
      </tr>
      @else
      <tr>
        <td><a href=""></a></td>
        
        <td><a href="admin/User/unlock/{{$user->id}}">Mở Khoá</a></td>
      </tr>
      @endif
      

    </tbody>
  </table>
@endsection