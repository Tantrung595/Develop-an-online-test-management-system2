@extends('admin/index')
@section('noidung')
<style type="text/css">
	#st1{
		color: blue;
	}
	#st2{
		color: green;
	}
	#st3{
		color: orange;
	}
	#st4{
		color: red;
	}
	#loadMore{
		display: inline-block;
	    background: #248332;
	    max-width: 390px;
	    width: 100%;
	    color: #fff !important;
	    text-align: center;
	    margin-bottom: 20px;
	    left: 50%;

	}
</style>
@php
	function doimau($str,$tukhoa)
	{
		return str_replace($tukhoa, "<span style='color:red'>$tukhoa</span>", $str);
	}
@endphp




<h1>Từ Khóa <span id="tukhoa" style="color: red">{{$tukhoa}}</span></h1>
{{-- {!! doimau($valueRoom->id ,$tukhoa) !!} --}}
<h3>Danh sách các phòng<span style="float: right;" id="st2" class="countRoom">{{$CountRoom}}</span></h3>
<table class="table">
  <thead>
    <tr id="top">
      <th scope="col">#</th>
      <th style="width: 500px" scope="col">Địa Chỉ</th>
      
      <th scope="col">Tiêu đề</th>
      <th scope="col">Trạng thái</th>
    </tr>
  </thead>
  <tbody id="Room">

  </tbody>
</table>
<div class="container">
	<div class="row" >
		<div class="col-md-4"style="left: 35%">
			<button class="btn btn-success" onclick="Loadmore(this)" value="Room" id="loadMoreRoom">Load</button>
		</div>
	</div>
</div>
{{-- end room --}}
<h3>Dánh sách Người dùng <span style="float: right;" id="st2" class="countUser">{{$CountUser}}</span></h3>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Họ và tên</th>
      <th scope="col">Số điện thoại</th>
      <th scope="col">Mail</th>
      <th scope="col">Chức vụ</th>
      <th scope="col" >Tình trạng</th>
    </tr>
  </thead>
  <tbody id="User">

  </tbody>
</table>
<div class="container">
	<div class="row" >
		<div class="col-md-4"style="left: 35%">
			<button class="btn btn-success" onclick="Loadmore(this)" value="User" id="loadMoreUser">Load</button>
		</div>
	</div>
</div>
{{-- end User --}}
<h3>Dánh sách Report<span style="float: right;" id="st2"  class="countRP">{{$CountRP}}</span></h3>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Nội dung</th>
      <th scope="col">Tình trạng</th>
      <th scope="col">View</th>
    </tr>
  </thead>
  <tbody id="RP">

  </tbody>
</table>
<div class="container">
  <div class="row" >
    <div class="col-md-4"style="left: 35%">
      <button class="btn btn-success"onclick="Loadmore(this)" value="RP" id="loadMoreRP">Load</button>
    </div>
  </div>
</div>
{{-- end RP --}}
<h3>Dánh sách booking <span style="float: right;" id="st2"  class="countbooking">{{$Countbooking}}</span></h3>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Date</th>
      <th scope="col">Tình trạng</th>
    </tr>
  </thead>
  <tbody id="booking">

  </tbody>
</table>
<div class="container">
  <div class="row" >
    <div class="col-md-4"style="left: 35%">
      <button class="btn btn-success"onclick="Loadmore(this)" value="booking" id="loadMoreBooking">Load</button>
    </div>
  </div>
</div>
{{-- end booking --}}
<script type="text/javascript">
  var tukhoa1 = $('#tukhoa').text();
  $(document).ready(function(){
    var tukhoa = $('#tukhoa').text();
    var sl = 5;
    Search(tukhoa ,sl);

  });
function Loadmore(giatri)
{
  var tukhoa = $('#tukhoa').text();
  var id = giatri.id;
  var name = giatri.value;
  var id_1 = "#"+id;
  var rows= $('#'+name+' tr').length;
  $('#'+name).empty();
  console.log(id_1);
  SearchLoad(tukhoa,rows+5,name);
}  
function Search(tukhoa , sl , value)
{
        $.get("admin/SearchAjaxe/"+tukhoa+"/"+sl+"/"+value+"",function(data){
          console.log(data);
        Loop(data);
        });
}
function SearchLoad(tukhoa , sl , value)
{
        $.get("admin/SearchAjaxe1/"+tukhoa+"/"+sl+"/"+value+"",function(data){
          console.log(data);
        Loop(data);
        });
}
function Loop(data)
{
  if(data.code ==1)
        {
          if(data.Room != null)
          {
            LoopRoom(data);
          }
          if(data.User != null)
          {
            LoopUser(data);
          }
          if(data.RP != null)
          {

            LoopRP(data);
          }
          if(data.booking != null)
          {

            Loopbooking(data);
          }
          
          
          
          
          




        }
        if(data.code == -1)
        {
          alert('Lỗi xảy ra !! Hãy thử lại');
        }
}
function LoopRoom(data)
{
          var countRoom = $('.countRoom').text();
          
          var tdbodyRoom = $('#Room');
          var iRoom = 0;
          data.Room.forEach(function(value){
            iRoom1 = iRoom++;
          tdbodyRoom.append("<tr>");
            tdbodyRoom.append("<td><a href='admin/Room/edit/"+value.id+"'>"+iRoom+"</a></td>");
            tdbodyRoom.append("<td><a href='admin/Room/edit/"+value.id+"'>"+value.address+"</a></td>");
            tdbodyRoom.append("<td><a href='admin/Room/edit/"+value.id+"'>"+value.title+"</a></td>");
            if(value.status == 1)
            {
              tdbodyRoom.append("<td id='st1'>Chưa duyệt</td>");
            }
            if(value.status == 2)
            {
              tdbodyRoom.append("<td id='st2'>Ok</td>");
            }
            if(value.status == 3)
            {
              tdbodyRoom.append("<td id='st3'>Block</td>");
            }
            if(value.status == 4) 
            {
              tdbodyRoom.append("<td id='st4'>Đã xoá</td>");
            }
            if(value.status == 5) 
            {
              tdbodyRoom.append("<td id='st4'>Đã từ chối duyệt bài</td>");
            }
            
          tdbodyRoom.append("</tr>");
          var rowsRoom= $('#Room tr').length;
          console.log(countRoom);
          console.log(rowsRoom);
          if(countRoom == rowsRoom)
          {
            $('#loadMoreRoom').remove();
          }
          });
}
function LoopUser(data)
{
          var countUser = $('.countUser').text();
          var tdbodyUser = $('#User');
          var iUser=0;

          data.User.forEach(function(value1){
            // var changename=doimauJS(tukhoa1,value1.FullName);
            // console.log(changename);
            iUser1=iUser++;
            tdbodyUser.append("<tr>");
              tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"'>"+iUser+"</a></td>");
              tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"'>"+value1.FullName+"</a></td>");
              tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"'>"+value1.phone+"</a></td>");
              tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"'>"+value1.email+"</a></td>");
              if(value1.lv ==1)
              {
                 tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"' id='st1'>Người đi thuê</a></td>");
              }
              if(value1.lv ==2)
              {
                tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"' id='st3'>Quản trị viên</a></td>");
              }
              if(value1.lv ==3)
              {
                tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"' id='st2'>Người cho thuê</a></td>");
              }
              //status
              if(value1.status ==1)
              {
                 tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"' id='st2'>Ok</a></td>");
              }
              if(value1.status ==2)
              {
                tdbodyUser.append("<td><a href='admin/User/view/"+value1.id+"' id='st4'>Bị khoá</a></td>");
              }
            tdbodyUser.append("</tr>");
            var rowsUser= $('#User tr').length;
            // console.log(rowsUser);
            console.log(countUser);
            if( rowsUser == countUser)
            {
               $('#loadMoreUser').remove();
            }
          });
}
function LoopRP(data)
{
  var tdbodyRP = $('#RP');
  var iRP=0;
  var countRP = $('.countRP').text();
            data.RP.forEach(function(value2){
              iRP1=iRP++;
                        var date = new Date(value2.created_at);
                        var month = date.getMonth()+1;
                        var year = date.getFullYear();
                        var day = date.getDate();
                        var coverday=day +"/"+ month +"/"+ year;
            tdbodyRP.append("<tr>");
              tdbodyRP.append("<td><a href='admin/Report/viewRP/"+value2.id+"'>"+iRP+"</a></td>");
              tdbodyRP.append("<td><a href='admin/Report/viewRP/"+value2.id+"'>"+coverday+"</a></td>");
              tdbodyRP.append("<td><a href='admin/Report/viewRP/"+value2.id+"'>"+value2.noi_dung+"</a></td>");
              if(value2.status ==1)
              {
                tdbodyRP.append("<td id='st4'>Chưa xử lí</td>");
              }else
              {
                tdbodyRP.append("<td id='st2'>Đã xử lí</td>");
              }
              if(value2.read_report ==1)
              {
                tdbodyRP.append("<td id='st1'>Chưa xem</td>");
              }else
              {
                tdbodyRP.append("<td id='st2'>Đã xem</td>");
              }
            tdbodyRP.append("</tr>");
          var rowsRP = $('#RP tr').length;
          if(countRP == rowsRP)
          {
            $('#loadMoreRP').remove();
          }

          });
}
function Loopbooking(data)
{
  var tdbodybooking = $('#booking');
  var ibooking=0;
  var countbooking = $('.countbooking').text();
            data.booking.forEach(function(value3){
                        var date = new Date(value3.created_at);
                        var month = date.getMonth()+1;
                        var year = date.getFullYear();
                        var day = date.getDate();
                        var coverday=day +"/"+ month +"/"+ year;
                        var today = new Date();
              ibooking1=ibooking++;
              tdbodybooking.append("<tr>");
                tdbodybooking.append("<td><a href='admin/booking/view/"+value3.id+"'>"+ibooking+"</a></td>");
                tdbodybooking.append("<td><a href='admin/booking/view/"+value3.id+"'>"+coverday+"</a></td>");
                if(value3.status ==1)
                {
                  if(date < today)
                  {
                    tdbodybooking.append("<td id='st3'>Hết hạn</td>");
                  }else
                  {
                    tdbodybooking.append("<td id='st1'>Đang tiến hành</td>");
                  }
                  
                }
                if(value3.status ==2)
                {
                  tdbodybooking.append("<td id='st2'>Thành công</td>");
                }
                if(value3.status ==3)
                {
                  tdbodybooking.append("<td id='st4'>Đã huỷ</td>");
                }
              tdbodybooking.append("</tr>");
              var rowsbooking = $('#booking tr').length;
              if(countbooking == rowsbooking)
              {
                $('#loadMoreBooking').remove();
              }
          });
}
function doimauJS(chinh , tukhoa)//chinhs laf chuổi gốc , phụ là chuổi sẽ thay đổi
{
  return chinh.replace(tukhoa,"<span style='color:red'>"+tukhoa+"</span>");
}
</script>
@endsection
