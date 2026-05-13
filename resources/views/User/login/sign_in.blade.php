@extends('User/index')  
@section('content')        
<div class="site-section">
      <div class="container">
        <div class="row">
       
          <div class="col-md-12 col-lg-8 mb-5">
          
            @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        
                         @foreach($errors->all() as $er)
                        {{$er}}<br>
                        @endforeach 
                      </div>
                    
                  @endif
                  @if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  @endif
                  @if(session('thongbao'))
                      <div class="alert alert-sussces">
                        {{session('thongbao1')}}
                      </div>
                  @endif
          <h4>Đăng nhập</h4>
            <form action="User/sign_in" class="p-5 bg-white border" method="post">
              <input type="hidden" name="_token" value="{{csrf_token()}}"/>
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Tên Đăng Nhập</label>
                  <input type="text" name="name" id="name" class="form-control" placeholder="Tên Đăng Nhập">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12">
                  <label class="font-weight-bold" for="message">PassWord</label> 
                  <input type="PassWord" name="password" id="message" cols="30" rows="5" class="form-control" placeholder="Nhập mật khẩu"></input>
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12">
                  <input type="submit" value="Đăng nhập" class="btn btn-primary  py-2 px-4 rounded-0">
                  <a style="float: right;" href="User/sign_up">Đăng kí</a>
                  <a style="float: right; padding-right: 150px;" href="{{ route('password.request') }}"><ins>Quên mật khẩu ?</ins></a>
                  

                </div>

              </div>

  
            </form>
          </div>
          
@include('User/Layout/contact')
        </div>
      </div>
    </div>@endsection