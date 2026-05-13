<?php
use App\Message;
use App\decentralizationModel;
use App\decentralization_user;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
Route::group(['prefix'=>'House'/*,'middleware'=>'UserLogin'*/],function(){
	Route::get('Home','houseOwnerController@Index');
	//Route::post('AddPost','RoomController@PostAdd');
	Route::get('post','houseOwnerController@GetPost');
	Route::post('post1','RoomController@PostAdd');
	Route::get('mess','houseOwnerController@GetMessage');
});
//lấy phòng theo hot va newss
Route::get('Home/GetRoomByHN/{value}','PageController@GetRoomByHN');
Route::get('Home/GetRoomByHN/{value}/{skip}','PageController@GetRoomByHNskip');
//search Ajaxx
Route::get('AutoSearch/{value}','RoomAdminController@SeachAjaxx')->name('searchAjaxx');
//phan cho user
Route::get('Home/{value}','PageController@showAll');
//get like detail
Route::get('GetLikeDetail/{id_room}','like@GetLikeDetail');
//countlịke countlike/{{$room1->id}}
Route::get('countlike/{id_room}','like@countlike');
//loadmore
Route::get('/Home/{value}/{skip}','PageController@LoadMore');
Route::get('/loaihinh/{value}','PageController@GetByType');//
Route::get('Select/{selectchang}','PageController@ShowRoomWithAction');
Route::get('RoomTP/{value}','RoomController@getRoombyTP');
Route::post('rate/{id}','RateController@rate'); 
Route::group(['prefix'=>'User'],function(){
	Route::get('sign_up','UserController@sign_up');// dang ki
	Route::post('sign_up','UserController@Postsign_up');
	Route::get('sign_in','UserController@sign_in');//dang nhap
	Route::post('sign_in','UserController@Postsign_in');
	Route::get('log_out','UserController@Logout');

});
Route::group(['prefix'=>'Post','middleware'=>'UserLogin'],function(){
	Route::get('AddPost','RoomController@getAdd');
	Route::post('AddPost','RoomController@PostAdd');
});
//detail
Route::get('detail/{id}','RoomController@detail');
//report
Route::post('report/{id}','ReportController@report');
//oder
Route::post('Oder/{id}','OderController@Oder');
//huy oder

//loại hình
Route::get('loai_hinh/{id}','Loai_hinhController@GetAll');
//timf kieem
Route::any('search','PageController@search');//tìm kiếm
Route::get('search1/{lh}/{tp}/{qh}','PageController@search1');
// like baidislike1
Route::get('like/{id}','like@like');
Route::get('dislike/{id}','like@dislike');

//so sánh phòng
Route::get('compress/{id}','compressController@compress');//add so sánh
Route::get('GetCompress','compressController@GetCompress');//lấy so sánh
Route::get('UnCompress/{id}','compressController@UnCompress');//bỏ so sánh
//hot
Route::get('hot','RoomController@hot');
//new
Route::get('new','RoomController@new');
//comment
Route::post('comment/{id}','CommentController@comment');
//tl cmt
Route::post('tlcomment/{id}','CommentController@tlcomment');
//tim kiem theo loaction
Route::get('SearchLocation','PageController@SearchLocation');//tìm kiếm các phòng gần nhất
Route::get('SearchLocation1','PageController@SearchLocation1');
//Phần xem thông tin người dùng

Route::group(['prefix'=>'info','middleware'=>'UserLogin'],function(){

	Route::group(['prefix'=>'User'],function(){
			Route::get('thongke','UserController@thongke');
			Route::get('Get','UserController@getID');
			Route::get('ShowPost','UserController@baidang');
			Route::get('ShowPost1','UserController@baidang1');
			Route::get('ShowPost2','UserController@baidang2');
			Route::get('ShowPost3','UserController@baidang3');
			Route::post('update/{id}','UserController@updateUser');
			Route::post('pass/{id}','UserController@pass');
			Route::get('Edit/{id}','UserController@EditPost');
			Route::post('Edit/{id}','UserController@EditPostPost');
			Route::get('like','UserController@Likepost');
			Route::get('datphong','UserController@datphong');
			Route::get('chitietdatphong/{id}','UserController@chitietdatphong');
			Route::get('Oder','UserController@quanlioder');
			Route::post('huydon/{id}','OderController@huyOder');
			Route::get('done/{id}','UserController@done');//oder thành công
			Route::get('GetMessage',function(){
				return view('User/info/layout/Message');
			});
			Route::get('ViewMess/{id}/{view}','MessageController@viewwwMess');
			Route::get('DelMess/{id}/{view}','MessageController@DelMess');
			Route::get('Message','MessageController@GetMessage');
			Route::get('xoa/{id}','RoomAdminController@xoa');
			Route::get('viewMessage/{id}',function($id){//khong dùng nữa
			    $view = Message::find($id);
			    if ($view->id_user == Auth::user()->id) 
			    {
					$view->is_view = 1;
			    }else
			    {
			    	$view->is_view1 = 1;
			    }
			    
			    $view->save();
			    return redirect()->back();
			});
			Route::get('delMessage/{id}',function($id){
			    $view = Message::find($id);
			    if ($view->id_user == Auth::user()->id) 
			    {
					$view->is_del = 1;
					$view->is_view =1;
			    }else
			    {
			    	$view->is_del1 = 1;
			    	$view->is_view1 = 1;
			    }
			    
			    $view->save();
			    return redirect()->back();
			});
		

	});
});
//phan admin
Route::get('admin/login','UserController@Adminlogin');
Route::post('admin/login','UserController@PostAdminlogin');
Route::group(['prefix'=>'admin','middleware'=>'AdminLogin'],function(){
	//xóa coment
	Route::get('Offcmt/{id}/{table}','CommentController@DelCmt');
	Route::post('searchadmin','PageController@searchadmin');
	Route::get('SearchAjaxe/{tukhoa}/{sl}/{value}','PageController@SearchAjaxe');
	Route::get('SearchAjaxe1/{tukhoa}/{sl}/{value}','PageController@SearchAjaxe1');
	Route::get('profile','QuanliUserController@profile');
	Route::post('profile/{id}','QuanliUserController@Updateprofile');
	Route::get('ViewQuyen','UserController@ViewQuyen');
	Route::post('timkiemphong','RoomAdminController@searchRoomAdmin');
	Route::get('changepass','QuanliUserController@changepass');
	Route::post('doimk/{id}','QuanliUserController@doimk');
	//Route::get('quan-ly-anh','PageController@Imagesss');
	Route::get('quan-ly-anh1','PageController@Imagesss1');
	//Route::get('DelImg','PageController@DelImg');
	Route::post('addTT','PageController@addTT');
	Route::get('thaydoiTT/{id}/{giatri}/{bang}','PageController@ChangeTT');
	Route::get('delTT/{id}/{bang}','PageController@delTT');
	Route::get('getTT/{giatri}','PageController@getTT');
	
	// phaanf thong ke
	// Route::group(['prefix='=>'statistical'],function(){
	// 	Route::get('Home','ThongKeController@statistical');
	// 	Route::post('GetDataType','ThongKeController@GetDataType');

	// });
	Route::group(['prefix'=>'quan-ly-anh','middleware'=>'CheckPQ:quanlyanh'],function(){
		Route::get('','PageController@Imagesss');
		Route::get('DelImg','PageController@DelImg');
	});
	Route::group(['prefix'=>'statistical','middleware'=>'CheckPQ:thongke'],function(){
		Route::get('Home','ThongKeController@Index');
		Route::get('Showdata/{bang}/{loai}/{ngay}','ThongKeController@Showdata');
		Route::get('excel/{bang}/{loai}/{ngay}','ThongKeController@excel');

	});
/*	Route::get('banner',function(){
		return view('admin/Banner/banner');
	});*/
	//phaan quyeen
	Route::group(['prefix'=>'phan-quyen','middleware'=>'CheckPQ:phanquyen'],function(){
		Route::get('Index','decentralizationController@Index');
		Route::get('block/{id}','decentralizationController@del');
		Route::get('GetIdPQ/{id}','decentralizationController@getID');
		Route::get('unblock/{chucnang}/{id}','decentralizationController@UnlockCN');
		Route::get('block/{chucnang}/{id}','decentralizationController@BlockCN');
		Route::post('created_account','decentralizationController@created_account');

	});
	//
	Route::group(['prefix'=>'Room','middleware'=>'CheckPQ:post'],function(){
		Route::get('hot','RoomAdminController@hot');
		Route::get('addhot/{id}','RoomAdminController@addhot');
		Route::get('bohot/{id}','RoomAdminController@bohot');
		Route::get('SearchRoom1/{value}','RoomAdminController@SearchRoom');
		Route::get('SearchRoom2/{value}','RoomAdminController@SearchRoom2');
		Route::get('edit/{id}','RoomAdminController@edit');
		Route::get('SearchRoom/{value}','RoomAdminController@SearchRoom');
		Route::get('GetAllRoom/{id}','RoomAdminController@GetAllRoom');
		Route::get('get/{id}/{skip}','RoomAdminController@get');//phan trang SearchRoom
		Route::get('chuaduyet','RoomAdminController@chuaduyet');
		Route::get('huy','RoomAdminController@huy');
		Route::get('unlock/{id}','RoomAdminController@unlock');
		Route::get('lock/{id}','RoomAdminController@lock');
		Route::get('duyet/{id}','RoomAdminController@duyet');
	});
	Route::group(['prefix'=>'booking','middleware'=>'CheckPQ:booking'],function(){
		Route::get('get','BookingAdminController@get');
		Route::get('view/{id}','BookingAdminController@view');
		Route::get('dangcho','BookingAdminController@dangcho');
		Route::get('thanhcong','BookingAdminController@thanhcong');
		Route::get('huy','BookingAdminController@huy');
		
	});
	Route::group(['prefix'=>'User','middleware'=>'CheckPQ:account'],function(){
		Route::get('get','QuanliUserController@get');
		Route::get('viewlock','QuanliUserController@viewlock');	
		Route::get('view/{id}','QuanliUserController@view');
		Route::post('edit/{id}','QuanliUserController@updateuser');	
		Route::get('lock/{id}','QuanliUserController@lock');
		Route::get('unlock/{id}','QuanliUserController@unlock');
	});
	Route::group(['prefix'=>'Report','middleware'=>'CheckPQ:report'],function(){
		Route::get('get','QuanliReportController@get');
		Route::get('viewlock','QuanliReportController@viewlock');
		Route::get('viewRP/{id}','QuanliReportController@viewRP');
		Route::get('xuli/{id}','QuanliReportController@xuli');
	});
		Route::get('','PageController@Admin',['name' => 'adminHome']);
		Route::get('maps','PageController@maps');
		Route::get('capnhatbaidang','AjaxController@capnhatbaidang');
		Route::get('capnhatRP','AjaxController@capnhatRP');
		Route::get('getHot','AjaxController@getHot');
		Route::get('tcPost/{id}/{noidung}','RoomController@tcPost');
		Route::post('huydon/{id}','OderController@huyOder');
		Route::get('capnhatbooking','AjaxController@capnhatbooking');
		Route::get('updateCV/{id}/{idcv}','UserController@updateCV');
		Route::get('getphanquyen',function(){
			return response()->json(array('code'=>'1','mess'=>'thành công', 'data'=>$data=decentralizationModel::all()));
		});
		Route::get('getphanquyenUser/{id}','decentralizationController@getphanquyenUser');//Unchecked
		Route::get('UpdatePQ-user/{value}/{id}/{truong}','decentralizationController@Checked');
		Route::get('UpdatePQ-user/{value}/{id}/{truong}','decentralizationController@Checked');
});
// phần dành cho người đăng tin 
		
//ajax
Route::group(['prefix'=>'ajax'],function(){
		Route::get('huyen/{IdCity}','AjaxController@getHuyen');
		Route::get('tp/{IdCity}','AjaxController@GetTp');
	});
Route::get('confirm/{date}/{id}','OderController@confirmOder');
// Route::get('Checkhtml',function(){
//                                 $value = array(
//                                     'title'=>'Đặt phòng',
//                                     'code'=>'1',
//                                     'name' => "Bé Lê Văn Đạt" ,
//                                     'address'=>"room->address",
//                                     'sl'=>"request->soluong",
//                                     'thanhtien'=>"thanhtien",
//                                     'oderid'=>"newoder->id",
//                                     'date'=>"request->date"
                                    

//                                 );	
// 	return view('SendMail/SendMail',['value'=>$value]);
// });
//phan danh cho chur nhaf

/*
Route::get('test',function(){
	$str = "Quận Tân Phú";
	$sub = "Quận";
	if (strlen(strstr($str, $sub)) > 0) {
    echo  str_replace("Quận","", $str);
  } else {
    echo 'Khong ton tai';
  }

});*/
/*use App\Report;
Route::get('test1',function(){
	$id =7;
	$rp=Report::find($id);
	
	
	foreach ($rp->User as $user) {
		echo $user->FullName;
	}
	foreach ($rp->Room as $room) {
		echo $room->title;
	}

});
*/
/*use App\User;
Route::get('test2',function(){
	
	$user=User::find(8);
	
	echo $user->name;
	foreach ($user->oderRoom as $room) {
		echo $room->title;
	}

});*/
/*use App\User;
Route::get('test2',function(){
	
	$user=User::find(8);
	
	echo $user->name;

	foreach ($user->like as $room) {
		echo $room->id;
	}

});
*/
/*use App\Room;
Route::get('test2',function(){
	
	$room=Room::find(103);
	
	echo "<br>".$room->id."<br>";

	foreach ($room->like as $lh) {
		echo "<br>".$lh->id_user;
		echo "<br>".$lh->id;

	}



        foreach ($room->User as $value) 
        {
           $a= $value->id;
        }
        echo "<br>".$a;


       
});
*//*use App\User;
Route::get('test2',function(){

	$user= User::find(8);
	$a = $user->created_at;
	$b = date('Y-m-d H:i:s');

	$cenvertedTime = date('Y-m-d H:i:s',strtotime('+11 month',strtotime($a)));
	echo "ngày đặt :". $cenvertedTime."<br>".$a;
	if($cenvertedTime < $a)
	{
		echo "string";
	}else
	{
		echo "áđá";
	}

	});*/
/*use App\Report;
Route::get('test2',function(){
$rp = Report::where('read_report',1)->count();
echo $rp;
MONTH(create_date) = 5
	});*/
/*	use App\Message;
Route::get('test2',function(){
	
	$room=Message::find(1);
	
	echo "<br>".$room->id."<br>";

	foreach ($room->User as $lh) {
		echo "<br>".$lh->FullName;
		echo "<br>".$lh->id;

	}



        foreach ($room->Room as $value) 
        {
           $a= $value->address;
                   echo "<br>".$a;
        }
        foreach ($room->oder as $t) 
        {
        	
           $s= $t->noi_dung;
                   echo "<br>".$s;
        }



       
});*/




       //// 
use App\User;
 use App\Room;
Route::get('test2',function(){
	$user = User::where('lv','<>',2)->get();

	foreach ($user as $key)
	{
		$room =Room::where('id_user',$key->id)->count();
		
		$data[]=[$key->FullName,$room];

	}
	//var_dump($data);
	$tam = 0;
	$name = "";
	foreach ($data as $ke1y) 
	{
		if($ke1y[1] > $tam)
		{
			$tam = $ke1y[1];
			$name =$ke1y[0];
		}else
		{
			$tam = $tam;
			$name= $name;
		}
		
	}
	//$room = Room::groupBy('id_user')->having('id_user', '=',9 )->get();
	//var_dump($room);
	});
// Route::get('test4',function(){
// 	$room1=Room::all();

// 	return view('User/geolocation/index',['room'=>$room1]);
// });
// Route::get('test3',function(){
// echo date('d/m/Y',strtotime('-2 days',strtotime('01/01/2016')));
// });
// Route::get('test3',function(){
// 	$date = date('Y/m/d',strtotime('-2 days',strtotime('2019-04-16')));
// 	$user = Room::whereDate('created_at','<',$date)->get();
// 	echo $user;
// });
Route::get('test3',function(){
echo date('d/m/Y',strtotime('-2 days',strtotime('01/01/2016')));
});
Route::get('test3',function(){
$User1 = User::all();
	foreach ($User1 as $imgUser1) {
		$itemUser1[]="../public/User1/$imgUser1->img1";
	}

	$directoryUser1 = "../public/User1";
	$imagesUser1 = glob("$directoryUser1/*.{jpg,png,bmp,JPG,PNG,BMP}", GLOB_BRACE);

	foreach ($imagesUser1 as $keyUser1) {
				if (in_array($keyUser1, $itemUser1)) 
				{

				}else
				{

					$itemsUser1[]="$keyUser1";
				}
	}

	if(empty($itemsUser1))
	{
		return false;
	}else
	{
		return $itemsUser1;
	}
});
//
Auth::routes(['verify' => true]);

Route::get('/home', 'HomeController@index')->name('home');
