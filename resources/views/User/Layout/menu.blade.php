
<div  style="background-color: #364e68;position: inherit;" class="site-navbar text-white" >
        <div class="container py-1">
          <div class="row align-items-center">
            <div class="col-8 col-md-8 col-lg-4">
              <h1  class="mb-0"><a href="Home/Index" class="text-white h2 mb-0"><strong>Homeland<span class="text-danger">.</span></strong></a></h1>
            </div>
            <div class="col-4 col-md-4 col-lg-8">
              <nav class="site-navigation text-right text-md-right" role="navigation">

                <div class="d-inline-block d-lg-none ml-md-0 mr-auto py-3"><a href="#" class="site-menu-toggle js-menu-toggle text-white"><span class="icon-menu h3"></span></a></div>

                <ul class="site-menu js-clone-nav d-none d-lg-block">
                      @foreach($loai_hinh as $lh)
                      <li><a href="Home/{{$lh->name1}}">{{$lh->name}}</a></li>
                      @endforeach
                
                  <li class="has-children">
@if(Auth::check())
                @php
                    $countMessage = Auth::user()->Message->where('is_view',0)->count(); 
                    $countMessage1 = Auth::user()->Message1->where('is_view1',0)->count();
                @endphp

                @if(Auth::user()->lv==3)
                            <a><i class="fas fa-user-alt"></i></a>
                            <ul class="dropdown"> 
                              <li><a href="info/User/Get">Thông tin tài khoản</a></li>
                              <li><a href="info/User/GetMessage">Thông báo  <span style="color: red; background-color: #ccc ; padding-left: 2px; padding-right: 2px;">{{$countMessage+$countMessage1}}</span></a></li>
                              <li><a href="Post/AddPost">Đăng tin</a></li>     
                              <li><a href="info/User/Oder">Quản lí booking</a></li>  
                              <li><a href="User/log_out">LogOut</a></li>

                                              
                            </ul>
                @endif
                @if(Auth::user()->lv==1)
                            <a><i class="fas fa-user-alt"></i></a>
                            <ul class="dropdown"> 
                              <li><a href="info/User/Get">Thông tin tài khoản</a></li>
                              <li><a href="info/User/GetMessage">Thông báo  <span style="color: red; background-color: #ccc ; padding-left: 2px; padding-right: 2px;">{{$countMessage+$countMessage1}}</span></a></li>
                              
                              <li><a href="info/User/datphong">Quản lí booking</a></li>
                              <li><a href="info/User/like">Phòng bạn thích</a></li>     
                              <li><a href="User/log_out">LogOut</a></li>
                            </ul>
                  @endif
                  @if(Auth::user()->lv==2)
                  <li><a href="User/sign_in">Login</a></li>
                  @endif
              @else
                  <li><a href="User/sign_in">Login</a></li>

@endif
                  </li>
                  <li><a href="GetCompress">So Sánh</a></li>
                </ul>
              </nav>
            </div>
           

          </div>
        </div>
      </div>
      <script>
</script>