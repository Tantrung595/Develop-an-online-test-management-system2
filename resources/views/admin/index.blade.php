<!--
Author: W3layouts
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE HTML>
<html>
<head>
	<base href="{{asset('')}}">
<title>HomeLand. Admin Panel Category Flat Bootstrap Responsive Web Template | Home :: w3layouts</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Pooled Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- Bootstrap Core CSS -->
<link href="Admin_asset/css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="Admin_asset/css/style.css" rel='stylesheet' type='text/css' />
<link rel="stylesheet" href="Admin_asset/css/morris.css" type="text/css"/>
<!-- Graph CSS -->
<link href="Admin_asset/css/font-awesome.css" rel="stylesheet"> 
<!-- jQuery -->
<script src="Admin_asset/js/jquery-2.1.4.min.js"></script>

<!-- //jQuery -->
{{-- <link href='//fonts.googleapis.com/css?family=Roboto:700,500,300,100italic,100,400' rel='stylesheet' type='text/css'/>
<link href='//fonts.googleapis.com/css?family=Montserrat:400,700' rel='stylesheet' type='text/css'> --}}
<!-- lined-icons -->
<link rel="stylesheet" href="Admin_asset/css/icon-font.min.css" type='text/css' />
<script src="Admin_asset/js/Chart.js"></script>
<style>
</style>
<style type="text/css">
	.wait{
		color:blue;
	}
	.ok{
		color: green;
	}
	.block{
		color: orange ;
	}
	.del{
		color: red;
	}
	.addtt{
		cursor: pointer;
	}

</style><!-- //lined-icons -->
<style type="text/css">
	/*! ========================================================================
 * Bootstrap Toggle: bootstrap-toggle.css v2.2.0
 * http://www.bootstraptoggle.com
 * ========================================================================
 * Copyright 2014 Min Hur, The New York Times Company
 * Licensed under MIT
 * ======================================================================== */
.checkbox label .toggle,.checkbox-inline .toggle{margin-left:-20px;margin-right:5px}
.toggle{position:relative;overflow:hidden}
.toggle input[type=checkbox]{display:none}
.toggle-group{position:absolute;width:200%;top:0;bottom:0;left:0;transition:left .35s;-webkit-transition:left .35s;-moz-user-select:none;-webkit-user-select:none}
.toggle.off .toggle-group{left:-100%}
.toggle-on{position:absolute;top:0;bottom:0;left:0;right:50%;margin:0;border:0;border-radius:0}
.toggle-off{position:absolute;top:0;bottom:0;left:50%;right:0;margin:0;border:0;border-radius:0}
.toggle-handle{position:relative;margin:0 auto;padding-top:0;padding-bottom:0;height:100%;width:0;border-width:0 1px}
.toggle.btn{min-width:59px;min-height:34px}
.toggle-on.btn{padding-right:24px}
.toggle-off.btn{padding-left:24px}
.toggle.btn-lg{min-width:79px;min-height:45px}
.toggle-on.btn-lg{padding-right:31px}
.toggle-off.btn-lg{padding-left:31px}
.toggle-handle.btn-lg{width:40px}
.toggle.btn-sm{min-width:50px;min-height:30px}
.toggle-on.btn-sm{padding-right:20px}
.toggle-off.btn-sm{padding-left:20px}
.toggle.btn-xs{min-width:35px;min-height:22px}
.toggle-on.btn-xs{padding-right:12px}
.toggle-off.btn-xs{padding-left:12px}

</style>
<script type="text/javascript">
	/*! ========================================================================
 * Bootstrap Toggle: bootstrap-toggle.js v2.2.0
 * http://www.bootstraptoggle.com
 * ========================================================================
 * Copyright 2014 Min Hur, The New York Times Company
 * Licensed under MIT
 * ======================================================================== */
+function(a){"use strict";function b(b){return this.each(function(){var d=a(this),e=d.data("bs.toggle"),f="object"==typeof b&&b;e||d.data("bs.toggle",e=new c(this,f)),"string"==typeof b&&e[b]&&e[b]()})}var c=function(b,c){this.$element=a(b),this.options=a.extend({},this.defaults(),c),this.render()};c.VERSION="2.2.0",c.DEFAULTS={on:"On",off:"Off",onstyle:"primary",offstyle:"default",size:"normal",style:"",width:null,height:null},c.prototype.defaults=function(){return{on:this.$element.attr("data-on")||c.DEFAULTS.on,off:this.$element.attr("data-off")||c.DEFAULTS.off,onstyle:this.$element.attr("data-onstyle")||c.DEFAULTS.onstyle,offstyle:this.$element.attr("data-offstyle")||c.DEFAULTS.offstyle,size:this.$element.attr("data-size")||c.DEFAULTS.size,style:this.$element.attr("data-style")||c.DEFAULTS.style,width:this.$element.attr("data-width")||c.DEFAULTS.width,height:this.$element.attr("data-height")||c.DEFAULTS.height}},c.prototype.render=function(){this._onstyle="btn-"+this.options.onstyle,this._offstyle="btn-"+this.options.offstyle;var b="large"===this.options.size?"btn-lg":"small"===this.options.size?"btn-sm":"mini"===this.options.size?"btn-xs":"",c=a('<label class="btn">').html(this.options.on).addClass(this._onstyle+" "+b),d=a('<label class="btn">').html(this.options.off).addClass(this._offstyle+" "+b+" active"),e=a('<span class="toggle-handle btn btn-default">').addClass(b),f=a('<div class="toggle-group">').append(c,d,e),g=a('<div class="toggle btn" data-toggle="toggle">').addClass(this.$element.prop("checked")?this._onstyle:this._offstyle+" off").addClass(b).addClass(this.options.style);this.$element.wrap(g),a.extend(this,{$toggle:this.$element.parent(),$toggleOn:c,$toggleOff:d,$toggleGroup:f}),this.$toggle.append(f);var h=this.options.width||Math.max(c.outerWidth(),d.outerWidth())+e.outerWidth()/2,i=this.options.height||Math.max(c.outerHeight(),d.outerHeight());c.addClass("toggle-on"),d.addClass("toggle-off"),this.$toggle.css({width:h,height:i}),this.options.height&&(c.css("line-height",c.height()+"px"),d.css("line-height",d.height()+"px")),this.update(!0),this.trigger(!0)},c.prototype.toggle=function(){this.$element.prop("checked")?this.off():this.on()},c.prototype.on=function(a){return this.$element.prop("disabled")?!1:(this.$toggle.removeClass(this._offstyle+" off").addClass(this._onstyle),this.$element.prop("checked",!0),void(a||this.trigger()))},c.prototype.off=function(a){return this.$element.prop("disabled")?!1:(this.$toggle.removeClass(this._onstyle).addClass(this._offstyle+" off"),this.$element.prop("checked",!1),void(a||this.trigger()))},c.prototype.enable=function(){this.$toggle.removeAttr("disabled"),this.$element.prop("disabled",!1)},c.prototype.disable=function(){this.$toggle.attr("disabled","disabled"),this.$element.prop("disabled",!0)},c.prototype.update=function(a){this.$element.prop("disabled")?this.disable():this.enable(),this.$element.prop("checked")?this.on(a):this.off(a)},c.prototype.trigger=function(b){this.$element.off("change.bs.toggle"),b||this.$element.change(),this.$element.on("change.bs.toggle",a.proxy(function(){this.update()},this))},c.prototype.destroy=function(){this.$element.off("change.bs.toggle"),this.$toggleGroup.remove(),this.$element.removeData("bs.toggle"),this.$element.unwrap()};var d=a.fn.bootstrapToggle;a.fn.bootstrapToggle=b,a.fn.bootstrapToggle.Constructor=c,a.fn.toggle.noConflict=function(){return a.fn.bootstrapToggle=d,this},a(function(){a("input[type=checkbox][data-toggle^=toggle]").bootstrapToggle()}),a(document).on("click.bs.toggle","div[data-toggle^=toggle]",function(b){var c=a(this).find("input[type=checkbox]");c.bootstrapToggle("toggle"),b.preventDefault()})}(jQuery);
//# sourceMappingURL=bootstrap-toggle.min.js.map

</script>
</head> 
<body>
<script language="javascript" type="text/javascript">
	
</script>
<script type="text/javascript">

	$(document).ready(function(){
		if($("#tien_nghi").hasClass("active"))
		{
			var giatri = 1;
			var idbody1= "showtn";
			getvalueTT(giatri,idbody1);
		}
	});
	function GetPQ1(value)//hàm nay dùng ở trang account.blade.php
	{
		$.get("admin/getphanquyenUser/"+value,function(request){
			//console.log(request.data);
			request.data.forEach(function(value){
				//console.log(value);
				Checked(value.post,'#checkbox1');
				Checked(value.account,'#checkbox2');
				Checked(value.booking,'#checkbox3');
				Checked(value.report,'#checkbox4');
				Checked(value.thongke,'#checkbox5');
				Checked(value.phanquyen,'#checkbox6');
				Checked(value.quanlyanh,'#checkbox7');
				Checked(value.thuoctinh,'#checkbox8');
			});
		});
	}
	function Checked(number,checkboxRow)
	{
		var check="";
		if(number == 1)
		{			
			$(checkboxRow).prop('checked', true);
		}else
		{
			$(checkboxRow).prop('checked', false);
		}
		//$('#myCheckbox').prop('checked', true); // Checks it
		//$('#myCheckbox').prop('checked', false);
	}
	function DetailTT(value)
	{
		var id =$(value).data('id');
		var giatri =$(value).data('name');
		document.getElementById('detailTT').value=giatri; 
		document.getElementById('bang').value=$(value).data('st');;//tên bảng 
		document.getElementById('id').value=$(value).data('id');; //id 
		$('#myModal1').modal('toggle');
		$('#myModalDetail').modal('toggle');
	}

	function delTT(value)
	{
		var id =$(value).data('id');
		var bang =$(value).data('st');
				$.get("admin/delTT/"+id+"/"+bang,function(data){
					if(data.code ==1)
					{
						alert('Xóa thành công');
						$('#myModal1').modal('toggle');
						getvalueTT(1,bang);
					}
					if(data.code ==-1)
					{
						alert('Lỗi không xác định ' + data.e);
					}
					if(data.code ==-2)
					{
						alert(data.mess);
					}
				});
	}
	function getvalueTT(giatri,idbody1)
	{
		
		var idbody=$('#'+idbody1);
				var i = 0;
		      $.get("admin/getTT/"+giatri,function(data){
			        if(data.code ==1)
			        {
			        	idbody.empty();
			          data.data1.forEach(function(value){
			          	var b = i++;
			          	var c = value.created_at;
			          	var d = new Date(c); 
			          	
			          	idbody.append('<tr>');
			          		idbody.append('<td>'+i+'</td>');
			          		idbody.append('<td>'+value.name+'</td>');
			          		idbody.append('<td>'+d.toLocaleString()+'</td>');
			          		idbody.append('<td><a data-id="'+value.id+'" data-st="'+giatri+'" data-name="'+value.name+'" onclick="DetailTT(this)" class="fa fa-edit"></a><a data-id="'+value.id+'" data-st="'+giatri+'" onclick="delTT(this)" style="float:right" class="fa fa-trash"></a></td>');
			          	idbody.append('</tr>');

			          });
			        }
			        if(data.code == -1)
			        {
			          alert('Bạn không đủ quyền');
			        }
			    });
	}
	function ChangeeTT()//đổi tên thuộc tính
	{
		
		var giatri =document.getElementById('detailTT').value;
		var id =document.getElementById('id').value;
		var bang =document.getElementById('bang').value;
		changeTT(id,giatri,bang);
	}
	function changeTT(id,giatri,bang)
	{
		$.get("admin/thaydoiTT/"+id+"/"+giatri+"/"+bang+"",function(data){
			console.log(data);
			if(data.code ==1)
			{
				if(bang == 1)
				{
					idtdbody ='showtn';
				}
				if(bang == 2)
				{
					idtdbody ='showcv';
					
				}
				alert('Thay đổi thành công');
				$('#myModalDetail').modal('toggle');
				getvalueTT(bang,idtdbody);

			}
			if(data.code ==-1)
			{

				alert('Lỗi không xác định');
			}
			if(data.code ==-2)
			{
				alert('Bạn chưa được cấp quyền');
			}
		})
	}
</script>
{{-- modal chi tiet --}}
{{-- làm chức năng này . thay đổi tên các thuộc tính --}}
<div id="myModalDetail" class="modal fade" role="dialog">
  <div class="modal-dialog modal-sm">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Thay đổi</h4>
      </div>
      <div class="modal-body">
        <input style="width: 100%" type="text" name="" id="detailTT" value="">
        <input type="hidden" name="" id="bang" value="">
        <input type="hidden" name="" id="id" value="">
      </div>
      <div class="modal-footer">
      	<button type="button" onclick="ChangeeTT()" class="btn btn-success">Thay đổi</button>
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
{{-- end modal --}}
{{-- modal two tab --}}

<!-- Modal 1-->
<div class="modal fade" id="myModal1" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span>

                </button>
                 <h4 class="modal-title" id="myModalLabel">Quản lý các thuộc tính</h4>

            </div>
            <div class="modal-body">
                <div role="tabpanel">
                    <!-- Nav tabs -->
                    <ul class="nav nav-tabs" role="tablist">
                        <li id="tien_nghi" role="presentation" class="active"><a onclick="getvalueTT(1,'showtn')" href="#uploadTab" aria-controls="uploadTab" role="tab" data-toggle="tab">Tiện nghi</a>

                        </li>
                        <li id="cv" role="presentation"><a onclick="getvalueTT(2,'showcv')" href="#browseTab" aria-controls="browseTab" role="tab" data-toggle="tab">Chức vụ</a>

                        </li>
                    </ul>
                    <!-- Tab panes -->
                    <div style="margin-top:10px " class="tab-content">
                    	{{-- phần danh cho tiện nghi --}}
                        <div role="tabpanel" class="tab-pane active" id="uploadTab">
                        <table class="table">
							  <thead>
							    <tr>

							    </tr>
							  </thead>
							  <tbody id="showtn">

							  </tbody>
						</table>
                    	</div>
                    	{{-- phần danh cho chức vụ --}}
                        <div role="tabpanel" class="tab-pane" id="browseTab">
                        	<table class="table">
							  <thead>
							    <tr>
							      <th scope="col">#</th>
							      <th scope="col">Name</th>
							      <th scope="col">Ngày tạo</th>
							    </tr>
							  </thead>
							  <tbody id="showcv">

							  </tbody>
						</table>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
{{-- end modal --}}
   <div class="page-container">
   <!--/content-inner-->
<div class="left-content">
	   <div class="mother-grid-inner">
             <!--header start here-->
				<div class="header-main">
					<div class="logo-w3-agile">
								<h1><a href="admin">HomeLand.</a></h1>
							</div>
					<div class="w3layouts-left">
							
							<!--search-box-->
								<div class="w3-search-box">
									<form action="admin/searchadmin" method="post" enctype="multipart/form-data">
										 <input type="hidden" name="_token" value="{{csrf_token()}}"/>
										<input type="text" name="txtsearch" placeholder="Search..." required="">	
										<input type="submit" value="">					
									</form>
								</div><!--//end-search-box-->
							<div class="clearfix"> </div>
						 </div>
						 <script type="text/javascript">

						 </script>
						 <div style="height: 70px ; color: #ffffff" class="w3layouts-right">
							<div  id="MyClockDisplay" class="profile_details_left" onload="showTime()"><!--notifications of menu start -->
								
								<div class="clearfix"> </div>
							</div>
							<div  id="MyClockDisplay1" class="profile_details_left" onload="showdate()"><!--notifications of menu start -->
								
								<div class="clearfix"> </div>
							</div>
							<!--notification menu end -->
							<script type="text/javascript">
										function ShowDate()
										{
											date1 = new Date();
											var day = date1.getDate();
											var mm = date1.getMonth() +1;
											var yy= date1.getFullYear();
											var date ="Ngày "+day+" Tháng "+mm+" Năm "+yy
											document.getElementById("MyClockDisplay1").textContent = date;
											
										}
										function showTime(){
										    var date = new Date();
										    var h = date.getHours(); // 0 - 23
										    var m = date.getMinutes(); // 0 - 59
										    var s = date.getSeconds(); // 0 - 59
										    var session = "Sáng";
										    
										    if(h == 0){
										        h = 12;
										    }
										    
										    if(h > 12){
										        h = h - 12;
										        session = "Chiều";
										    }
										    
										    h = (h < 10) ? "0" + h : h;
										    m = (m < 10) ? "0" + m : m;
										    s = (s < 10) ? "0" + s : s;
										    
										    var time = h + ":" + m + ":" + s + " " + session;
										    //sdocument.getElementById("MyClockDisplay").innerText = time +day;
											
										    document.getElementById("MyClockDisplay").textContent = time;
										    
										    setTimeout(showTime, 1000);
										    
										}
										ShowDate();
										showTime();
							</script>
							<div class="clearfix"> </div>				
						</div>
						<div class="profile_details w3l">		
								<ul>
									<li class="dropdown profile_details_drop">
										<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
											<div class="profile_img">	
												<span class="prfil-img"><img src="User/{{Auth::user()->img}}" alt=""> </span> 
												<div class="user-name" style="display: contents;">
													<p>{{Auth::user()->name}}</p>
													<span>{{Auth::user()->FullName}}</span>
												</div>
												<i class="fa fa-angle-down"></i>
												<i class="fa fa-angle-up"></i>
												<div class="clearfix"></div>	
											</div>	
										</a>
										<ul class="dropdown-menu drp-mnu">
											<li> <a href="admin/profile"><i class="fa fa-user"></i> Profile</a> </li> 
											<li> <a href="User/log_out"><i class="fa fa-sign-out"></i> Logout</a> </li>
										</ul>
									</li>
								</ul>
							</div>
							
				     <div class="clearfix"> </div>	
				</div>
<!--heder end here-->
</div>
</div>
<div class="left-content">
	   <div class="mother-grid-inner">


@yield('noidung')


@yield('js')
</div>

</div>
<div style="margin-top: 20px" class="left-content">
	<div>
			<footer style="text-align: center;">
		<p>Home Land | Nguyễn Thanh Nguyên 16035381| Power by Laravel</p>
	</footer>
	</div>


</div>

<!-- script-for sticky-nav -->
		<script>
		$(document).ready(function() {
					
			 var navoffeset=$(".header-main").offset().top;
			 $(window).scroll(function(){
				var scrollpos=$(window).scrollTop(); 
				if(scrollpos >=navoffeset){
					$(".header-main").addClass("fixed");
				}else{
					$(".header-main").removeClass("fixed");
				}
			 });
			 
		});
		</script>
		<!-- /script-for sticky-nav -->
<!--inner block start here-->
<div class="inner-block">

</div>
<!--inner block end here-->
<!--copy rights start here-->
{{-- <div class="copyrights">
	 <p>Home Lane | 
performed by GiapThanhQuoc - 151A010286 - VHU University  - Power by Laravel </p>
</div>	 --}}
<!--COPY rights end here-->

</div>
  <!--//content-inner-->
			<!--/sidebar-menu-->
				<div class="sidebar-menu">
					<header class="logo1">
						<a class="sidebar-icon"> <span class="fa fa-bars"></span> </a> 
					</header>
						<div style="border-top:1px ridge rgba(255, 255, 255, 0.15)"></div>
                           <div class="menu">
									<ul id="menu" >
										<li><a href="admin"><i class="fa fa-tachometer"></i> <span>Dashboard</span><div class="clearfix"></div></a></li>
										<li id="menu-academico" ><a><i class="fa fa-list-ul" aria-hidden="true"></i><span> Bài Đăng</span> <span class="fa fa-angle-right" style="float: right"></span><div class="clearfix"></div></a>
										   <ul id="menu-academico-sub" >
										   	<li id="menu-academico-avaliacoes" ><a href="admin/Room/GetAllRoom/0">Tất cả</a></li>
										   	{{-- <li id="menu-academico-avaliacoes" ><a href="admin/Room/hot">Hot</a></li> --}}
										   <li id="menu-academico-avaliacoes" ><a href="admin/Room/GetAllRoom/1">Chưa Duyệt<span style="margin-left: 10px; background-color: white; color: red;">{{$countRoomchuaduyet}}</span></a></li>
											
											<li id="menu-academico-avaliacoes" ><a href="admin/Room/GetAllRoom/3">Đã Khoá<span style="margin-left: 10px; background-color: white; color: red;">{{$countRoomdahuy}}</span></a></li>
										  </ul>
										</li>
										<li id="menu-academico" ><a><i class="fa fa-first-order" aria-hidden="true"></i><span>Quản lí Booking</span> <span class="fa fa-angle-right" style="float: right"></span><div class="clearfix"></div></a>
										   <ul id="menu-academico-sub" >
										   <li id="menu-academico-avaliacoes" ><a href="admin/booking/get">All Booking</a></li>
											<li id="menu-academico-avaliacoes" ><a href="admin/booking/dangcho">Đang Chờ</a></li>
											<li id="menu-academico-avaliacoes" ><a href="admin/booking/thanhcong">Thành Công</a></li>
											<li id="menu-academico-avaliacoes" ><a href="admin/booking/huy">Đã Huỷ</a></li>
										  </ul>
										</li>
										<li id="menu-academico" ><a><i class="fa fa-user" aria-hidden="true"></i><span> Tài Khoản Người Dùng</span> <span class="fa fa-angle-right" style="float: right"></span><div class="clearfix"></div></a>
										   <ul id="menu-academico-sub" >
										   <li id="menu-academico-avaliacoes" ><a href="admin/User/get">Tất cả</a></li>
											<li id="menu-academico-avaliacoes" ><a href="admin/User/viewlock">Đã Khoá</a></li>
											
										  </ul>
										</li>
										<li id="menu-academico" ><a><i class="fa fa-minus-circle" aria-hidden="true"></i><span> Report</span> <span class="fa fa-angle-right" style="float: right"></span><div class="clearfix"></div></a>
										   <ul id="menu-academico-sub" >
										   <li id="menu-academico-avaliacoes" ><a href="admin/Report/get">Tất cả</a></li>
											<li id="menu-academico-avaliacoes" ><a href="admin/Report/viewlock">Chưa Đọc<span style="margin-left: 10px; background-color: white; color: red;">{{$rp1}}</span></a></li>
											
										  </ul>
										</li>
										<li id="menu-academico" ><a href="admin/statistical/Home"><i class="fa fa-bar-chart"></i><span>Thống kê</span><div class="clearfix"></div></a></li>
										<li id="menu-academico" ><a href="admin/maps"><i class="fa fa-map"></i><span>Maps</span><div class="clearfix"></div></a></li>
										<li id="menu-academico" ><a href="admin/phan-quyen/Index"><i class="fa fa-code-fork"></i><span>Phân Quyền</span><div class="clearfix"></div></a></li>
										<li id="menu-academico" ><a href="admin/quan-ly-anh"><i class="fa fa-picture-o"></i><span>Quản lý ảnh</span><div class="clearfix"></div></a></li>
										{{-- thêm các thuộc tính --}}
										<li id="menu-academico" ><a><i class="fa fa-clone" aria-hidden="true"></i><span> Thêm các thuộc tính</span> <span class="fa fa-angle-right" style="float: right"></span><div class="clearfix"></div></a>
										   <ul id="menu-academico-sub" >
										   <li id="menu-academico-avaliacoes" ><a class="addtt" data-ac="1" onclick="ShowmodalAdd(this)">Tiện nghi</a></li>
											<li id="menu-academico-avaliacoes" ><a class="addtt" data-ac="2" onclick="ShowmodalAdd(this)">Chức vụ</a></li>
											<li id="menu-academico-avaliacoes" ><a class="addtt" onclick="Showmodal2tab(this)" >Quản lý</a></li>
											
										  </ul>
										</li>
										{{----}}

								  </ul>
								</div>
							  </div>
							  <div class="clearfix"></div>		
							</div>
							<script>
							var toggle = true;
										
							$(".sidebar-icon").click(function() {                
							  if (toggle)
							  {
								$(".page-container").addClass("sidebar-collapsed").removeClass("sidebar-collapsed-back");
								$("#menu span").css({"position":"absolute"});
							  }
							  else
							  {
								$(".page-container").removeClass("sidebar-collapsed").addClass("sidebar-collapsed-back");
								setTimeout(function() {
								  $("#menu span").css({"position":"relative"});
								}, 400);
							  }
											
											toggle = !toggle;
										});
							</script>
<!--js -->
{{-- modal --}}
<script type="text/javascript">
	$(document).ready(function(){
		  $('#selectCVPOP1123123123').change(function(){
		  alert($(this).val());
		  });
	});

</script>
<script type="text/javascript">
	function Showmodal2tab(value)
	{
		$('#myModal1').modal('toggle');
	}
	function ShowmodalAdd(value)
	{
		var text = value.text;
		var id =$(value).data('ac');
		$('#modalAdd').text(text);
		$('#checkadd').val(id);
		$('#myModalAdd').modal('toggle');
	}
	$(document).ready(function(){
			$('#gogogo').click(function(){
			var id = document.getElementById('checkadd').value;//mã bảng cần thêm 1:là tiện nghi , 2 là chức vụ
			var name = document.getElementById('textName1').value;//giá trị cần insert
			if(name.length < 3)
			{
				alert('Tên phải hơn 3 ký tự');
				return false;
			}else{
				Ajaxxxxxxxxx(id,name);
				$('#modalAdd').text('');
				$('#checkadd').val('');
				$('#myModalAdd').modal('toggle');
			}

			
		});
	});

	function Ajaxxxxxxxxx(data,data1)
	{
		var _token=$('input[name="_token"]').val();
		url="admin/addTT";
		$.ajax({
			url:url,
			data:{table:data , name:data1,	_token:_token},
			method:'post',
			success:function(data){
				if(data.code ==1)
				{
					alert('Thành công'); 
				}
				if(data.code == -1)
				{
					
					alert(data.data+" "+data.mess); 
				}
				if(data.code == -2)
				{
					
					alert(data.mess); 
				}
			}

		});
	}
</script>
<div id="myModalAdd" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title"><p id="modalAdd"></p></h4>
      </div>
      <div class="modal-body">
        
            <div class="form-group">
                <label for="pwd">Tên</label>
                <input type="text" class="form-control"  id="textName1">

                <input id="checkadd" type="hidden" value="" name="">
            </div>
        	<div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

                  <button type="submit" style="float: left;" id="gogogo" class="btn btn-success">Tạo</button>
            </div>
        
      </div>
      <div class="modal-footer">
        
      </div>
    </div>

{{-- end modal --}}
<script src="Admin_asset/js/jquery.nicescroll.js"></script>
<script src="Admin_asset/js/scripts.js"></script>
   <script src="Admin_asset/js/bootstrap.min.js"></script>

		<script type="text/javascript" src="Admin_asset/js/jquery.jqcandlestick.min.js"></script>
		<link rel="stylesheet" type="text/css" href="Admin_asset/css/jqcandlestick.css" />
</body>
</html>