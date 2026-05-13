@extends('admin/index')
@section('noidung')
@include('timeago/timeago')
<br>

<div id="ishot">

@if($room1->hot == 2)
<h1>Căn phòng đang hot <button onclick="tathot({{$room1->id}})" class="btn btn-danger">Tắt hot</button></h1>
@else
<button onclick="Bathot({{$room1->id}})" class="btn btn-success">Bật hot</button>
@endif  
</div>

<script type="text/javascript">
  function Bathot(id)
  {
    $.get("admin/Room/addhot/"+id+"",function(requesst){
      if (requesst.code == 2) 
      {
        alert(requesst.mess);
        $('#ishot').empty();
        $('#ishot').append('<h1>Căn phòng đang hot <button onclick="tathot('+id+')" class="btn btn-danger">Tắt hot</button></h1>');
      }

    });
  }
  function tathot(id)
  {
    $.get("admin/Room/bohot/"+id+"",function(requesst){
      if (requesst.code == 1) 
      {
        alert(requesst.mess);
        $('#ishot').empty();
        $('#ishot').append('<button onclick="Bathot('+id+')" class="btn btn-success">Bật hot</button>');

      }      
    })

  }
</script>
<div style="float: left; width: 105%; margin: 0px 0px 50px 0px; background-color: #fff" class="left-content">

     <div style="margin-top: 20px;" class="mother-grid-inner">
      <ul style="margin-top: 20px;" class="nav nav-tabs">
            <li class="active">
              <a style="  color : #000;
  background-color: #428bca;
  padding : 5px 15px;"  href="#1" data-toggle="tab">Thông tin căn phòng #{{$room1->id}}</a>
            </li>
            <li><a style="color : #000;
  background-color: #428bca;
  padding : 5px 15px;" href="#2" data-toggle="tab">Bình luận</a>
            </li>
            <li><a style="color : #000;
  background-color: #428bca;
  padding : 5px 15px;" href="#3" data-toggle="tab">Đánh giá sao</a>
            </li>
      </ul>

            <div class="tab-content ">
              <div class="tab-pane active" id="1">
                
                {{-- phần thông tin bài viết --}}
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
          <?php 
          $countlike=$room1->like->count();
          $countoder=$room1->oder->count();
          $countcmt=$room1->comment->count();
           ?>
<table class="table table-bordered">
  <thead>
    <tr style="">
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">Tiêu Đề</th>
      <th  colspan="">{{$room1->title}}</th>
      <input type="hidden" name="" id="title" value="{{$room1->title}}">
      <input type="hidden" name="" id="address" value="{{$room1->address}}">
      <th scope="row">Người Đăng</th>
      <th colspan="2" >@foreach($room1->User as $name) {{$name->FullName}} @endforeach</th>
    </tr>
    <tr>
      <th scope="row">Địa Chỉ</th>
      <th  colspan="">{{$room1->address}}</th>
      <th scope="row">Loại Hình</th>
      <th  colspan="1">@foreach($room1->Loai_hinh as $name1) {{$name1->name}} @endforeach</th>

      
      
    </tr>
    <tr>
      <th scope="row">Giá</th>
      <th colspan="1">{{number_format($room1->price)}} VNĐ</th>
      <th scope="row">Số điện thoại</th>
      <th colspan="2">{{$name->phone}}</th>
    </tr>
    <tr>
      <th scope="row">Thông Tin</th>
      <th  colspan="">{{$room1->info}}</th>
      <th scope="row">Yêu thích</th>
      <th colspan="2">{{$countlike}}</th>
      
    </tr>
    <tr>
      <th scope="row">Diện tích</th>
      <th  colspan="">{{$room1->area}}/ m2</th>
      <th scope="row">Số lần booking</th>
      <th colspan="2">{{$countoder}}</th>
    </tr>
    <tr>
      <th scope="row">Tiện Nghi</th>
      <th colspan="">{{$room1->tien_nghi}}</th>
      <th scope="row">Số bình luận</th>
      <th colspan="2">{{$countcmt}}</th>
      
    </tr>
    <tr>
      <th scope="row">Date</th>
      <th colspan="">Tạo:          {{date("d-m-Y", strtotime($room1->created_at))}}</th>
      <th scope="row">Update</th>
      <th colspan="2"> {{date("d-m-Y", strtotime($room1->updated_at))}}</th>
      
    </tr>
    <tr>
      <th scope="row">Ảnh minh hoạ</th>
      <th colspan=""><img style="width: 660px; height: 377px;" src="room/{{$room1->img}}"></th>
    </tr>
    <tr>
      <th scope="row">Tình Trạng</th>
            @if($room1->status==3)
              <th><a style="color: red" href=""> Đang Khoá</a></th>
              <th ><a style="" href="admin/Room/unlock/{{$room1->id}}" >Mở Khoá</a></th>
            @endif
            @if($room1->status==1)
              <th ><a style="color: orange;" href="admin/Room/duyet/{{$room1->id}}" >Duyệt</a></th>
              <th>
                <span style="color: black">Không duyệt</span>
              </th>
              <th style="display: inline-flex;"><input class="form-control" style="display: inline-block;" type="text" id="text_noidung" name=""><button onclick="tcRoom({{$room1->id}})"style="display: inline-block;" class="btn btn-danger">Gửi</button></th>
            @else

            @endif
            @if($room1->status==2)
              <th><a style="color: green"> Ok</a></th>
              <th><a style="color: red" href="admin/Room/lock/{{$room1->id}}"> Khoá bài</a></th>
            @endif
            @if($room1->status==4)
              <th><a style="color: red">Đã xoá</a></th>
              <th style="color: red">Người đăng đã xoá bài</th>
            @endif
            @if($room1->status==5)
              <th><a style="color: red">Đã từ chối duyệt</a></th>
            @endif
      
      
    </tr>
    <TR>
      <td></td>
      <td><a href="detail/{{$room1->id}}">Đến bài viết</a></td>
{{--       @if($room1->status == 1)
            <td style="display: inline-flex;"><span style="color: black">Không duyệt</span><input style="display: inline-block;" type="text" id="text_noidung" name=""><button onclick="tcRoom({{$room1->id}})"style="display: inline-block;" class="btn btn-danger">Gửi</button></td>
      @endif --}}

    </TR>
    <tr>
      <h4>Bản Đồ</h4>
      <input type="hidden"  name="lat" id="lat" value="{{{$room1->lat}}}" placeholder="{{$room1->lat}}">
      <input type="hidden"  name="lat" id="lng" value="{{{$room1->lng}}}" placeholder="{{$room1->lng}}">
    <!--The div element for the map -->
    <div style="width: 100%;" id="map"></div>
    @include('googlemap/AllRoom')
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBaqnDUwWOKCUQ8z6YOlNxhN_uGEhtlL8U&libraries=places&callback=initMap"
        async defer></script>
    </tr>
  </tbody>
</table>
                {{-- kết thúc --}}
              </div>
<div  style="margin-top: 20px;" class="tab-pane" id="2">
                {{-- phan cmt --}}
        {{--  --}}
      <?php $a = $room1->comment->count(); ?>
      @if($a ==0)
      Chưa có bình luận nào
      @endif
@foreach($room1->comment as $comment1)
      <?php $a = $comment1->count(); ?>
      @if($a <0)
      Chưa có bình luận nào
      @endif
      <div style="display: inline-block; display: table;" class="media mb-4">
          <img style="width: 50px ; height: 50px; margin-right: 10px;" class="d-flex mr-3 rounded-circle" src="User/{{$comment1->user->img}}" alt="">
          <div style="" class="media-body">
            <h5 style="" class="mt-0">{{$comment1->user->FullName}}<span  style="float: right;margin-right: 30px;">{{time_elapsed_string($comment1->created_at)}}<span style="margin-left: 30px"><button onclick="Offcmt({{$comment1->id}},'comment')">Xóa</button></span></span></h5>
            <p>{{$comment1->noi_dung}}</p>
            @foreach($comment1->kt_comment as $ktComment)
            <div style="margin-left: 50px; display: table;" class="media mt-4">
              <img style="width: 50px ; height: 50px; margin-right: 10px;" class="d-flex mr-3 rounded-circle" src="User/{{$ktComment->user->img}}" alt="">
              <div class="media-body">
                <h5 class="mt-0">{{$ktComment->user->FullName}}<span  style="float: right;margin-right: 30px;"><i >{{time_elapsed_string($ktComment->created_at)}}</i><span style="margin-left: 30px"><button onclick="Offcmt({{$ktComment->id}},'kt_comment')">Xóa</button></span></span></h5>
                <p>{{$ktComment->noi_dung}}</p>
              </div>
            </div>
            @endforeach

          </div>

        </div>
@endforeach        
        {{--  --}}

              </div>
        {{-- Phần đánh giá sao --}}
      <div  style="margin-top: 20px;" class="tab-pane" id="3">
                {{-- phan cmt --}}
        {{--  --}}
        <?php $countRate = $room1->Rate->count();
        ?>
         <?php $count5 = $room1->Rate->where('rate',5)->sum('rate') ?>
         <?php $count51 = $room1->Rate->where('rate',5)->count() ?>
         <?php $count4 = $room1->Rate->where('rate',4)->sum('rate') ?>
         <?php $count41 = $room1->Rate->where('rate',4)->count() ?>
         <?php $count3 = $room1->Rate->where('rate',3)->sum('rate') ?>
         <?php $count31 = $room1->Rate->where('rate',3)->count() ?>
         <?php $count2 = $room1->Rate->where('rate',2)->sum('rate') ?>
         <?php $count21 = $room1->Rate->where('rate',2)->count() ?>
         <?php $count1 = $room1->Rate->where('rate',1)->sum('rate') ?>
         <?php $count11 = $room1->Rate->where('rate',1)->count() ?>
         <?php $tongsao = $count5 + $count4 +$count3+$count2+$count1;

         ?>
         <?php
if($countRate == 0)
{
$countRate=1;
}
          ?>
      <div class="col-sm-3">
        <h4>Tỷ Lệ đánh giá: {{$tongsao/$countRate}}<i style="color:green" class="fa fa-star"></i></h4>
        <div class="pull-left">
          <div class="pull-left" style="width:35px; line-height:1;">
            <div style="height:9px; margin:5px 0;">5 <span class="glyphicon glyphicon-star"></span></div>
          </div>
          <div class="pull-left" style="width:180px;">
            <div class="progress" style="height:9px; margin:8px 0;">
              <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="5" aria-valuemin="0" aria-valuemax="5" style="width: {{$count51*100/$countRate}}%">
              
              </div>
            </div>
          </div>
          <div class="pull-right" style="margin-left:10px;">{{$count51}}</div>
        </div>
        <div class="pull-left">
          <div class="pull-left" style="width:35px; line-height:1;">
            <div style="height:9px; margin:5px 0;">4 <span class="glyphicon glyphicon-star"></span></div>
          </div>
          <div class="pull-left" style="width:180px;">
            <div class="progress" style="height:9px; margin:8px 0;">
              <div class="progress-bar progress-bar-primary" role="progressbar" aria-valuenow="4" aria-valuemin="0" aria-valuemax="5" style="width: {{($count41*100)/$countRate}}%">
              
              </div>
            </div>
          </div>
          <div class="pull-right" style="margin-left:10px;">{{$count41}}</div>
        </div>
        <div class="pull-left">
          <div class="pull-left" style="width:35px; line-height:1;">
            <div style="height:9px; margin:5px 0;">3 <span class="glyphicon glyphicon-star"></span></div>
          </div>
          <div class="pull-left" style="width:180px;">
            <div class="progress" style="height:9px; margin:8px 0;">
              <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="3" aria-valuemin="0" aria-valuemax="5" style="width: {{$count31*100/$countRate}}%">
              
              </div>
            </div>
          </div>
          <div class="pull-right" style="margin-left:10px;">{{$count31}}</div>
        </div>
        <div class="pull-left">
          <div class="pull-left" style="width:35px; line-height:1;">
            <div style="height:9px; margin:5px 0;">2 <span class="glyphicon glyphicon-star"></span></div>
          </div>
          <div class="pull-left" style="width:180px;">
            <div class="progress" style="height:9px; margin:8px 0;">
              <div class="progress-bar progress-bar-warning" role="progressbar" aria-valuenow="2" aria-valuemin="0" aria-valuemax="5" style="width: {{$count21*100/$countRate}}%">
              
              </div>
            </div>
          </div>
          <div class="pull-right" style="margin-left:10px;">{{$count21}}</div>
        </div>
        <div class="pull-left">
          <div class="pull-left" style="width:35px; line-height:1;">
            <div style="height:9px; margin:5px 0;">1 <span class="glyphicon glyphicon-star"></span></div>
          </div>
          <div class="pull-left" style="width:180px;">
            <div class="progress" style="height:9px; margin:8px 0;">
              <div class="progress-bar progress-bar-danger" role="progressbar" aria-valuenow="1" aria-valuemin="0" aria-valuemax="5" style="width: {{$count11*100/$countRate}}%">
              
              </div>
            </div>
          </div>
          <div class="pull-right" style="margin-left:10px;">{{$count11}}</div>
        </div>

      </div>      
    </div>
        {{--  --}}

        </div>
        {{-- End đanh gia sao--}}
            </div>
          </div>
        </div>


@endsection
@section('js')
<script type="text/javascript">
  function Offcmt(id,table)
  {
    $.get("admin/Offcmt/"+id+"/"+table+"",function(requesst){
      if(requesst.code == 1)
      {
        alert(requesst.mess);
        window.location.reload(true);
      }
      else
      {
        alert(requesst.mess);
      }
      //console.log(requesst);
    })
  }
</script>
<script type="text/javascript">
  function tcRoom(id){
    var noidung = document.getElementById('text_noidung').value;
    if(noidung.length > 0)
    {
    $.get("admin/tcPost/"+id+"/"+noidung+"",function(requesst){
      if(requesst.code == 1)
      {
        alert(requesst.mess);
        location.reload();
      }
    });
    }else{
      alert('chưa nhập nội dung');
    }

  }
</script>
@endsection
<!-- Bootstrap core JavaScript
    ================================================== -->
{{-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.1/jquery.min.js"></script>
  <script src="//maxcdn.bootstrapcdn.com/bootstrap/3.2.0/js/bootstrap.min.js"></script> --}}
  <!-- Placed at the end of the document so the pages load faster -->