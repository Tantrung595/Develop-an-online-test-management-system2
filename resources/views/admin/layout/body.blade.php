@extends('admin/index')
@section('noidung')
<!--four-grids here-->
@if(session('Mess'))
<script type="text/javascript">
    $(document).ready(function(){
        alert('Chưa cấp quyền');
    });
</script>
@endif
		<div class="four-grids">
					<div class="col-md-3 four-grid">
						<div class="four-agileits">
							<div class="icon">
								<i class="glyphicon glyphicon-user" aria-hidden="true"></i>
							</div>
							<div class="four-text">
								<h3>User</h3>
								<h4> {{$countUser}} </h4>
								
							</div>
							
						</div>
					</div>
					<div class="col-md-3 four-grid">
						<div class="four-agileinfo">
							<div class="icon">
								<i class="glyphicon glyphicon-list-alt" aria-hidden="true"></i>
							</div>
							<div class="four-text">
								<h3>Phòng</h3>
								<h4>{{$baidang}}</h4>

							</div>
							
						</div>
					</div>
					<div class="col-md-3 four-grid">
						<div class="four-w3ls">
							<div class="icon">
								<i class="glyphicon glyphicon-folder-open" aria-hidden="true"></i>
							</div>
							<div class="four-text">
								<h3>Report</h3>
								<h4>{{$CountBaoCao}}</h4>
								
							</div>
							
						</div>
					</div>
					<div class="col-md-3 four-grid">
						<div class="four-wthree">
							<div class="icon">
								<i class="glyphicon glyphicon-briefcase" aria-hidden="true"></i>
							</div>
							<div class="four-text">
								<h3>Booking</h3>
								<h4>{{$CountBooking}}</h4>
								
							</div>
							
						</div>
					</div>
					<div class="clearfix"></div>
				</div>
<!--//four-grids here-->
<!--agileinfo-grap-->

	<!--//agileinfo-grap-->
	<!--photoday-section-->	
    <!--thong ke pie--> 
    <div style="display: none;">
        <input type="hidden" name="" id="lh1" value="{{$lh1}}">
        <input type="hidden" name="" id="lh2" value="{{$lh2}}">
        <input type="hidden" name="" id="lh5" value="{{$lh5}}">
        <input type="hidden" name="" id="lh6" value="{{$lh6}}">
    </div>	
<!--end--> 
<!-- thog ke bai dang -->
   <div style="display: none;">
        <input type="hidden" name="" id="thang1" value="{{$t1}}">
        <input type="hidden" name="" id="thang2" value="{{$t2}}">
        <input type="hidden" name="" id="thang3" value="{{$t3}}">
        <input type="hidden" name="" id="thang4" value="{{$t4}}">
        <input type="hidden" name="" id="thang5" value="{{$t5}}">
        <input type="hidden" name="" id="thang6" value="{{$t6}}">
        <input type="hidden" name="" id="thang7" value="{{$t7}}">
        <input type="hidden" name="" id="thang8" value="{{$t8}}">
        <input type="hidden" name="" id="thang9" value="{{$t9}}">
        <input type="hidden" name="" id="thang10" value="{{$t10}}">
        <input type="hidden" name="" id="thang11" value="{{$t11}}">
        <input type="hidden" name="" id="thang12" value="{{$t12}}">
    </div>
    <div style="display: none;">
        <input type="hidden" name="" id="booking1" value="{{$booking1}}">
        <input type="hidden" name="" id="booking2" value="{{$booking2}}">
        <input type="hidden" name="" id="booking3" value="{{$booking3}}">
        <input type="hidden" name="" id="booking4" value="{{$booking4}}">
        <input type="hidden" name="" id="booking5" value="{{$booking5}}">
        <input type="hidden" name="" id="booking6" value="{{$booking6}}">
        <input type="hidden" name="" id="booking7" value="{{$booking7}}">
        <input type="hidden" name="" id="booking8" value="{{$booking8}}">
        <input type="hidden" name="" id="booking9" value="{{$booking9}}">
        <input type="hidden" name="" id="booking10" value="{{$booking10}}">
        <input type="hidden" name="" id="booking11" value="{{$booking11}}">
        <input type="hidden" name="" id="booking12" value="{{$booking12}}">
    </div>
        <div style="display: none;">
        <input type="hidden" name="" id="huybooking1" value="{{$huybooking1}}">
        <input type="hidden" name="" id="huybooking2" value="{{$huybooking2}}">
        <input type="hidden" name="" id="huybooking3" value="{{$huybooking3}}">
        <input type="hidden" name="" id="huybooking4" value="{{$huybooking4}}">
        <input type="hidden" name="" id="huybooking5" value="{{$huybooking5}}">
        <input type="hidden" name="" id="huybooking6" value="{{$huybooking6}}">
        <input type="hidden" name="" id="huybooking7" value="{{$huybooking7}}">
        <input type="hidden" name="" id="huybooking8" value="{{$huybooking8}}">
        <input type="hidden" name="" id="huybooking9" value="{{$huybooking9}}">
        <input type="hidden" name="" id="huybooking10" value="{{$huybooking10}}">
        <input type="hidden" name="" id="huybooking11" value="{{$huybooking11}}">
        <input type="hidden" name="" id="huybooking12" value="{{$huybooking12}}">
    </div>

    <div style="display: none;">
        <input type="hidden" name="" id="thbooking1" value="{{$thbooking1}}">
        <input type="hidden" name="" id="thbooking2" value="{{$thbooking2}}">
        <input type="hidden" name="" id="thbooking3" value="{{$thbooking3}}">
        <input type="hidden" name="" id="thbooking4" value="{{$thbooking4}}">
        <input type="hidden" name="" id="thbooking5" value="{{$thbooking5}}">
        <input type="hidden" name="" id="thbooking6" value="{{$thbooking6}}">
        <input type="hidden" name="" id="thbooking7" value="{{$thbooking7}}">
        <input type="hidden" name="" id="thbooking8" value="{{$thbooking8}}">
        <input type="hidden" name="" id="thbooking9" value="{{$thbooking9}}">
        <input type="hidden" name="" id="thbooking10" value="{{$thbooking10}}">
        <input type="hidden" name="" id="thbooking11" value="{{$thbooking11}}">
        <input type="hidden" name="" id="thbooking12" value="{{$thbooking12}}">
    </div>
    <div style="display: none;">
        <input type="hidden" name="" id="tcbooking1" value="{{$tcbooking1}}">
        <input type="hidden" name="" id="tcbooking2" value="{{$tcbooking2}}">
        <input type="hidden" name="" id="tcbooking3" value="{{$tcbooking3}}">
        <input type="hidden" name="" id="tcbooking4" value="{{$tcbooking4}}">
        <input type="hidden" name="" id="tcbooking5" value="{{$tcbooking5}}">
        <input type="hidden" name="" id="tcbooking6" value="{{$tcbooking6}}">
        <input type="hidden" name="" id="tcbooking7" value="{{$tcbooking7}}">
        <input type="hidden" name="" id="tcbooking8" value="{{$tcbooking8}}">
        <input type="hidden" name="" id="tcbooking9" value="{{$tcbooking9}}">
        <input type="hidden" name="" id="tcbooking10" value="{{$tcbooking10}}">
        <input type="hidden" name="" id="tcbooking11" value="{{$tcbooking11}}">
        <input type="hidden" name="" id="tcbooking12" value="{{$tcbooking12}}">
    </div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/1.3.8/FileSaver.js"></script>
<script type="text/javascript">
    function Export(value)
    {
        var id = "#"+$(value).data('id');
        var dinhdang = value.text;
        StarExport(id , dinhdang);
    }
    function StarExport(id , dinhdang)
    {
        $(id).get(0).toBlob(function(blob){
            saveAs(blob,"char_"+id+"."+dinhdang+"")
        })
    }
</script>
        <div class="w3-agile-chat">
            
                <div class="charts">
                    <div class="col-md-13 w3layouts-char">
                        <div class="charts-grids widget">

                            <div style="width: 100%" class="pull-right">

                            <div style="width: 100%"  class="btn-group">
                                <a >Thống kê booking</a>
                              <a style="float: right;" aria-expanded="false" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                Export <i class="fa fa-angle-down"></i>
                              </a>
                              <ul class="dropdown-menu pull-right" role="menu">
                                <li class="divider"></li>
                                <li><a style="cursor: pointer;" data-id="bar" onclick="Export(this);">PNG</a></li>

                                 <li class="divider"></li>
                                <li><a style="cursor: pointer;" data-id="bar" onclick="Export(this);">JPG</a></li>
                                 <li class="divider"></li>
                                
                              </ul>
                            </div>
                            
                             </div>
                            <canvas id="bar"> </canvas>
                        </div>
                    </div>
                </div>
                 <div class="clearfix"> </div>
                <div class="charts">
                    
                    <div class="col-md-8 w3-char">
                        <div class="charts-grids widget states-mdl">
                            
                            <div style="width: 100%" class="btn-group">
                                
                              <a style="float: right;" aria-expanded="false" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                Export <i class="fa fa-angle-down"></i>
                              </a>
                              <a>
                                Bài đăng <i class="fa fa-angle-down"></i>
                              </a>
                              <ul class="dropdown-menu pull-right" role="menu">
                                <li class="divider"></li>
                                <li><a style="cursor: pointer;" data-id="line" onclick="Export(this);">PNG</a></li>

                                 <li class="divider"></li>
                                <li><a style="cursor: pointer;" data-id="line" onclick="Export(this);">JPG</a></li>
                                 <li class="divider"></li>
                                
                              </ul>
                            </div>
                            <canvas id="line"> </canvas>
                        </div>
                    </div>
                    <div class="col-md-4 w3l-char">
                        <div class="charts-grids widget">
                             <div class="btn-group" style="width: 100%">

                              <a style="float: right;" aria-expanded="false" class="btn btn-default btn-xs dropdown-toggle" data-toggle="dropdown">
                                Export <i class="fa fa-angle-down"></i>
                              </a>
                              <a>Theo loại hình</a>
                              <ul class="dropdown-menu pull-right" role="menu">
                                <li class="divider"></li>
                                <li><a style="cursor: pointer;" data-id="pie" onclick="Export(this);">PNG</a></li>

                                 <li class="divider"></li>
                                <li><a style="cursor: pointer;" data-id="pie" onclick="Export(this);">JPG</a></li>
                                 <li class="divider"></li>
                                
                              </ul>
                            </div>
                            <canvas id="pie"> </canvas>
                        </div>
                    </div>
                    <div class="clearfix"> </div>
                             <script>
                                var lh1 = document.getElementById('lh1').value;
                                var lh2 = document.getElementById('lh2').value;
                                var lh5 = document.getElementById('lh5').value;
                                var lh6 = document.getElementById('lh6').value;
                                var thang1 = document.getElementById('thang1').value;
                                var thang2 = document.getElementById('thang2').value;
                                var thang3 = document.getElementById('thang3').value;
                                var thang4 = document.getElementById('thang4').value;
                                var thang5 = document.getElementById('thang5').value;
                                var thang6 = document.getElementById('thang6').value;
                                var thang7 = document.getElementById('thang7').value;
                                var thang8 = document.getElementById('thang8').value;
                                var thang9 = document.getElementById('thang9').value;
                                var thang10 = document.getElementById('thang10').value;
                                var thang11 = document.getElementById('thang11').value;
                                var thang12 = document.getElementById('thang12').value;
                                var booking1 = document.getElementById('booking1').value;
                                var booking2 = document.getElementById('booking2').value;
                                var booking3 = document.getElementById('booking3').value;
                                var booking4 = document.getElementById('booking4').value;
                                var booking5 = document.getElementById('booking5').value;
                                var booking6 = document.getElementById('booking6').value;
                                var booking7 = document.getElementById('booking7').value;
                                var booking8 = document.getElementById('booking8').value;
                                var booking9 = document.getElementById('booking9').value;
                                var booking10 = document.getElementById('booking10').value;
                                var booking11 = document.getElementById('booking11').value;
                                var booking12 = document.getElementById('booking12').value;
                                var huybooking1 = document.getElementById('huybooking1').value;
                                var huybooking2 = document.getElementById('huybooking2').value;
                                var huybooking3 = document.getElementById('huybooking3').value;
                                var huybooking4 = document.getElementById('huybooking4').value;
                                var huybooking5 = document.getElementById('huybooking5').value;
                                var huybooking6 = document.getElementById('huybooking6').value;
                                var huybooking7 = document.getElementById('huybooking7').value;
                                var huybooking8 = document.getElementById('huybooking8').value;
                                var huybooking9 = document.getElementById('huybooking9').value;
                                var huybooking10 = document.getElementById('huybooking10').value;
                                var huybooking11 = document.getElementById('huybooking11').value;
                                var huybooking12 = document.getElementById('huybooking12').value;
                                var thbooking1 = document.getElementById('thbooking1').value;
                                var thbooking2 = document.getElementById('thbooking2').value;
                                var thbooking3 = document.getElementById('thbooking3').value;
                                var thbooking4 = document.getElementById('thbooking4').value;
                                var thbooking5 = document.getElementById('thbooking5').value;
                                var thbooking6 = document.getElementById('thbooking6').value;
                                var thbooking7 = document.getElementById('thbooking7').value;
                                var thbooking8 = document.getElementById('thbooking8').value;
                                var thbooking9 = document.getElementById('thbooking9').value;
                                var thbooking10 = document.getElementById('thbooking10').value;
                                var thbooking11 = document.getElementById('thbooking11').value;
                                var thbooking12 = document.getElementById('thbooking12').value;
                                var tcbooking1 = document.getElementById('tcbooking1').value;
                                var tcbooking2 = document.getElementById('tcbooking2').value;
                                var tcbooking3 = document.getElementById('tcbooking3').value;
                                var tcbooking4 = document.getElementById('tcbooking4').value;
                                var tcbooking5 = document.getElementById('tcbooking5').value;
                                var tcbooking6 = document.getElementById('tcbooking6').value;
                                var tcbooking7 = document.getElementById('tcbooking7').value;
                                var tcbooking8 = document.getElementById('tcbooking8').value;
                                var tcbooking9 = document.getElementById('tcbooking9').value;
                                var tcbooking10 = document.getElementById('tcbooking10').value;
                                var tcbooking11 = document.getElementById('tcbooking11').value;
                                var tcbooking12 = document.getElementById('tcbooking12').value;
                                var barChartData = {
                                    labels : ["Jan","Feb","March","April","May","June","July","Augst","Septemper","October","November","December"],
                                    datasets : [
                                        {//Tổng
                                            fillColor : "Yellow",//màu trong
                                            strokeColor : "#Yellow",//màu viền chưa trỏ chuột
                                            highlightFill: "Yellow",//lcik chuột đổi màu
                                            highlightStroke: "Yellow",//màu viên đã trở
                                            data : [booking1,booking2,booking3,booking4,booking5,booking6,booking7,booking8,booking9,booking10,booking11,booking12]
                                        },
                                        {//da huy
                                            fillColor : "rgb(199, 54, 39)",
                                            strokeColor : "rgba(233, 78, 2, 0.9)",
                                            highlightFill: "#e74c3c",
                                            highlightStroke: "#e74c3c",
                                            data : [huybooking1,huybooking2,huybooking3,huybooking4,huybooking5,huybooking6,huybooking7,huybooking8,huybooking9,huybooking10,huybooking11,huybooking12]
                                        },
                                        {//dang tien hanh
                                            fillColor : "rgb(23, 136, 210)",
                                            strokeColor : "rgba(79, 82, 186, 0.9)",
                                            highlightFill: "#1b93e1",
                                            highlightStroke: "#1b93e1",
                                            data : [thbooking1,thbooking2,thbooking3,thbooking4,thbooking5,thbooking6,thbooking7,thbooking8,thbooking9,thbooking10,thbooking11,thbooking12]
                                        }
                                        ,//thanhcong
                                        {
                                            fillColor : "Green",
                                            strokeColor : "Green",
                                            highlightFill: "Green",
                                            highlightStroke: "Green",
                                            data : [tcbooking1,tcbooking2,tcbooking3,tcbooking4,tcbooking5,tcbooking6,tcbooking7,tcbooking8,tcbooking9,tcbooking10,tcbooking11,tcbooking12]
                                        }

                                    ]
                                    
                                };
                                var lineChartData = {
                                    labels : ["Jan","Feb","March","April","May","June","July","Augst","Septemper","October","November","December"],
                                    datasets : [
                                        {
                                            fillColor : "#bce8f1",
                                            strokeColor : "Green",
                                            pointColor : "Green",
                                            pointStrokeColor : "Green",
                                            data : [thang1,thang2,thang3,thang4,thang5,thang6,thang7,thang8,thang9,thang10,thang11,thang12]

                                        
                                        }
                                        //,
                                        // {
                                        //     fillColor : "#a2d200",
                                        //     strokeColor : "red",
                                        //     pointColor : "red",
                                        //     pointStrokeColor : "red",
                                        //     data : [10,20,40,50,100,200,300,400,500,600,700,800]

                                        
                                        // }                                        
                                        ]
                                    
                                };
                                var pieData = [
                                        {
                                            value: lh1,
                                            color:"rgb(23, 136, 210)",
                                            label: "Trọ cho thuê"
                                        },
                                        {
                                            value : lh2,
                                            color : "rgb(199, 54, 39)",
                                            label: "Bán nhà"
                                        },
                                        {
                                            value : lh5,
                                            color : "Green",
                                            label: "Ở ghép"
                                        },
                                        {
                                            value : lh6,
                                            color : "rgb(135, 66, 165)",
                                            label: "Nhà Nghỉ",
                                            
                                        }
                                        
                                    ];
                                
                            new Chart(document.getElementById("line").getContext("2d")).Line(lineChartData);
                            new Chart(document.getElementById("bar").getContext("2d")).Bar(barChartData);
                            new Chart(document.getElementById("pie").getContext("2d")).Pie(pieData);
                            
                            </script>
                            
                </div>
            </div>      



                    	<div class="col-sm-8 wthree-crd">
                            <div class="card" style="height: 460px;">
                                <div class="card-body">
                                    <div class="widget widget-report-table">
                                        <header class="widget-header m-b-15">
                                        </header>
                                        
                                        <div class="row m-0 md-bg-grey-100 p-l-20 p-r-20">
                                            <div class="col-md-6 col-sm-6 col-xs-6 w3layouts-aug">
                                                <h3></h3>
                                                <p>Top bài đăng</p>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-xs-6 ">
                                            </div>
                                        </div>
                                        
                                        <div class="widget-body p-15">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Tiêu đề</th>
                                                        <th>Người đăng</th>
                                                        <th>View</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($countviewroom as $viewroom)
                                                    <tr>
                                                        <td>{{$viewroom->id}}</td>
                                                        <td><a href="admin/Room/edit/{{$viewroom->id}}">{{$viewroom->title}}</a></td>
                                                        @foreach($viewroom->User as $user)
                                                        <td>{{$user->FullName}}</td>
                                                        @endforeach
                                                        
                                                        <td>{{$viewroom->view}}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    	<div  class="col-sm-4 w3-agile-crd">
                            <div class="card" style="height: 460px;">
                                <div class="card-body card-padding">
                                    <div class="widget" >
                                        <header class="widget-header">
                                            <h4 class="widget-title">Cập nhật bài đăng</h4>
                                        </header>
                                        <hr class="widget-separator">
                                        <div class="widget-body">
                                            <div class="streamline" id="Activities">

                                                
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
						<div class="clearfix"></div>

                        <div class="col-sm-8 wthree-crd">
                            <div class="card" style="height: 460px;">
                                <div class="card-body">
                                    <div class="widget widget-report-table">
                                        <header class="widget-header m-b-15">
                                        </header>
                                        
                                        <div class="row m-0 md-bg-grey-100 p-l-20 p-r-20">
                                            <div class="col-md-6 col-sm-6 col-xs-6 w3layouts-aug">
                                                <h3></h3>
                                                <p>Top bài hot <span style="color: red;">{{$hot}}</span></p>
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-xs-6 ">
                                            </div>
                                        </div>
                                        
                                        <div class="widget-body p-15">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Tiêu đề</th>
                                                        <th>Người đăng</th>
                                                        <th>Tắt</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="capnhathot">
                                                    
                                                </tbody>
                                            </table>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div  class="col-sm-4 w3-agile-crd">
                                                        <div class="card" style="height: 460px;">
                                <div class="card-body card-padding">
                                    <div class="widget" >
                                        <header class="widget-header">
                                            <h4 class="widget-title">Cập nhật Report</h4>
                                        </header>
                                        <hr class="widget-separator">
                                        <div class="widget-body">
                                            <div class="streamline" id="Activities1">

                                                
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                                                <div class="clearfix"></div>
                        <div class="col-sm-8 wthree-crd">
                            <div class="card" style="height: 300px;">
                                <div class="card-body">
                                    <div class="widget widget-report-table">
                                        <header class="widget-header m-b-15">
                                        </header>
                                        
                                        <div class="row m-0 md-bg-grey-100 p-l-20 p-r-20">
                                            <div class="col-md-6 col-sm-6 col-xs-6 w3layouts-aug">
                                                <h3>Xếp hạng</h3>
                                                
                                            </div>
                                            <div class="col-md-6 col-sm-6 col-xs-6 ">
                                            </div>
                                        </div>

                                        <div class="widget-body p-15">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <tr>
                                                        <th></th>
                                                        <th>Tên</th>
                                                        <th>Số lượng</th>
                                                         @php

                                                         @endphp

                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <th>
                                                            Người đăng tin nhiều nhất
                                                        </th>
                                                        <td>
                                                            {{$GetUserPost[1]}}
                                                        </td>
                                                        <td>
                                                            {{$GetUserPost[0]}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Người Booking nhiều nhất
                                                        </th>
                                                        <td>
                                                            {{$GetUserbooking[1]}}
                                                        </td>
                                                        <td>
                                                            {{$GetUserbooking[0]}}
                                                        </td>
                                                    </tr>
                                                    <tr>
                                                        <th>
                                                            Người Report nhiều nhất
                                                        </th>
                                                        <td>
                                                            {{$GetUserReport[1]}}
                                                        </td>
                                                        <td>
                                                            {{$GetUserReport[0]}}
                                                        </td>
                                                    </tr>
                                                                                          
                                                </tbody>
                                            </table>    
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div  class="col-sm-4 w3-agile-crd">
                                                        <div class="card" style="height: 300px;">
                                <div class="card-body card-padding">
                                    <div class="widget" >
                                        <header class="widget-header">
                                            <h4 class="widget-title">Cập nhật Booking</h4>
                                        </header>
                                        <hr class="widget-separator">
                                        <div class="widget-body">
                                            <div class="streamline" id="Activities2">

                                                
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                   <div class="clearfix"></div>
	@endsection
      @section('js')
      <script type="text/javascript">
          function off(id)
                    {
                        $.ajax({

                                        type:'get',
                                        url:'admin/Room/bohot/'+id,
                                        data:{duyet:id},
                                        success:function(reponse){
                                            alert("đã tắt hot cho bài viết có id :"+id);
                                            $('#idhotroom'+id).hide();
                                        }

                                        });
                    }
      </script>
      <script>
        var myVar = setInterval(ajax, 1000);
function ajax()
{
    $(document).ready(function(){
          $.get("admin/capnhatbaidang",function(data){
         
            $("#Activities").html(data);//đổ dũ liệu về ID huyện
            });
          $.get("admin/capnhatRP",function(data){
         
            $("#Activities1").html(data);//đổ dũ liệu về ID huyện
            });
          $.get("admin/capnhatbooking",function(data){
         
            $("#Activities2").html(data);//đổ dũ liệu về ID huyện
            });
          $.get("admin/getHot",function(data){
         
            $("#capnhathot").html(data);//đổ dũ liệu về ID huyện
            });


    });
}
    
      </script>
      @endsection