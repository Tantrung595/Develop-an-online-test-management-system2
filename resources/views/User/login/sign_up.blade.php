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
          <h4>Đăng Kí</h4>
            <form action="User/sign_up" class="p-5 bg-white border" method="post">
              <input type="hidden" name="_token" value="{{csrf_token()}}"/>
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Tên Đăng Nhập</label>
                  <input type="text" name="name" id="name" class="form-control" placeholder="Tên Đăng Nhập">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Full Name</label>
                  <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Full Name">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12">
                  <label class="font-weight-bold" for="message">PassWord</label> 
                  <input type="PassWord" name="password" id="message" cols="30" rows="5" class="form-control" placeholder="Nhập mật khẩu"></input>
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Ngày Sinh</label>
                  <input type="date" name="date" id="Date" class="form-control" placeholder="Full Name">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12 mb-3 mb-md-0">
                  <label class="font-weight-bold" for="fullname">Phone</label>
                  <input type="text" name="phone" id="phone" class="form-control" placeholder="Nhập số điện thoại">
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12">
                  <label class="font-weight-bold" for="email">Email</label>
                  <input type="email" name="email" id="email" class="form-control" placeholder="Email Address">
                </div>
              </div>

              <div class="row form-group">
                <div class="col-md-12">
                  
                  <input type="radio" name="lv" value="1"> Người đi thuê
                  <input type="radio" name="lv" value="3"> Người cho thuê
                </div>
              </div>
              <div class="row form-group">
                <div class="col-md-12">
                  <input type="submit" value="Đăng kí" class="btn btn-primary  py-2 px-4 rounded-0">
                </div>
              </div>
            </form>
          </div>

@include('User/Layout/contact')
        </div>
      </div>
    </div>@endsection