@extends('admin/index')
@section('noidung')
<div class="col-md-12">
	<h1>Thống kê</h1>
</div>
<div class="col-md-3">
	<div class="form-group">
	  <label for="sel1">Bảng</label>
	  <select class="form-control" id="table">
	  	<option value="-1">----!!----</option>
	    <option value="room">Danh sách các phòng</option>
	    <option value="User">Danh sách người dùng</option>
	    <option value="oder">Danh sách các booking</option>
	  </select>
	</div>
</div>
<div class="col-md-2">
	<div class="form-group">
	  <label for="sel1">Loại</label>
	  <select class="form-control" id="type">
	    
	  </select>
	</div>
</div>
<div class="col-md-3">
	<div class="form-group">
	  <label for="sel1">Thời Gian</label>
	  <select class="form-control" id="day">
	    <option value="1">Hôm nay</option>
	    <option value="7">7 ngày</option>
	    <option value="30">30 ngày</option>
	    <option value="365">This Year</option>
	  </select>
	</div>
</div>
<div style="margin-top: 5px" class="col-md-2">
	<div class="form-group">
	  <label for="sel1"></label>
	  <button id="SearchStatistical" class="form-control btn-info">Tìm</button>

	</div>
</div>
<div style="margin-top: 5px" class="col-md-2">
	<div class="form-group">
	  <label for="sel1"></label>

	  <button id="ExportExcel" class="form-control btn-success">Xuất excel</button>
	</div>
</div>
<div class="col-md-12" id="request">
	
</div>
<script type="text/javascript">
	$('#table').change(function(){
		var value =this.value;
		var type = $('#type');
		type.empty()

		if(value =='room')
		{
			
			type.append('<option value="0">Tất cả</option>');
			type.append('<option value="1">Chưa duyệt</option>');
			type.append('<option value="2">Thành công</option>');
			type.append('<option value="3">Đang bị khoá</option>');
			type.append('<option value="4">Đã xoá</option>');
		}
		if(value == 'User')
		{
			type.append('<option value="0">Tất cả</option>');
			type.append('<option value="1">Người đi thuê</option>');
			type.append('<option value="2">Quản trị</option>');
			type.append('<option value="3">Người cho thuê</option>');
			
		}
		if(value == 'oder')
		{
			type.append('<option value="0">Tất cả</option>');
			type.append('<option value="1">Đang tiến hành</option>');
			type.append('<option value="2">Thành công</option>');
			type.append('<option value="3">Đã huỷ</option>');
		}
	});
	$('#SearchStatistical').click(function(){
		var bang = document.getElementById('table').value;
		var loai = document.getElementById('type').value;
		var ngay = document.getElementById('day').value;
		if(bang == '-1')
		{
			alert('Bạn chưa chọn bảng');
		}
		getData(bang,loai,ngay);
	});

	$('#ExportExcel').click(function(){
		var bang = document.getElementById('table').value;
		var loai = document.getElementById('type').value;
		var ngay = document.getElementById('day').value;
		if(bang == '-1')
		{
			alert('Bạn chưa chọn bảng');
		}else
		{
			window.location.href = "admin/statistical/excel/"+bang+"/"+loai+"/"+ngay;
		}

	});
	function getData(bang,loai,ngay)
	{

		
		$.get("admin/statistical/Showdata/"+bang+"/"+loai+"/"+ngay,function(data1){
			console.log(data1);
			if(data1.code ==1)
			{
				var i = 1;
				var divAppend = $('#request');
				
				divAppend.empty();
				divAppend.append('<h1 style="text-align: center;">Kết quả của bảng '+bang+'</h1>');
				if(data1.bang == 'room')
				{
					divAppend.append('<table class="table"><thead><tr><th scope="col">#</th><th scope="col">Mã bài</th><th scope="col" style="width:500px">Địa chỉ</th><th scope="col">Giá</th><th scope="col">Người đăng</th><th scope="col">Ngày tạo</th></tr></thead><tbody id="noidung">');
					
					var noidungAppend = $('#noidung'); 
					data1.data.forEach(function(value){
						var nguoidung = value.user;


						var date = coverDate(value.created_at);
						var a = i++;
						noidungAppend.append('<tr>');
						noidungAppend.append('<td>'+a+'</td>');
						noidungAppend.append('<td>'+value.id+'</td>');
						
						noidungAppend.append('<td>'+value.address+'</td>');
						noidungAppend.append('<td>'+value.price+'</td>');
						nguoidung.forEach(function(value1){
						noidungAppend.append('<td>'+value1.FullName+'</td>');	
						});
						noidungAppend.append('<td>'+date+'</td>');
						noidungAppend.append('</tr>');
					});

					divAppend.append('</tbody>');
					divAppend.append('</table>');
				}
				if(data1.bang == 'User')
				{
					divAppend.append('<table class="table"><thead><tr><th scope="col">#</th><th scope="col">Tên người dùng</th><th scope="col" style="width:300px">email</th><th scope="col">Phone</th><th scope="col">Ngày sinh</th><th scope="col">Ngày tạo</th></tr></thead><tbody id="noidung">');
					
					var noidungAppend = $('#noidung'); 
					data1.data.forEach(function(value){
						console.log(value.id);
						var date = coverDate(value.created_at);
						
						var a = i++;
						noidungAppend.append('<tr>');
						noidungAppend.append('<td>'+a+'</td>');
						noidungAppend.append('<td>'+value.FullName+'</td>');
						
						noidungAppend.append('<td>'+value.email+'</td>');
						noidungAppend.append('<td>'+value.phone+'</td>');
						noidungAppend.append('<td>'+date+'</td>');
						noidungAppend.append('<td>'+value.date+'</td>');
						noidungAppend.append('</tr>');
					});

					divAppend.append('</tbody>');
					divAppend.append('</table>');
				}
				if(data1.bang == 'oder')
				{
					divAppend.append('<table class="table"><thead><tr><th scope="col">#</th><th scope="col">Mã booking</th><th scope="col">Người đặt</th><th scope="col">Người đăng</th><th scope="col" style="width:300px">Ngày tạo</tr></thead><tbody id="noidung">');
					
					var noidungAppend = $('#noidung'); 
					data1.data.forEach(function(value){
						var nguoidung = value.user;
						var nguoidang = value.nguoidang;
						var nguoihuy = value.user1;
						var date = coverDate(value.created_at);
						
						var a = i++;
						noidungAppend.append('<tr>');
						noidungAppend.append('<td>'+a+'</td>');
						noidungAppend.append('<td>'+value.id+'</td>');
						nguoidung.forEach(function(value1){
						noidungAppend.append('<td>'+value1.FullName+'</td>');	
						});
						nguoidang.forEach(function(value2){
							noidungAppend.append('<td>'+value2.FullName+'</td>');
						});
						noidungAppend.append('<td>'+date+'</td>');

						noidungAppend.append('</tr>');
					});

					divAppend.append('</tbody>');
					divAppend.append('</table>');
				}


			}
			if(data1.code == -2)
			{
				alert('Bạn chưa được cấp quyền');
			}


		});
	}
	function coverDate(date)
	{
		var event = new Date(date);

		var options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
		var dt = event.toLocaleString('en', options);
		return dt;
	}
</script>
@endsection