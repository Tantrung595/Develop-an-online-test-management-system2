          @extends('profile/index')
          @section('content')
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
                  <form class="form" action="admin/profile/{{Auth::user()->id}}" method="post" id="registrationForm" enctype="multipart/form-data">
                    <input type="hidden" name="_token" value="{{csrf_token()}}"/>
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                              <label for="first_name"><h4>Full Name</h4></label>
                              <input type="text" class="form-control" name="fullname" id="first_name" placeholder="" value="{{Auth::user()->FullName}}" title="enter your first name if any.">
                          </div>
                      </div>
   
          
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                              <label for="phone"><h4>Phone</h4></label>
                              <input type="text" class="form-control" name="phone" id="phone" placeholder="" value="{{Auth::user()->phone}}" title="enter your phone number if any.">
                          </div>
                      </div>
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                              <label for="email"><h4>Ngày sinh</h4></label>
                              <input type="date" class="form-control" name="date" id="email" placeholder="" value="{{Auth::user()->date}}" title="enter your email.">
                          </div>
                      </div>
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                              <label for="email"><h4>Email</h4></label>
                              <input type="text" class="form-control" name="emailaddress" id="email" placeholder="" value="{{Auth::user()->email}}" title="enter your email.">
                          </div>
                      </div>
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                            <label>Ảnh Đại diện</label>
                              <input type="file" class="" name="img">
                          </div>
                      </div>
                      
                      <div class="form-group">
                           <div class="col-xs-12">
                                <br>
                                <button class="btn btn-lg btn-success" type="submit"><i class="glyphicon glyphicon-ok-sign"></i> Save</button>
                                
                            </div>
                      </div>
                </form>
                @endsection