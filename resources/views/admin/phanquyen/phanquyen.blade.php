@extends('admin/index')
@section('noidung')
<style type="text/css">
  tr{
    border-bottom: solid 1px;
  }
</style>

<div style="margin-top: 10px;">
	<div class="col-md-3">
		
	</div>
	@foreach($value->chucvu as $cv)
	<div class="col-md-3">
	
    @php 
    $idAdmin = $cv->id;
    $chucvu =$cv->name;
    @endphp
	</div>

	@endforeach



</div>
                  @if(session('thongbao'))
                      <div  class="alert alert-danger">
                        <p id="message"></p>
                      </div>
                  @endif
<div class="col-md-4"></div>
<div class="col-md-4">
  <table style="max-width: 390px" class="table">
  <thead>
    <tr>
      <th scope="col" style="width: 300px"><span style="color: blue">{{$chucvu}}</span></th>
      <th scope="col">Check</th>

    </tr>
  </thead>
  <tbody id="fromCheck">
    <tr>
      <th scope="row">Đọc bài viết</th>
      @if($value->read_post ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="read_post" class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="read_post" class="btn-danger">Tắt</button></td>
      @endif
      
    </tr>
    <tr>
      <th scope="row">Khoá bài viết</th>
      @if($value->post_status ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="post_status"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="post_status"class="btn-danger">Tắt</button></td>
      @endif
      
    </tr>
    <tr>
      <th scope="row">Mở bài viết</th>
      @if($value->unPost ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="unPost"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="unPost"class="btn-danger">Tắt</button></td>
      @endif
      
    </tr>
    <tr>
      <th scope="row">Xem báo cáo</th>
      @if($value->RP_read ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="RP_read"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="RP_read"class="btn-danger">Tắt</button></td>
      @endif
      
     
    </tr>
    <tr>
      <th scope="row">Duyệt báo cáo</th>
      @if($value->RP_status ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="RP_status"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="RP_status"class="btn-danger">Tắt</button></td>
      @endif
      
    </tr>
    <tr>
      <th scope="row">Xem tài khoản User</th>
      @if($value->read_account_user ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="read_account_user"class="btn-success"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="read_account_user"class="btn-danger">Tắt</button></td>
      @endif
      
     
    </tr>
    <tr>
      <th scope="row">Cập nhật khoản User</th>
      @if($value->update_user ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="update_user"class="btn-success"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="update_user"class="btn-danger">Tắt</button></td>
      @endif
      
     
    </tr>
    <tr>
      <th scope="row">Khoá tài khoản User</th>
      @if($value->block_account_user ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="block_account_user"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="block_account_user"class="btn-danger">Tắt</button></td>
      @endif
      
    </tr>
    <tr>
      <th scope="row">Mở khóa tài khoản User</th>
      @if($value->unBlock_account ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="unBlock_account"class="btn-success"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="unBlock_account"class="btn-danger">Tắt</button></td>
      @endif
      
     
    </tr>
    <tr>
      <th scope="row">Thêm tài khoản quản trị</th>
      @if($value->AddAccount ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="AddAccount"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="AddAccount"class="btn-danger">Tắt</button></td>
      @endif
    </tr>
    <tr>
      <th scope="row">Khoá tài khoản quản trị</th>
      @if($value->block_account ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="block_account"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="block_account"class="btn-danger">Tắt</button></td>
      @endif
      
    </tr>
    <tr>
      <th scope="row">Phân quyền</th>
      @if($value->decentralization ===1)
      <td><button onclick="onChange(this)" value="{{$value->id}}" id="decentralization"class="btn-success">Bật</button></td>
      @else
      <td><button onclick="offChange(this)" value="{{$value->id}}" id="decentralization"class="btn-danger">Tắt</button></td>
      @endif
    </tr>
  </tbody>

</table>
</div> 
<div class="col-md-4"></div>                   


<script type="text/javascript">
function onChange(value)
{
  // alert(value.value);
  // console.log(value.id);
      $.get("admin/phan-quyen/unblock/"+value.id+"/"+value.value+"",function(data){
        if(data.code ==1)
        {
          console.log(data.code);
          $('#'+value.id).empty();
          $('#'+value.id).text("Tắt");
          document.getElementById(value.id).className = "btn-danger";       
          $("#"+value.id).attr("onclick","offChange(this)");

        }
        if(data.code == -1)
        {
          alert('Bạn không đủ quyền');
        }
    });
}
function offChange(value)
{
  $.get("admin/phan-quyen/block/"+value.id+"/"+value.value+"",function(data){
        if(data.code ==1)
        {
          console.log(data.code);
          $('#'+value.id).empty();
          $('#'+value.id).text("Bật");
          document.getElementById(value.id).className = "btn-success";       
          $("#"+value.id).attr("onclick","onChange(this)");
        }
        if(data.code == -1)
        {
          alert('Bạn không đủ quyền');
        }
    });
}
</script>
@endsection