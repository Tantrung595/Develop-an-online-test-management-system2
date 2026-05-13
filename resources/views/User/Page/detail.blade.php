@extends('User/index')
@section('content')
@include('timeago/timeago')
<br>
<div style="padding-top: 100px;"  class="container">
  <div class="row">
    @if($room1->status==2)
    
    <div class="col-md-9">
                  @if(session('thongbao'))
                      <div class="alert alert-warning">
                        {{session('thongbao')}}
                      </div>
                  @endif
                  @if(session('thongbao1'))
                      <div class="alert alert-success">
                        {{session('thongbao1')}}
                      </div>
                  @endif
                  @if(session('thongbao2'))
                      <div class="alert alert-danger">
                        {{session('thongbao2')}}
                      </div>
                  @endif
                  @if(session('thongbao3'))
                      <div class="alert alert-danger">
                        {{session('thongbao3')}}
                      </div>
                  @endif
                  @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        
                         @foreach($errors->all() as $er)
                        {{$er}}<br>
                        @endforeach 
                      </div>
                    
                  @endif
      <h3 style="border-bottom: solid 1px; ">{{$room1->title}}<h6 style="float: right; font-size: 15px;"><i style="color: red;">{{$room1->view}}</i> : view  -<i style="color: red;">{{time_elapsed_string($room1->created_at)}}</i></span></h6>
      </h3>
      <input type="hidden" name="" id="address" value="{{$room1->address}}">
      <input type="hidden"  name="lat" id="lat" value="{{{$room1->lat}}}" placeholder="{{$room1->lat}}">
      <input type="hidden"  name="lat" id="lng" value="{{{$room1->lng}}}" placeholder="{{$room1->lng}}">

    <!--The div element for the map -->
    <div style="width: 100% ;border-width:5px;  
    border-style:dashed; " id="map"></div>
    <table class="table">
      <th></th>
      <th></th>
      <th></th>
      <tbody>
    <tr>
      <th style="width: 100px;" scope="row">Địa chỉ:</th>
      <td style="color: red;">{{$room1->address}}</td>
    </tr>
    <tr>
      <th scope="row" >Mô hình</th>
        @foreach($room1->Loai_hinh as $loaihinh)
      <td>{{$loaihinh->name}}</td>
        @endforeach
    </tr>
    <tr>
      <th scope="row">Giá:</th>
      <td><span style="color: red;">{{number_format($room1->price)}}</span> VNĐ</td>
    </tr>
    <tr>
      <th scope="row">Diện tích:</th>
      <td><span>{{$room1->area}}</span> /m2</td>
    </tr>
    <tr>
      <th scope="row">Số phòng còn lại:</th>
      <td><span style="color: red;">
        @if($room1->soluong == 0)
          Hết phòng
        @else
        {{$room1->soluong}}
        @endif
      </span></td>
    </tr>
    <tr>
      <th scope="row">Tiện nghi:</th>
      <td><span>{{$room1->tien_nghi}}</span></td>
    </tr>
    <tr>
      <th scope="row">Mô tả ngắn:</th>
      <td><span>{{$room1->info}}</span></td>
    </tr>
      </tbody>
    </table>
    <img id="hinhanh" style="width: 100%;" src="room/{{$room1->img}}">
    {{-- ddanh gia sao --}}

</div>
    <div class="col-md-3">

      <div style="border-style: dotted; text-align: center; margin-top: 40px;">
        <h3>Người đăng</h3>
        @foreach($room1->User as $user)
        <span>{{$user->FullName}}</span><br>
        <span>Ngày tham gia:{{date_format($user->created_at,"d/m/Y")}}</span> <br>
        <span>Phone:{{$user->phone}}</span> <br>
        <span style="color: red">Người đăng không thể đặt phòng và báo cáo căn phòng mình đăng</span>
        @endforeach
      </div>
      <?php
        $a = Auth::user();
       ?>
      @if(isset($a))
        @if(Auth::user()->id==$user->id)
        <div style="border-style: dotted; text-align: center; margin-top: 40px;">
          <span>Bạn không thể đặt Phòng</span>
        </div>
        @endif
        @if(Auth::user()->id!=$user->id)
        <div style="border-style: dotted; text-align: center; margin-top: 40px;">
        <form style="padding:5px;" action="Oder/{{$room1->id}}" method="post">
          <input type="hidden" name="_token" value="{{csrf_token()}}"/>
          <span>Chọn ngày nhận phòng</span><br>
          <input type="date" name="date"><br>
          <span>Số lượng phòng</span>
          <input type="number" name="soluong">
          <input type="submit" value="Đặt phòng" class="btn btn-primary  py-2 px-4 rounded-0">
        </form>
      </div>
        @endif
      @else
        <div style="border-style: dotted; text-align: center; margin-top: 40px;">
        <a href="User/sign_in">Đăng Nhập Để Đặt Phòng</a>
      </div>
      @endif
      
      <div style="border-width:5px;  
    border-style:dashed; text-align: center; margin-top: 40px;">
        <h3>Báo Cáo</h3>
        @if(isset($a))
           @if(Auth::user()->id == $user->id)
          <div>
            <span>Bạn không báo cáo bài này</span>
          </div>
            
       
        @else
          <form style="margin: 5px;" action="report/{{$room1->id}}" method="post">
          <input type="hidden" name="_token" value="{{csrf_token()}}"/>
          <input type="radio" name="rp1" value="Sai Thông Tin" >Sai Thông Tin<br>
          <input type="radio" name="rp1" value="Không còn phòng" >Không còn phòng
          <input  type="text" name="rp3" placeholder="Khác">
          <input style="margin: 5px;" type="submit" value="Báo Cáo" class="btn btn-primary  py-2 px-4 rounded-0">
        </form>
        @endif
    @else
    <span><a href="User/sign_in"> Đăng nhập để báo cáo</a></span>
    @endif
      </div>
{{-- đánh giá sao --}}
  <div style="margin-top: 50px;" class="form-group" id="rating-ability-wrapper">
    <div style="background-color: #ccc; padding: 10px 10px 10px 10px ; border-radius:10px">
      <ul style="margin-bottom:0px;" class="rating">
        <li id="star" value="1" class="star">&star;</li>
        <li id="star" value="2" class="star">&star;</li>
        <li id="star" value="3" class="star">&star;</li>
        <li id="star" value="4" class="star">&star;</li>
        <li id="star" value="5" class="star">&star;</li>
      </ul>
      <p id="labestar" style="text-align: center;"></p>
        <form action="rate/{{$room1->id}}" method="post">
          <input type="hidden" name="_token" value="{{csrf_token()}}"/>
          <input type="hidden" name="rate" id="ratestar" value="">
          <input style="left: 40%" type="submit" name="" class="btn btn-primary" disabled="true">
        </form>
    </div>
  </div>
  {{-- kết thúc đánh giá và bắt đầu trung bình sao đánh giá --}}
    <?php $countRate = $room1->Rate->count(); ?>
    <?php $sumRate = $room1->Rate->sum('rate'); ?>
                    <div style="border-style: dashed; margin-top: 40px; padding: 10px 0px 10px 0px" class=" text-center">
                        
                          @if($sumRate == 0){{-- kieemr tra cos ai danh gia chua  --}}
                          <h1 class="rating-num">
                           0<span style="color: yellow" class="fas fa-star"></span></h1>
                                                       <span style="color: red;" class="glyphicon glyphicon-user"></span> Chưa có Lượt đánh giá
                          @else{{-- neu da co nguoi danh gia --}}
                          <h1>{{$sumRate/$countRate}}<span style="color: yellow" class="fas fa-star"></span></h1>
                          <span style="color: red;" class="glyphicon glyphicon-user">{{$countRate}}</span>Lượt đánh giá
                          @endif
                    </div>
  <div style="margin-top: 50px;" class="form-group" id="rating-ability-wrapper">
    <div style="background-color: #ccc; padding: 10px 10px 10px 10px ; border-radius:10px">
      <?php $countlike= $room1->like->count();
            $getlikeroom = $room1->like;
       ?>
       <div id="LikeRoomDetail">
         
       </div>
{{-- @if(isset($a))
       @foreach($room1->like as $getlikeroom)
       @endforeach
  @if($countlike == 0)
    <h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="LikeRoom1(this)" data-idroom="{{$room1->id}}" data-Idlike=""><i id="LikeRoom" class="icon-heart-o"></i></a></h1> 
  @endif            
  @if($countlike > 0)
                  @if($getlikeroom->id_user == $a->id)

                    <h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="DisLikeRoom(this)" data-idroom="{{$room1->id}}" data-Idlike="{{$getlikeroom->id}}"><i style="color: red" id="LikeRoom" class="icon-heart-o"></i></a></h1> 
                    @else
                    <h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="LikeRoom1(this)" data-idroom="{{$room1->id}}" data-Idlike=""><i id="LikeRoom" class="icon-heart-o"></i></a></h1>
                  @endif
  @endif


@else


<h1 style="text-align: center;"><a href="like/{{$room1->id}}"><i class="icon-heart-o"></i></a></h1> 
@endif  --}}
{{--              @if(isset($a))
              <a  href="like/{{$room1->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                @foreach($room1->like as $giatri)
                        @if(($giatri->id_user == $a->id) && ($giatri->id_room == $giatri->id ))
                          <a href="dislike/{{$giatri->id}}" class="property-favorite active"><span class="icon-heart-o"></span></a>
                          
                          
                        @else
                        <a  href="like/{{$room1->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                        @if($giatri->id_room <0)
                        <a  href="like/{{$room1->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
                        @endif
                        @endif

                @endforeach
              @else
              <a  href="like/{{$room1->id}}"  id="favorite" class="property-favorite"><span  class="icon-heart-o"></span></a>
              @endif --}}
      <span style="display: inline-block; text-align: center; width: 100%">Số người like <p id="countLikeee" style="text-align: center; display: inline-block;"></p></span>
{{--         @if($getlikeroom->id_user == Auth::user()->id) kiểm tra người dùng thích chưa
        da like roi nhe
        @else
        chua like
        @endif --}}
    </div>
  </div>
  {{-- so sánh --}}
  <div style="margin-top: 50px;" class="form-group" id="rating-ability-wrapper">
    <div style=" padding: 10px 10px 10px 10px ; text-align: center; border-radius:10px">
      <button id="sessionSoSanh" onclick="sessionSoSanh({{$room1->id}})" class="btn btn-primary">So sánh</button>
    </div>
    
  </div>
  <script type="text/javascript">
function sessionSoSanh(id)
{

  $.get("compress/"+id+"",function(request){
    if(request.code==-2)
    {
      alert(request.mess);
    }
    if(request.code== -3)
    {
      alert(request.mess);
    }
    if(request.code== 2)
    {
      alert(request.mess);
    }
    if(request.code== 0)
    {
      alert(request.mess);
    }
    if(request.code== -4)
    {
      alert(request.mess);
    }
    if(request.code== 1)
    {
      alert(request.mess);
      window.location.href ='GetCompress';
    }
  });
}
  </script>
  {{-- row --}}
    </div>
    


  </div>
  <div class="row" style="padding-top: 20px;">
    <div style="background-color: #fafafa" class="col-md-9">
      <div class="card my-4">
          <h5 class="card-header">Viết Bình luận</h5>
          <div class="card-body">
            <form action="comment/{{$room1->id}}" method="post">
              <input type="hidden" name="_token" value="{{csrf_token()}}"/>
              <div class="form-group">
                <textarea class="form-control" name="comment" rows="3"></textarea>
              </div>
              <button style="float: right;" type="submit" class="btn btn-primary">Submit</button>
            </form>
          </div>
        </div>
    </div>
  </div>

    <div class="row" s>
      <div class="col-md-9">
        <br>
          <h5 id="comment" style="border-bottom: solid;"><?php $countCM =  $room1->comment->count(); ?>{{$countCM}} Bình Luận</h5>
      </div>
    </div>
    <div class="row" >
      <div class="col-md-9" style="background-color: #fafafa; ">

        @foreach($room1->comment as $comment1)
        
          <div class="media mb-4" style="border: solid 1px ; padding: 10px;">
          <img style="width: 50px; height: 50px" class="d-flex mr-3 rounded-circle" src="User/{{$comment1->user->img}}" alt="">
          <div class="media-body">
            <h5 style="color: blue" class="mt-0">{{$comment1->user->FullName}} <span  style="float: right; font-size: 10px;">{{time_elapsed_string($comment1->created_at)}}</span></h5>
            <p>{{$comment1->noi_dung}}</p>
            <br>
            
            <div id="form" style="">
                <form id="MyForm" action="tlcomment/{{$comment1->id}}" method="post">
                  <input type="hidden" name="_token" value="{{csrf_token()}}"/>
                  <textarea style="width: 100%;" type="text" name="comment_tl" placeholder="Trả lời bình luận::{{$comment1->noi_dung}}"></textarea></br>
                  <input type="submit" style="margin-left: 90%" class="btn btn-default" name="submit" value="Submit"/>
              </form>
              <!--tra loi comment -->
            </div>
            @foreach($comment1->kt_comment as $ktComment)
            
            
            <div class="media mt-4">
              <img style="width: 50px; height: 50px" class="d-flex mr-3 rounded-circle" src="User/{{$ktComment->user->img}}" alt="">
              <div class="media-body">
                <h5 style="color: #00afef" class="mt-0">{{$ktComment->user->FullName}}<span  style="float: right; font-size: 13px;"><i style="color: red;">{{time_elapsed_string($ktComment->created_at)}}</i></span></h5>
                {{$ktComment->noi_dung}}
              </div>
            </div>
            @endforeach

          </div>
        </div>
        @endforeach
    </div>
  </div>
</div>

</div>
<div class="container">
    <div class="row">
    <div class="col-md-9">
    <div class="fb-comments" data-width="500px" data-numposts="5"></div>
    <div id="fb-root"></div>
    <script>(function(d, s, id) {
      var js, fjs = d.getElementsByTagName(s)[0];
      if (d.getElementById(id)) return;
      js = d.createElement(s); js.id = id;
      js.src = 'https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v3.2&appId=387538871851317&autoLogAppEvents=1';
      fjs.parentNode.insertBefore(js, fjs);
    }(document, 'script', 'facebook-jssdk'));</script>
    @section('js3')
    @endsection
      </div>
  </div>
</div>

  @include('googlemap/map')

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBaqnDUwWOKCUQ8z6YOlNxhN_uGEhtlL8U&libraries=places&callback=initMap"
        async defer></script>

    </tr>
  </tbody>
</table>
@endif
@if($room1->status==3)
  <h3>Bài đang này đã bị khoá . do vi phạm điều lệ</h3>
@endif
@if($room1->status==4)
  <h3>Bài đang này đã Xóa</h3>
@endif
@endsection
@section('js')
<script type="text/javascript">
$(
  function () {
    $('li').on('click', function() {
      var selectedCssClass = 'selected';
      var $this = $(this);
      $this.siblings('.' + selectedCssClass).removeClass(selectedCssClass);
      $this
        .addClass(selectedCssClass)
        .parent().addClass('vote-cast');
        var id = $(this).attr("value");
        document.getElementById("ratestar").value = id;
        $(":submit").removeAttr("disabled");
        if(id == 1)
        {
          document.getElementById("labestar").style.color = "SaddleBrown";
          document.getElementById("labestar").innerHTML="Quá Tệ";
        }
        if(id == 2)
        {
          document.getElementById("labestar").style.color = "Red";
          document.getElementById("labestar").innerHTML="Tệ";
        }
        if(id == 3)
        {
          document.getElementById("labestar").style.color = "Peru";
          document.getElementById("labestar").innerHTML="Bình Thường";
        }
        if(id == 4)
        {
          document.getElementById("labestar").style.color = "#00CD00";
          document.getElementById("labestar").innerHTML="Tuyệt";
        }
        if(id == 5)
        {
          document.getElementById("labestar").style.color = "Green";
          document.getElementById("labestar").innerHTML="Tuyệt vời";
        } 
    });
  }
);

</script>
@endsection
@section('js1')
<script type="text/javascript">
  
  function LikeRoom1(value)
  {
      var id = {{$room1->id}};
        $.get("like/"+id+"",function(request)
        {
          console.log(request);
          if (request.code ==1) 
          {
            
            $('#LikeRoomDetail').empty();
            $('#LikeRoomDetail').append('<h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="DisLikeRoom(this)" data-idroom="{{$room1->id}}" data-likeid="'+request.like+'"><i style="color:red;" id="LikeRoom" class="icon-heart-o"></i></a></h1> ');
            $('#countLikeee').text(request.countlike);
          }
          if(request.code ==-2)
          {
            window.location.href="User/sign_in";
          }
        });    
  }
  function DisLikeRoom(value)
  {

        // var id =$(value).data('likeid');
        var id ={{$room1->id}};
        $.get("dislike/"+id+"",function(request)
        {
          console.log(request.mess);
          $('#LikeRoomDetail').empty();
          $('#LikeRoomDetail').append('<h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="LikeRoom1(this)" data-idroom="{{$room1->id}}" data-likeid=""><i id="LikeRoom" class="icon-heart-o"></i></a></h1> ');
          $('#countLikeee').text(request.countlike);
        });
  }
  $(document).ready(function(){
    $.get("GetLikeDetail/{{$room1->id}}",function(request){
      console.log(request.mess);
      if(request.code == 1)//đã like
      {
        $('#LikeRoomDetail').append('<h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="DisLikeRoom(this)" data-idroom="{{$room1->id}}" data-likeid="'+request.id_likeRequest+'"><i style="color:red;" id="LikeRoom" class="icon-heart-o"></i></a></h1> ');
        $('#countLikeee').text(request.countlike);
        
      }
      if(request.code == 0)//chưa like
      {
        $('#LikeRoomDetail').append('<h1 style="text-align: center; cursor: pointer;"><a id="LikeRooma" onclick="LikeRoom1(this)" data-idroom="{{$room1->id}}" data-likeid=""><i id="LikeRoom" class="icon-heart-o"></i></a></h1> ');
        $('#countLikeee').text(request.countlike);
      }
    });
  });

</script>
@endsection