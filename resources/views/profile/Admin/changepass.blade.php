          @extends('profile/index')
          @section('content') 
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

            @if(count($errors) >0 )
                      <div class="alert alert-danger">
                        
                         @foreach($errors->all() as $er)
                        {{$er}}<br>
                        @endforeach 
                      </div>
                    
                  @endif    
                  <form class="form" action="admin/doimk/{{Auth::user()->id}}" method="post">
                    <input type="hidden" name="_token" value="{{csrf_token()}}"/>
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                              <label for="first_name"><h4>Mật khẩu cũ</h4></label>
                              <input type="password" class="form-control" name="pass1" id="first_name" placeholder="" value="" title="enter your first name if any.">
                          </div>
                      </div>
                      <div class="form-group">
                          
                          <div class="col-xs-6">
                              <label for="first_name"><h4>Mật khẩu mới</h4></label>
                              <input type="password" class="form-control" name="pass2" id="first_name" placeholder="" value="" title="enter your first name if any.">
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