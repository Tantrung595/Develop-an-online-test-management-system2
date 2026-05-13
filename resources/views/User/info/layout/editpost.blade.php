@extends('User/info/index')
@section('data')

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
    @if($room->id_user != Auth::user()->id)
    <h3>Bài này không tồn tại</h3>
    @else
      @if($room->status == 4)
      <h3 style="color: red;">Bài này đã bị xoa</h3>

      @else
  <h3 style="text-align: center;">Sửa bài đăng</h3>
  <form action="info/User/Edit/{{$room->id}}" enctype="multipart/form-data"﻿ method="post">
  <input type="hidden" name="_token" value="{{csrf_token()}}"/>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Tiêu Đề</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="text" name="title" class="form-control" id="pwd" value="{{$room->title}}">
          </div>
        </div>
      </div>
      
       <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Loại hình</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <select name="loai_hinh" id="offer-types" class="form-control d-block rounded-0">
                    @foreach($loai_hinh as $lh)
                    <option value="{{$lh->id}}">{{$lh->name}}</option>
                    @endforeach
                    
                  </select>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Giá</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="text" name="price" class="form-control" id="pwd" value="{{$room->price}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Số phòng còn lại</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            
            <input type="number" name="sl" class="form-control" id="pwd" value="{{$room->soluong}}">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Địa Chỉ</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <label>{{$room->address}}</label>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Diện tích</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <input type="text" name="area" class="form-control" id="" value="{{$room->area}}">
          </div>
        </div>
      </div>

      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Ảnh</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            <img style="height: 300px; width: 410px;" src="room/{{$room->img}}">
          </div>
          <div class="form-group">
             <input type="file" class="form-control" id="pwd" name="hinh" value="">
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Tiện Nghi</label>
          </div>
        </div>
        <div class="col-md-6">
          <div class="form-group">
            @foreach($tien_nghi as $tn)
                  <label class="checkbox-inline"><input name='checkbox[]' type="checkbox" value="{{$tn->name}},"> {{$tn->name}}</label>
          @endforeach
          </div>
        </div>
      </div>
      
      <div class="row">
        <div class="col-md-3">
          <div class="form-group">
            <label for="name">Thông Tin</label>
          </div>
        </div>
        <div class="col-md-6" style="">
          <div class="form-group">
            <textarea style="height: 200px;" type="text" name="info" class="form-control" placeholder="{{$room->info}}" value="">{{$room->info}}</textarea>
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
            <a style="float: left;"class="btn btn-danger" id="delete">Xoá</a>
            <input style="float: right;" type="submit" value="Cập Nhật" class="btn btn-primary  py-2 px-4 rounded-0">
          </div>
        </div>
      </div>
</form>
@endif
    @endif
     

@endsection
@section('js')
<script type="text/javascript">
  $('#delete').click(function(){
    var hopthoai=confirm("Bạn có muốn xoá ??");
    if(hopthoai != true)
    {
      alert("Đã huỷ thao tác");
      
    }else
    {
      window.location="info/User/xoa/{{$room->id}}";
    }
  });
</script>
@endsection