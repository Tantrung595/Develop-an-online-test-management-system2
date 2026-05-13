@extends('User/info/index')
@section('data')

	<table class="table table-bordered">
    <thead>
      <tr>
        <th scope="col">#</th>
        <th scope="col">Ảnh</th>
        <th scope="col">Địa chỉ</th>
        <th scope="col">Giá</th>
        <th scope="col">Dislike</th>
        
        
      </tr>
    </thead>
    <tbody>
      <?php $a =1; ?>
      @foreach($like as $r)
      @foreach( $r->Room as $value)
      @endforeach
      <tr id="{{$r->id}}">
        <th scope="row">{{$a++}}</th>
        <td style="color: black; "><a   href="detail/{{$r->id_room}}"><img style="height: 100px ; width: 100px" src="Room/{{$value->img}}"></a></td>
        <td><a style="color: black" href="detail/{{$r->id_room}}">{{$value->address}}</a></td>
        <td>{{$value->price}}</td>
        <td><a onclick="Unlike(this)"  data-likeid="{{$r->id}}" style="cursor: pointer;"><i class="glyphicon glyphicon-thumbs-down"></i></a></td>


        
      </tr>
      @endforeach
    </tbody>
  </table>
  {{$like->links()}}
<script type="text/javascript">
  function Unlike(value)
  {
        var id =$(value).data('likeid');
        $.get("dislike/"+id+"",function(request)
        {
          console.log(request.mess);
          if(request.code == 1)
          {
            $('#'+id).empty();
          }
        });
  }
</script>
@endsection