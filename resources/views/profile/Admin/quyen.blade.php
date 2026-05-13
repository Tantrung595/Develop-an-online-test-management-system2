          @extends('profile/index')
          @section('content')       

  <h2 id="cv">
  	  @foreach(Auth::user()->decentralization as $key1)
  	  {{$key1->name}}
  @endforeach
  	
  </h2>
  @foreach(Auth::user()->setdecentralization1 as $key)

  @endforeach
  <?php 
function Check($id)
{
	if($id != 1)
	{
		$a ='<i class="fa fa-check" aria-hidden="true"></i>';
	}else
	{
		$a ='<i class="fa fa-times" aria-hidden="true"></i>';
	}
	return $a;
}
  ?>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Quyền</th>
        <th>Đọc</th>
        <th>Sửa</th>
        <th>Thêm</th>
        <th>Mở khóa</th>
        <th>Khóa/Xóa</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td>Bài viết</td>
        <td>{!!Check($key->read_post)!!} </td>
        <th>...</th>
        <th>...</th>
        <td>{!!Check($key->unPost)!!}</td>
        <td>{!!Check($key->post_status)!!}</td>

 
      </tr>
      <tr>
        <td>Báo cáo</td>
        <td>{!!Check($key->RP_read)!!} </td>
        <td>{!!Check($key->RP_status)!!}</td>
        <td>...</td>
        <td>...</td>
        <td>...</td>
        
      </tr>
      <tr>
        <td>Tài khoản người dùng</td>
        <td>{!!Check($key->read_account_user)!!} </td>
        <td>{!!Check($key->update_user)!!}</td>
        <td>...</td>
        <td>{!!Check($key->unBlock_account)!!}</td>
        <td>{!!Check($key->block_account_user)!!}</td>
      </tr>
      <tr>
        <td>Tài khoản quản trị</td>
        <td>...</td>
        <td>...</td>
        <td>{!!Check($key->AddAccount)!!}</td>
        <td>...</td>
        <td>{!!Check($key->block_account)!!}</td>

      </tr>
      <tr>
        <td>Phân quyền</td>
        <td>...</td>
        <td>...</td>
        <td>{!!Check($key->decentralization)!!}</td>
        <td>...</td>
        <td>...</td>
      </tr>
      <tr>
        <td>Tiện nghi</td>
        <td>...</td>
        <td>{!!Check($key->change_tien_nghi)!!}</td>
        <td>{!!Check($key->add_tien_nghi)!!} </td>
        
       
        <td>...</td>
        <td>{!!Check($key->del_tien_nghi)!!}</td>
      </tr>
      <tr>
        <td>Chức vụ</td>
        <td>...</td>
        <td>{!!Check($key->change_cv)!!}</td>
        <td>{!!Check($key->add_cv)!!} </td>
        
        
        <td>...</td>
        <td>{!!Check($key->del_cv)!!}</td>
      </tr>
      <tr>
        <td>Hình ảnh</td>
<td>...</td><td>...</td><td>...</td><td>...</td>
        <td>{!!Check($key->del_img)!!}</td>
      </tr>
      <tr>
        <td>Thống kê</td>
        <td>...</td>
        <td>{!!Check($key->thongke)!!}</td>
<td>...</td><td>...</td><td>...</td>      
</tr>
    </tbody>
  </table>		

@php
// $data[]='';
// foreach (Auth::user()->setdecentralization1 as $key) {
// 	$data[] =$key;
// }
    	$coll1 = json_encode(Auth::user()->setdecentralization1, true);
    	echo '<div style="display: none;" id="allData" >' .$coll1. '</div>';
@endphp
<script type="text/javascript">
</script>

@endsection