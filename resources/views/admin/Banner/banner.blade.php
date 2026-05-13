@extends('admin/index')
@section('noidung')
<button type="button"  style="margin-top: 20px;" class="btn btn-info btn-lg" data-toggle="modal" data-target="#myModal">
Thêm</button>

                                            <table class="table table-bordered">

                                                <thead>

                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Tiêu đề</th>
                                                        <th>Người đăng</th>
                                                        <th>Tắt</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="capnhathot">
                                                    <tr>
                                                        <td>1</td>
                                                        <td>áđâsd</td>
                                                        <td>áđâs</td>
                                                        <td>tắt</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                            <div class="modal fade" id="myModal" role="dialog">
                                                <div class="modal-dialog">
                                                
                                                  <!-- Modal content-->
                                                  <div class="modal-content">
                                                    <div class="modal-header">
                                                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                      <h4 class="modal-title">Danh sách các phòng</h4>
                                                      <a href="#3">dd</a>
                                                    </div>
                                                    <div class="modal-body">

    {{-- <input type="hidden" name="_token" value="{{csrf_token()}}"/> --}}
    <input style="width: 300px; float: left; margin-right: 5px;" type="text" name="value" id="timkiem" class="form-control">
    <input onclick="on()" type="submit" name="" class="btn btn-primary" value="Search">
                                                       

                                                <table class="table table-bordered">

                                                <thead>

                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Tiêu đề</th>
                                                        <th>Người đăng</th>
                                                        <th>Bật</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="capnhathot">
                                                    @foreach($Allroom as $getRoom)
                                                    <tr id="{{$getRoom->id}}" data-title="{{$getRoom->title}}">
                                                        <td>{{$getRoom->id}}</td>
                                                        <td>{{$getRoom->title}}</td>
                                                        @foreach($getRoom->User as $name)
                                                        @endforeach
                                                        <td>{{$name->FullName}}</td>
                                                        <td><input onclick="location.href='admin/addbanner/{{$getRoom->id}}'" type="button" name="" value="Add" class="alert alert-success"></td>
                                                    </tr>
                                                    @endforeach

                                                </tbody>
                                            </table>
                                                    </div>
                                                    <div class="modal-footer">
                                                      <button  type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                    </div>
                                                  </div>
                                                  
                                                </div>
                                              </div>
                                              

@endsection
@section('js')
<script type="text/javascript">
function on()
 {
var id =  document.getElementById('timkiem').value;
//$.scrollTo($("#3"), { duration: 0});
                        // $.ajax({
                        // type:'get',
                        // url:'admin/timkiemphong',
                        // contentType: "application/json; charset=utf-8",
                        // data:id,
                        // dataType:"json",
                        // success:function(reponse){
                        //     console.log(reponse);
                            
                        // }

                        // });
}
</script>
@endsection
 
                                        