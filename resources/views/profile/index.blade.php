<!DOCTYPE html>
<html>
<head>
  <title></title>
    <base href="{{asset('')}}">
</head>
<body>
<link href="Admin_asset/css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<!------ Include the above in your HEAD tag ---------->
<link href="Admin_asset/css/font-awesome.css" rel="stylesheet"> 
<link href="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
<script src="//maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<!------ Include the above in your HEAD tag ---------->

<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
</head>


<hr>
<div class="container bootstrap snippet">
    <div class="row">
     
    </div>
    <div class="row">
      <div class="col-sm-3"><!--left col-->
              

      <div class="text-center">
        <img src="User/{{Auth::user()->img}}" class="avatar img-circle img-thumbnail" alt="avatar">
        
        
      </div></hr><br>

               

          
          
          <ul class="list-group">
            <li class="list-group-item text-muted"><a href="admin">Về Trang quản trị</a> <i class=""></i></li>
          </ul> 

          
        </div><!--/col-3-->
      <div class="col-sm-9">
            <ul class="nav nav-tabs">
                <li><a data-toggle="" href="admin/profile">Thông tin</a></li>
<!--                 <li><a data-toggle="tab" href="#messages">Menu 1</a></li>-->
                <li><a data-toggle="" href="admin/changepass">Đổi Mật khẩu</a></li> 
                <li><a data-toggle="" href="admin/ViewQuyen">Quyền</a></li> 
              </ul>

              
          <div class="tab-content">
            <div class="tab-pane active" id="home">
                <hr>
@yield('content')

              
              <hr>
              
             </div><!--/tab-pane-->

                </form>

               
              </div><!--/tab-pane-->
          </div><!--/tab-content-->

        </div><!--/col-9-->
    </div><!--/row-->
            <script type="text/javascript">
              $(document).ready(function() {

    
    var readURL = function(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();

            reader.onload = function (e) {
                $('.avatar').attr('src', e.target.result);
            }
    
            reader.readAsDataURL(input.files[0]);
        }
    }
    

    $(".file-upload").on('change', function(){
        readURL(this);
    });
});
            </script>                                          
</body>
</html>