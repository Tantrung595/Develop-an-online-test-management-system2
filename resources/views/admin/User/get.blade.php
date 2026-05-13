@extends('admin/index')
@section('noidung')
<div class="agile-grids">	
				<!-- tables -->

				<div class="agile-tables">
					<div class="w3l-table-info">
					  <h2>Danh sách người dùng</h2>
					  	
					  				                  @if(session('thongbao'))
                      <div class="alert alert-danger">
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
						        <th>Tên đăng nhập</th>
						        <th>Họ và Tên</th>
						        <th>Số điện thoại</th>
						        <th>Email</th>
						        <th>Chức vụ</th>
						        <th>Tình Trạng</th>
						        <th>View/Edit</th>
						      </tr>
						    </thead>
						    <tbody>
						    @foreach($user as $u)	
						    <tr>
						       <td>{{$u->id}}</td>
						       <td>{{$u->name}}</td>
						       <td>{{$u->FullName}}</td>
						       <td>{{$u->phone}}</td>
						       <td>{{$u->email}}</td>
						       @if($u->lv == 1)
						       
						       	<td style="color: green">Người đi thuê</td>
						       @else
						       
						       	<td style="">Người Cho thuê</td>
						       
						       @endif
						       @if($u->status === 1)
						       	<td style="color: green">OK</td>
						       @else
						       <td style="color: red">Đã Khoá</td>
						       @endif
						       
						       <td><a href="admin/User/view/{{$u->id}}">View</a></td>
						    </tr>
						    @endforeach
						    </tbody>
						  </table>
						  {{$user->links()}}
					</div>
				</div>
</div>
@endsection