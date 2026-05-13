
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
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Tên Đăng Nhập:</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="text" class="form-control" id="pwd" value="{{Auth::user()->name}}" disabled="true">
          </div>
        </div>
      </div>

<form action="info/User/update/{{Auth::user()->id}}" enctype="multipart/form-data"﻿ method="post">
  <input type="hidden" name="_token" value="{{csrf_token()}}"/>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Họ và  Tên</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="text" name="fullname" class="form-control" id="pwd" value="{{Auth::user()->FullName}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Ngày Sinh</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="date" name="date" class="form-control" id="pwd" value="{{Auth::user()->date}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Số Điện Thoại</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="text" name="phone" class="form-control" id="pwd" value="{{Auth::user()->phone}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Email</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input disabled type="email" name="emailaddress" class="form-control" value="{{Auth::user()->email}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Ảnh Đại Diện</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="file" class="form-control" id="pwd" name="img" value="{{Auth::user()->img}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Ảnh Bìa</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="file" class="form-control" id="pwd" name="img1" value="{{Auth::user()->img1}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-6">
          <div class="form-group">
            
            
          </div>
        </div>
        <div class="col-md-9">
          <div class="form-group">
            
            <input style="float: right;" type="submit" value="Cập Nhật" class="btn btn-primary  py-2 px-4 rounded-0">
            <button style="float: left;" type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
</form>