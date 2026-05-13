@extends('User/info/index')
@section('data')
<style type="text/css">
	#post{
		border: solid 1px red;
	}
	#Đơn{
		border: solid 1px yellow;
	}
	#datphong{
		border: solid 1px green;
	}
	.row span{
		font-size: 20px;
		text-align: center;
	}
</style>
                  @if(session('thongbao1'))
                      <div class="alert alert-danger">
                        {{session('thongbao1')}}
                      </div>
                  @endif
<div style="display: none">
	<input type="text" id="room" value="{{$thongke['room']}}">
	<input type="text" id="oder5" value="{{$thongke['oder5']}}">
	<input type="text" id="oder" value="{{$thongke['oder']}}">
	<input type="text" id="like1" value="{{$thongke['like']}}">
</div>
<div class="row">
	<div class="col-sm-12 col-md-12">
		<canvas id="pie-chart" width="800" height="450"></canvas>
	</div>
</div>
<script type="text/javascript">
	var room = document.getElementById('room').value;
	var oder5 = document.getElementById('oder5').value;
	var oder = document.getElementById('oder').value;
	var like = document.getElementById('like1').value;
	new Chart(document.getElementById("pie-chart"), {
    type: 'pie',
    data: {
      labels: ["Bài Đăng", "Booking", "Phòng bạn đặt", "Phòng bạn thích"],
      datasets: [{
        label: "Population (millions)",
        backgroundColor: ["#3e95cd", "#8e5ea2","#3cba9f","#e8c3b9","#c45850"],
        data: [room,oder5,oder,like]
      }]
    },
    options: {
      title: {
        display: true,
        text: 'Thống kê của bạn'
      }
    }
});
</script>

@endsection