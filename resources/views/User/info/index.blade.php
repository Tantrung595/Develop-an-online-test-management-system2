<!DOCTYPE html>
<html>
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
	<title>Thông tin cá nhân</title>
<base href="{{asset('')}}">
	<style type="text/css">
	{
    font-family: 'Open Sans', sans-serif;
}

.fb-profile img.fb-image-lg{
    z-index: 0;
    width: 100%;  
    margin-bottom: 10px;
}

.fb-image-profile
{
    margin: -90px 10px 0px 50px;
    z-index: 9;
    width: 20%; 
}

@media (max-width:768px)
{
    
.fb-profile-text>h1{
    font-weight: 700;
    font-size:16px;
}

.fb-image-profile
{
    margin: -45px 10px 0px 25px;
    z-index: 9;
    width: 20%; 
}
}
#column_left {
	background-color: #ffffff;

}
	</style>
	<style>
#MyForm{
  display: none;
    width: 100%;
    border: 1px solid #ccc;
    padding: 14px;
    background: #ececec;
} 
</style>
<link href="Admin_asset/css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js"></script>
<script src="//code.jquery.com/jquery-1.11.1.min.js"></script>

<!------ Include the above in your HEAD tag ---------->
<link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.7.0/css/all.css' integrity='sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ' crossorigin='anonymous'>
    <link rel="stylesheet" href="User_asset/css/aos.css">
<link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>
</head>
<body>
<div class="container">
    <div class="fb-profile">
      @if(Auth::user()->img1 ==Null)
        <img style="height: 300px;" align="left" class="fb-image-lg" src="User1/no.png" alt="Profile image example"/>
      @else
      <img style="height: 300px;" align="left" class="fb-image-lg" src="User1/{{Auth::user()->img1}}" alt="Profile image example"/>
      @endif
      @if(Auth::user()->img==Null)
      <img align="left" class="fb-image-profile thumbnail" src="User/user.jpg" alt="Profile image example"/>
      @else
      <img align="left" class="fb-image-profile thumbnail" src="User/{{Auth::user()->img}}" alt="Profile image example"/>
      @endif
        
        <div class="fb-profile-text">
            <h1>{{Auth::user()->FullName}}</h1>
            <p>Ngày tham gia: {{date_format(Auth::user()->created_at,"d/m/Y")}} </p>

        </div>
    </div>
    <div class="row" style="border-bottom: solid 2px; margin-bottom: 10px;">
    	
    </div>
</div>
@if(Auth::user()->lv == 1)

  <div class="container">
    <div class="row">
        <div class="col-sm-3 col-md-3">
            <div class="panel-group" id="accordion">
                <div class="panel panel-default" id="thongke">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a href="info/User/GetMessage"><span class="glyphicon glyphicon-bell">
                            </span>Thông báo</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default" id="phongbandat">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="info/User/datphong"><span class="glyphicon glyphicon-flag">
                            </span>Booking</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default" id="Account">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="info/User/Get"><span class="glyphicon glyphicon-user">
                            </span>Account</a>
                        </h4>
                    </div>
                </div>

                 <div class="panel panel-default" id="like">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="info/User/like"><span class="glyphicon glyphicon-heart-empty">
                            </span>Yêu thích</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="Home/Index"><span class="glyphicon glyphicon-arrow-left">
                            </span>Về trang chủ</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="User/log_out"><span class="  glyphicon glyphicon-log-out">
                            </span>Đăng xuất</a>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-9 col-md-9">
            <div class="well">
                @yield('data')
            </div>
        </div>
    </div>
</div>
@endif
@if(Auth::user()->lv ==3)
{{-- nguoi cho thue --}}
<div class="container">
    <div class="row">
        <div class="col-sm-3 col-md-3">
            <div class="panel-group" id="accordion">
                <div class="panel panel-default" id="thongke">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a href="info/User/GetMessage"><span class="glyphicon glyphicon-bell">
                            </span>Thông báo</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default" id="thongke">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a href="Post/AddPost"><span class="glyphicon glyphicon-pencil">
                            </span>Đăng tin</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default" style="" id="baidang">
                    <div class="panel-heading"><i class=""></i>
                        <h4 class="panel-title">
                            <a data-toggle="collapse" data-parent="#accordion" href="info/User/#collapseTwo"><span class="glyphicon glyphicon-th">
                            </span>Bài Đăng</a>
                        </h4>
                    </div>

                    <div id="collapseTwo" class="panel-collapse collapse">
                        <div class="panel-body">
                            <table class="table">
                                <tr>
                                    <td>
                                       <span class="glyphicon glyphicon-eye-open"></span> <a  href="info/User/ShowPost">Đã Duyệt</a> 
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="glyphicon glyphicon-repeat"></span><a href="info/User/ShowPost1">Chưa Duyệt</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="glyphicon glyphicon-eye-close"></span><a href="info/User/ShowPost2">Đã Khoá</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td>
                                        <span class="glyphicon glyphicon-remove"></span><a href="info/User/ShowPost3">Đã Từ chối</a>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="panel panel-default" id="phongbandat">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="info/User/Oder"><span class="glyphicon glyphicon-flag">
                            </span>Booking</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default" id="Account">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="info/User/Get"><span class="glyphicon glyphicon-user">
                            </span>Account</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default" id="like">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="info/User/like"><span class="glyphicon glyphicon-heart-empty">
                            </span>Yêu thích</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="Home/Index"><span class="glyphicon glyphicon-arrow-left">
                            </span>Về trang chủ</a>
                        </h4>
                    </div>
                </div>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">
                            <a data-toggle="" data-parent="" href="User/log_out"><span class="  glyphicon glyphicon-log-out">
                            </span>Đăng xuất</a>
                        </h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-9 col-md-9">
            <div class="well">
                @yield('data')
            </div>
        </div>
    </div>
</div>
@endif



<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.6/js/bootstrap.min.js" integrity="sha384-0mSbJDEHialfmuBBQP6A4Qrprq5OVfW37PRR3j5ELqxss1yVqOtnepnHVP9aJ7xS" crossorigin="anonymous"></script>
</body>
    <footer style="border-top: solid 1px; margin-top: 50px;" class="site-footer">
            <div class="container">
        <div class="row">
          <div class="col-lg-4">
            <div class="mb-5">
              <h3 class="footer-heading mb-4">Giới thiệu về chúng tôi</h3>
              
              <p>Nơi bạn có thể đăng thông tin nơi cho thuê phòng / nhà ở.</p>
              <p>Nơi bạn có thể tìm kiếm phòng / nhà trên mọi miền đât nước.</p>
              <p>HomeLand. nhà bạn ở mọi miền tổ quốc.</p>
            </div>

            
            
          </div>
          <div class="col-lg-4 mb-5 mb-lg-0">
            <div class="row mb-5">
              <div class="col-md-12">
                <h3 class="footer-heading mb-4">Navigations</h3>
              </div>
              <div class="col-md-6 col-lg-6">
                <ul class="list-unstyled">
                  <li><a href="#">Trang Chủ</a></li>
                  <li><a href="#">Đăng tin</a></li>
                  <li><a href="#">Tin tức</a></li>
                </ul>
              </div>
              <div class="col-md-6 col-lg-6">
                <ul class="list-unstyled">
                  <li><a href="#">Trọ cho thuê</a></li>
                  <li><a href="#">Nhà Nghỉ</a></li>
                  <li><a href="#">Bán nhà</a></li>
                  <li><a href="#">Ở Ghép</a></li>
                </ul>
              </div>
            </div>


          </div>

          <div class="col-lg-4 mb-5 mb-lg-0">
            <h3 class="footer-heading mb-4">Theo dõi</h3>

                <div>
                  <a href="https://www.facebook.com/" class="pl-0 pr-3"><span class="icon-facebook"></span></a>
                  <a href="https://www.facebook.com/thanhquoc.giap" class="pl-3 pr-3"><span class="icon-twitter"></span></a>
                  <a href="https://www.facebook.com/thanhquoc.giap" class="pl-3 pr-3"><span class="icon-instagram"></span></a>
                  <a href="https://www.facebook.com/thanhquoc.giap" class="pl-3 pr-3"><span class="icon-linkedin"></span></a>
                </div>

            

          </div>
         <div class="col-md-12">
          <p style="text-align: center;">Home Land | Nguyễn Thanh Nguyên - 16035381 | Power by Laravel</p>
        </div>
        </div>

      </div>
          @yield('js')
        
        <script>
            var baidang= document.getElementById("baidang");
            baidang.onclick = function () {
                baidang.style.border = "solid black 1px";
            };
        </script>
      </div>
    </footer>
</html>