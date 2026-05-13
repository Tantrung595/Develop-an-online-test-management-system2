@extends('admin/index')
@section('noidung')
<style type="text/css">
	.decentralization{
		text-align: left;
	}
</style>
{{-- modal 2 --}}
<div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>

                </button>
                 <h4 class="modal-title" id="myModalLabel">Thông tin quản trị</h4>

            </div>
            <div class="modal-body">
                <div role="tabpanel">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li id="tien_nghi1" role="presentation" class="active"><a onclick="getvalueTT(1,'showtn')" href="#uploadTab1" aria-controls="uploadTab1" role="tab" data-toggle="tab">Thông tin và chức vụ</a>

                        </li>
                        <li id="cv1" role="presentation"><a id="GetPQ1" href="#browseTab1" aria-controls="browseTab1" role="tab" data-toggle="tab">Phân quyền theo tài khoản</a>

                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div style="margin-top:10px " class="tab-content">
                      {{-- phần danh cho tiện nghi --}}
                        <div role="tabpanel" class="tab-pane active" id="uploadTab1">
                        <table class="table">
                <thead>
                  <tr>
                    <td colspan="2" style="text-align: center;"><b>Thông tin người quản trị</b></td>

                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <th>Họ và tên</th>
                    <td id="FullNamePOP"></td>                  
                  </tr>
                  <tr>
                    <th>Số điện thoại</th>
                    <td id="SDTPOP"></td>                 
                  </tr>
                  <tr>
                    <th>Email</th>
                    <td id="EMAILPOP"></td>                 
                  </tr>
                  <tr>
                    <th>Ngày tạo</th>
                    <td id="DATEPOP"></td>                  
                  </tr>
                  <tr>
                    <th>Chức vụ</th>
                    <td id="CVPOP">
                      
                    </td>                 
                  </tr>
                </tbody>
              
            </table>
                                  <div class="modal-footer">
                        <button type="button" class="btn btn-success" id="updateCV-btn" style="float: left;">Update</button>
                          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                      </div>  
                      </div>
                      {{-- phần danh cho chức vụ --}}
                        <div role="tabpanel" class="tab-pane" id="browseTab1">
                          <table class="table">
                <thead>
                  <tr>
                    <th scope="col">Quyền truy cập</th>
                    <th scope="col">Bật tắt</th>
                    
                  </tr>
                </thead>
                <tbody id="trPQ1">
                  <tr>
                    <td>Bài đăng</td>
                    <td><input id="checkbox1" name="checkboxxxx" type="checkbox" value="post"></td> 
                  </tr>
                  <tr>
                    <td>Tài khoản</td>
                    <td><input id="checkbox2" name="checkboxxxx" type="checkbox" value="account"></td> 
                  </tr>
                  <tr>
                    <td>Booking</td>
                    <td><input id="checkbox3" name="checkboxxxx" type="checkbox" value="booking" ></td> 
                  </tr>
                  <tr>
                    <td>Báo cáo</td>
                    <td><input id="checkbox4" name="checkboxxxx" type="checkbox" value="report"></td> 
                  </tr>
                  <tr>
                    <td>Thống kê</td>
                    <td><input id="checkbox5" name="checkboxxxx" type="checkbox" value="thongke" ></td> 
                  </tr>
                  <tr>
                    <td>Phân quyền</td>
                    <td><input id="checkbox6" name="checkboxxxx" type="checkbox" value="phanquyen"></td> 
                  </tr>                                
                  <tr>
                    <td>Quản lý ảnh</td>
                    <td><input id="checkbox7" name="checkboxxxx" type="checkbox" value="quanlyanh"></td> 
                  </tr>                   
                </tbody>
            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
{{-- end modal 2 --}}
  <div class="modal fade" id="myModal" role="dialog">
    <div class="modal-dialog modal-sm">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal">&times;</button>
          <h4 class="modal-title">Thêm tài khoản quản trị</h4>
        </div>
                    @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        @foreach($errors->all() as $er)
                        {{$er}}<br>
                        
                        @endforeach 

                      </div>
                    <script type="text/javascript">
                      alert('có lỗi xảy ra !! xin thử lại');
                      
                    </script>
                    @endif
        <div class="modal-body">
            <form action="admin/phan-quyen/created_account" method="POST" enctype="multipart/form-data"﻿>
              <input type="hidden" name="_token" value="{{csrf_token()}}"/>
              <div class="form-group">
                <label for="usr">Tên đăng nhập:</label>
                <input type="text" class="form-control" name="name" id="usr">
              </div>
              <div class="form-group">
                <label for="usr">Họ và tên:</label>
                <input type="text" class="form-control" name="FullName" id="usr">
              </div>
              <div class="form-group">
                <label for="pwd">Password:</label>
                <input type="password" class="form-control" name="pas" id="pwd">
              </div>
              <div class="form-group">
                <label for="pwd">email:</label>
                <input type="email" class="form-control" name="email" id="pwd">
              </div>
              <div class="form-group">
                <label for="pwd">Số điện thoại:</label>
                <input type="text" class="form-control" name="phone" id="pwd">
              </div>
              <div class="form-group">
                <label for="pwd">Ngày sinh:</label>
                <input type="date" class="form-control" name="date" id="pwd">
              </div>
              <div class="form-group">
                <label for="pwd">Chức vụ:</label>
                <select name="code" id="offer-types" class="form-control d-block rounded-0">
                  <option value="0">----Chức vụ-----</option>
                  @foreach($decentralization as $ValueSetdecentralization)
                                        <option value="{{$ValueSetdecentralization->id}}">{{$ValueSetdecentralization->name}}</option>
                  @endforeach

                                        
                  </select>
              </div>

                <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                  <button type="submit" style="float: left;" type="button" class="btn btn-success">Tạo</button>
                </div>

            </form>
        </div>

      </div>
    </div>
  </div>
{{-- Phan quyen --}}
{{-- <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">First</th>
      <th scope="col">Last</th>
      <th scope="col">Handle</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Mark</td>
      <td>Otto</td>
      <td>@mdo</td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Jacob</td>
      <td>Thornton</td>
      <td>@fat</td>
    </tr>
    <tr>
      <th scope="row">3</th>
      <td>Larry</td>
      <td>the Bird</td>
      <td>@twitter</td>
    </tr>
  </tbody>
</table> --}}
<style type="text/css">
</style>
<div id="myModalPQ" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title" id="CV_Title"></h4>
      </div>
      <div class="modal-body" id="">
          <table class="table">
            <thead>
              <tr>
                <th scope="col">Menu</th>
                <th scope="col">On/Off</th>

              </tr>
          </thead>
            <tbody id="PQ_body">
              
            </tbody>
          </table>       
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
{{-- end phan quyen --}}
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
<table  class="table decentralization" >
  <button style="margin: 10px 0px 10px 0px" class="btn btn-info" data-toggle="modal" data-target="#myModal">Thêm tài khoản quản trị</button>
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Full Name</th>
      <th scope="col">Chức vụ</th>
      <th scope="col">Phone</th>
      <th scope="col">Mail</th>
      <th scope="col">Date</th>
      <th scope="col">Tình trạng</th>
      <th scope="col">Set/Block</th>
    </tr>
  </thead>
  <tbody>
    <?php 
    $NameCV ="";
    ?>
  	@foreach($user as $value)

      @php
        foreach($value->decentralization as $chucvu)
        {
          $NameCV =$chucvu->name;
        }      
      @endphp
  	<tr>
      <th scope="row">{{$value->id}}</th>
      <td onclick="abcd(this)" data-id="{{$value->id}}" data-name="{{$value->FullName}}" data-CV="{{$NameCV}}" data-phone="{{$value->phone}}" data-email="{{$value->email}}" data-date="{{date("d-m-Y", strtotime($value->created_at))}}">{{$value->FullName}}</td>
      <td onclick="abcd(this)" data-id="{{$value->id}}" data-name="{{$value->FullName}}" data-CV="{{$NameCV}}" data-phone="{{$value->phone}}" data-email="{{$value->email}}" data-date="{{date("d-m-Y", strtotime($value->created_at))}}">
        {{$NameCV}}

      </td>
      <td onclick="abcd(this)" data-id="{{$value->id}}" data-name="{{$value->FullName}}" data-CV="{{$NameCV}}" data-phone="{{$value->phone}}" data-email="{{$value->email}}" data-date="{{date("d-m-Y", strtotime($value->created_at))}}">{{$value->phone}}</td>
      <td onclick="abcd(this)" data-id="{{$value->id}}" data-name="{{$value->FullName}}" data-CV="{{$NameCV}}" data-phone="{{$value->phone}}" data-email="{{$value->email}}" data-date="{{date("d-m-Y", strtotime($value->created_at))}}">{{$value->email}}</td>
      <td>{{date("d-m-Y", strtotime($value->created_at))}}</td>
      
        @if($value->status == 1)
        <td style="color: green" id="status_{{$value->id}}">{{"OK"}}</td>
        
        @else
        <td style="color: red" id="status_{{$value->id}}">{{"Block"}}</td>
        @endif
      <td><a><i onclick="GetPQ({{$chucvu->id}})" style="cursor: pointer;" class="fa fa-code-fork"></i> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</a><button id="btn_{{$value->id}}" class="btn-danger" onclick="block({{$value->id}})"><i class="fa fa-close "></i></button></td>
    </tr>

    @endforeach
  </tbody>
</table>
{{-- phaan quyen --}}
<script type="text/javascript">
  //bật tắt button
  $(function(){

    // $('#toggle-event').change(function() {
    //   if($(this).prop('checked'))
    //   {
    //     var checked = document.querySelectorAll('[name="employee"]:checked');
    //   }else
    //   {
    //     console.log('Đã tắt');
    //   }
      
    // })
      $('input[id^="checkbox"]').click(function () {
           var a = $(this).val();

           var idusser = $('#cv1').data('iduser');
        if ($(this).prop('checked')) {

           $.get("admin/UpdatePQ-user/checked/"+idusser+"/"+a,function(request){
            alert(request.mess);
           });
        }
        else {        
           $.get("admin/UpdatePQ-user/Unchecked/"+idusser+"/"+a,function(request){
            alert(request.mess);
           });        
        }
      });
      
  });

  function updateCV(id)
  {
    var b =document.getElementById('selectCVPOP1123123123').value;
    $.get("admin/updateCV/"+id+"/"+b,function(request){
      if(request.code == 1)
      {
        alert(request.mess);
        location.reload();
      }else
      {
        alert(request.mess);
        location.reload();
      }
    });
  }
  function abcd(value)
  {
    var id =$(value).data('id');
    var name=$(value).data('name');
    var CV = $(value).data('cv') +"<a style='cursor:pointer;' onclick='changeCVPOP()'>  Thay đổi</a>";
    var phone =$(value).data('phone');
    var email =$(value).data('email');
    var date =$(value).data('date');
    $('#FullNamePOP').text(name);
    $('#CVPOP').html(CV);
    $('#SDTPOP').text(phone);
    $('#EMAILPOP').text(email);
    $('#DATEPOP').text(date);
    $('#updateCV-btn').attr('onclick','updateCV('+id+')');
    $('#cv1').attr('data-iduser',id);
    GetPQ1(id);//gọi từ trang indexx của admin
    $('#myModal2').modal('toggle');
  }
  function changeCVPOP()
  {
//
    var tdid=$('#CVPOP');
    tdid.empty();
    tdid.append('<select class="form-control" id="selectCVPOP1123123123" style="width:200px">');
    idSelect=$('#selectCVPOP1123123123');
    $.get("admin/getphanquyen",function(request){
      request.data.forEach(function(value){
          idSelect.append('<option value="'+value.id+'">'+value.name+'</option>');
      });

    });
    tdid.append('</select>');
  }
  function GetPQ(id)
  {
    $.get("admin/phan-quyen/GetIdPQ/"+id+"",function(request){
      console.log(request.phanquyen);
      var nasd = request.phanquyen;
      var chucvu1 = nasd.chucvu;
      var namechucvu = '';
      // console.log(namechucvu);
      chucvu1.forEach(function(giatriiii){
        namechucvu= giatriiii.name;
      });
      $('#CV_Title').text(namechucvu);
      var ab = nasd['id'];
      var tdbody= $('#PQ_body');
      $(tdbody).empty();
      tdbody.append('<tr><td>Đọc bài viết</td>'+CheckPQ(nasd,'read_post')+'</tr>');
      tdbody.append('<tr><td>Khoá bài viết</td>'+CheckPQ(nasd,'post_status')+'</tr>');//post_status
      tdbody.append('<tr><td>Mở khoá bài viết</td>'+CheckPQ(nasd,'unPost')+'</tr>');//unPost
      tdbody.append('<tr><td>Xem Report</td>'+CheckPQ(nasd,'RP_read')+'</tr>');//RP_read
      tdbody.append('<tr><td>Xử lý Report</td>'+CheckPQ(nasd,'RP_status')+'</tr>');//RP_status
      tdbody.append('<tr><td>Xem tài khoản user</td>'+CheckPQ(nasd,'read_account_user')+'</tr>');//read_account_user
      tdbody.append('<tr><td>Sửa khoản user</td>'+CheckPQ(nasd,'update_user')+'</tr>');//update_user
      tdbody.append('<tr><td>KHoá khoản User</td>'+CheckPQ(nasd,'block_account_user')+'</tr>');//block_account_user
      tdbody.append('<tr><td>Mở tài khoản quản trị</td>'+CheckPQ(nasd,'unBlock_account')+'</tr>');//unBlock_account
      tdbody.append('<tr><td>Thêm tài khoản quản trị</td>'+CheckPQ(nasd,'AddAccount')+'</tr>');//AddAccount
      tdbody.append('<tr><td>Khoá tài khoản quản trị</td>'+CheckPQ(nasd,'block_account')+'</tr>');//block_account
      tdbody.append('<tr><td>Phân quyền</td>'+CheckPQ(nasd,'decentralization')+'</tr>');//decentralization
      tdbody.append('<tr><td>Thêm tiện nghi</td>'+CheckPQ(nasd,'add_tien_nghi')+'</tr>');// add_tien_nghi
      tdbody.append('<tr><td>Xoá tiện nghi</td>'+CheckPQ(nasd,'del_tien_nghi')+'</tr>');//del_tien_nghi
      tdbody.append('<tr><td>Sửa tiện nghi</td>'+CheckPQ(nasd,'change_tien_nghi')+'</tr>');//change_tien_nghi
      tdbody.append('<tr><td>Thêm chức vụ</td>'+CheckPQ(nasd,'add_cv')+'</tr>');// add_cv
      tdbody.append('<tr><td>Xoá chức vụ</td>'+CheckPQ(nasd,'del_cv')+'</tr>');//del_cv
      tdbody.append('<tr><td>Sửa chức vụ</td>'+CheckPQ(nasd,'change_cv')+'</tr>');//change_cv
      tdbody.append('<tr><td>Xoá hình ảnh</td>'+CheckPQ(nasd,'del_img')+'</tr>');//del_img
      tdbody.append('<tr><td>Thống kê</td>'+CheckPQ(nasd,'thongke')+'</tr>');// thongke
      $('#myModalPQ').modal('toggle');
    });
  }
  function CheckPQ(data,name)
  {
    var intt = data[name];
    var ketqua = '';
    var id = data['id'];
    if(intt == 0)
    {
      $ketqua ='<td><button class="btn btn-danger" onclick="offChange(this)" value="'+id+'" id="'+name+'">Tắt</button</td>';
    }else
    {
      $ketqua ='<td><button class="btn btn-success" onclick="onChange(this)" value="'+id+'" id="'+name+'">Bật</button</td>';
    }
    return $ketqua;
  }
</script>
<script type="text/javascript">//bật tắt phân quyền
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
          document.getElementById(value.id).className = "btn btn-danger";       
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
          document.getElementById(value.id).className = "btn btn-success";       
          $("#"+value.id).attr("onclick","onChange(this)");
        }
        if(data.code == -1)
        {
          alert('Bạn không đủ quyền');
        }
    });
}  
</script>
<script type="text/javascript">

  function block(id)
  {

    $.get("admin/phan-quyen/block/"+id+"",function(data){
        if(data.code ==0)
        {
          console.log(data.code);
          $('#status_'+id).empty();
          $('#status_'+id).html('Ok');
          $('#status_'+id).css('color',"green");
        }
        if(data.code ==1)
        {
          console.log(data.code);
          $('#status_'+id).empty();
          $('#status_'+id).html('Block');
          $('#status_'+id).css('color',"red");
        }
        if(data.code == -1)
        {
          alert('Bạn không đủ quyền');
        }
    });
  }
</script>
@endsection