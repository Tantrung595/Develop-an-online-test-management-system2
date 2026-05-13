<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\tinhthanhpho;
use App\Room;
use App\User;
use App\oder;
use App\Report;
use App\tien_nghi;
use App\loai_hinh;
use App\decentralizationModel;
use File;
use Session;
use Illuminate\Support\Facades\DB;
class PageController extends Controller
{
	public function Check($id , $truong)
    {
    	$user = User::find($id);
    	foreach($user->setdecentralization1 as $get)
    	{
    		$value = $get->$truong;
    		
    	}
    	return $value;
    }
    public function GetByType($value)
    {
    	if($value == 0)//all room
    	{
    		$room = $this->GetAllRoomByType0($value,0);
    		return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room));
    	}else
    	{//lấy theo loại hình
    		$room = $this->GetAllRoomByType1($value,0);
    		return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room));
    	}

    }
    public function GetRoomByHN($value)
    {

		   	if($value == "Hot")
		   	{
		   		$room = $this->GetImgRoom1(0,'asc');

		   	}
		   	if("News")
		   	{
		   		$room = $this->GetImgRoom2(0,'asc');

		   	}
		   	return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room,'value'=>$value));
    }//desc asc
    public function GetRoomByHNskip($oderBy,$skip)
    {
    	$room = $this->GetImgRoom2($skip,$oderBy);
    	return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room,'skip'=>$skip));
    }
    public function GetImgRoom1($skip)
    {
    	$room =Room::where('hot',2)->where(function($query){
    		$query->where('status',2);
    	})->orderBy('id', 'desc')->skip($skip)->take(12)->get();
    	return $room;     	
    }
    public function GetImgRoom2($skip)
    {
    	$room =Room::where('hot',2)->where(function($query){
    		$query->where('status',2);
    	})->orderBy('id', 'desc')->skip($skip)->take(12)->get();
    	return $room;     	
    }
    public function GetAllRoomByType0 ($value ,$skip)
    {
    	$room =Room::where('status',2)->orderBy('id', 'desc')->skip($skip)->take(12)->get();
    	return $room;
    }
    public function GetAllRoomByType1 ($value ,$skip)
    {
    	$room =Room::where('loai_hinh',$value)->where(function($query){
    		$query->where('status',2);
    	})->orderBy('id', 'desc')->skip($skip)->take(12)->get();
    	return $room;
    }
    public function ShowAll($loaihinh)
    {	
    	$value = 0;
    	$lh = loai_hinh::where('name1',$loaihinh)->get();
    	foreach ($lh as $key) 
    	{
    		$value = $key->id;
    	}
    	return view('User/Layout/ProductHome',['lh1'=>$value]);
    	
    }
    public function LoadMore($loaihinh,$skip)
    {
    	$lh = loai_hinh::where('name1',$loaihinh)->get();
    	$value =0;
    	foreach ($lh as $key ) 
    	{
    		# code...
    		$value= $key->id;
    	}
    	if($value == 0)//all room
    	{
    		$room = $this->GetAllRoomByType0($value,$skip);
    		return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room));
    	}else
    	{//lấy theo loại hình
    		$room = $this->GetAllRoomByType1($value,$skip);
    		return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room));
    	}    	
    }
    public function ShowRoomWithAction($selectchang)
    {
		$room = room::where('status',2)->orderBy("price",$selectchang)->paginate(9);
    	 // return view('User/Layout/product',['room2'=>$room]);
    	 return view('User/Layout/product',['room2'=>$room]);
    }
    public function search1($lh ,$tp ,$qh)
    {

    	$lh=Null;
    	$lh = $lh;
    	$idCity = $tp;
    	$Quan = $qh;
    	
    	$sub = "Thành phố";
    	$checkTinh= "Tỉnh ";
    	$checkQuan ="Quận ";
    	$checkTX = "Thị xã ";
    	$checkHuyen= "Huyện ";
    	$tatcaquan = "Tất cả";
    	//
    	$str = $tp;
    	/*echo $a;
    	//
    	$a = (int)$idCity;
    	$city = tinhthanhpho::find($a);
    	$str = $city->name;*/
    	//echo $NameCity;
    	//secho $NameCity;
    	if($lh ==0)
    	{
    		
			if (strlen(strstr($str, $sub)) > 0) 
			{
			    
			    $str =str_replace("Thành phố","", $str);
			}
			if(strlen(strstr($str, $checkTinh)) > 0)
			{
				$str =str_replace($checkTinh,"", $str);

			}
			//
			
			if(strlen(strstr($Quan, $checkQuan))>0)
			{
				$Quan =str_replace($checkQuan,"", $Quan);

			}
			if(strlen(strstr($Quan, $checkTX))>0)
			{
				$Quan =str_replace($checkTX,"", $Quan);
			    
			}
			if(strlen(strstr($Quan, $checkHuyen))>0)
			{
				$Quan =str_replace($checkHuyen,"", $Quan);
			}
			if(strlen(strstr($Quan, $tatcaquan))>0)
			{
				$Quan =str_replace($tatcaquan,"", $Quan);
			}
			$address = $Quan.",".$str;
			//
//
    			$room = Room::Where('address','LIKE','%'.$address.'%')->where(function($query)
    				{

    					$query->where('status','=',2);
    				})->get();
    			return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room, 'giatri'=>$address));
    	}else
    	{
    		
			if (strlen(strstr($str, $sub)) > 0) 
			{
			    
			    $str =str_replace("Thành phố","", $str);
			}
			if(strlen(strstr($str, $checkTinh)) > 0)
			{
				$str =str_replace($checkTinh,"", $str);

			}
			//
			
			if(strlen(strstr($Quan, $checkQuan))>0)
			{
				$Quan =str_replace($checkQuan,"", $Quan);

			}
			if(strlen(strstr($Quan, $checkTX))>0)
			{
				$Quan =str_replace($checkTX,"", $Quan);
			    
			}
			if(strlen(strstr($Quan, $checkHuyen))>0)
			{
				$Quan =str_replace($checkHuyen,"", $Quan);
			}
			if(strlen(strstr($Quan, $tatcaquan))>0)
			{
				$Quan =str_replace($tatcaquan,"", $Quan);
			}
			$address = $Quan.",".$str;

			// if($lh == Null)
			// {
			// 	$room = Room::where('status','=',2)->orWhere('address','like',"%address%")->paginate(5);
   //  		return view('User/Layout/product',['room'=>$room]);
			// }else
			// {
			// $room = Room::where([['status','=',2],['loai_hinh','=',$lh]])->orWhere('address','LIKE','%'.$address.'%')->paginate(5);

   //  		return view('User/Layout/timkiem',['room'=>$room]);
			// }
    			$room = Room::Where('address','LIKE','%'.$address.'%')->where(function($query)
    				{

    					
    					$query->where('status','=',2);
    				})->where('loai_hinh','=',$lh)->get();
    			return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room,'giatri'=>$address));
    				}

    	//
    	
    }
    public function search(Request $request)
    {
    	$lh=Null;
    	$lh = $request->loai_hinh;
    	$idCity = $request->city;
    	$Quan = $request->quanhuyen;
    	
    	$sub = "Thành phố";
    	$checkTinh= "Tỉnh ";
    	$checkQuan ="Quận ";
    	$checkTX = "Thị xã ";
    	$checkHuyen= "Huyện ";
    	//
    	$str = $request->tp;
    	/*echo $a;
    	//
    	$a = (int)$idCity;
    	$city = tinhthanhpho::find($a);
    	$str = $city->name;*/
    	//echo $NameCity;
    	//secho $NameCity;
    	if($lh ==Null)
    	{
    		
			if (strlen(strstr($str, $sub)) > 0) 
			{
			    
			    $str =str_replace("Thành phố","", $str);
			}
			if(strlen(strstr($str, $checkTinh)) > 0)
			{
				$str =str_replace($checkTinh,"", $str);

			}
			//
			
			if(strlen(strstr($Quan, $checkQuan))>0)
			{
				$Quan =str_replace($checkQuan,"", $Quan);

			}
			if(strlen(strstr($Quan, $checkTX))>0)
			{
				$Quan =str_replace($checkTX,"", $Quan);
			    
			}
			if(strlen(strstr($Quan, $checkHuyen))>0)
			{
				$Quan =str_replace($checkHuyen,"", $Quan);
			}
			$address = $Quan.",".$str;
			//
//
    			$room = Room::Where('address','LIKE','%'.$address.'%')->where(function($query)
    				{

    					$query->where('status','=',2);
    				})->get();
    			// return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room));
    	}else
    	{
    		
			if (strlen(strstr($str, $sub)) > 0) 
			{
			    
			    $str =str_replace("Thành phố","", $str);
			}
			if(strlen(strstr($str, $checkTinh)) > 0)
			{
				$str =str_replace($checkTinh,"", $str);

			}
			//
			
			if(strlen(strstr($Quan, $checkQuan))>0)
			{
				$Quan =str_replace($checkQuan,"", $Quan);

			}
			if(strlen(strstr($Quan, $checkTX))>0)
			{
				$Quan =str_replace($checkTX,"", $Quan);
			    
			}
			if(strlen(strstr($Quan, $checkHuyen))>0)
			{
				$Quan =str_replace($checkHuyen,"", $Quan);
			}
			$address = $Quan.",".$str;

			// if($lh == Null)
			// {
			// 	$room = Room::where('status','=',2)->orWhere('address','like',"%address%")->paginate(5);
   //  		return view('User/Layout/product',['room'=>$room]);
			// }else
			// {
			// $room = Room::where([['status','=',2],['loai_hinh','=',$lh]])->orWhere('address','LIKE','%'.$address.'%')->paginate(5);

   //  		return view('User/Layout/timkiem',['room'=>$room]);
			// }
    			$room = Room::Where('address','LIKE','%'.$address.'%')->where(function($query)
    				{

    					
    					$query->where('status','=',2);
    				})->where('loai_hinh','=',$lh)->get();
    			// return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$room));
    				}

    	//
    	echo $request->tp;
    	echo $request->qh;
		echo "string";
		if($request->ajax())
		{
    	echo $request->tp;
    	echo $request->qh;
    	echo "string1";
		}
		}
		public function SearchLocation()
		{
			
			return view('User/geolocation/geolocation');
		}
		public function SearchLocation1()
		{
			
			return view('User/Layout/slide');
		}
		public function Admin()
		{

		$this->CheckOder();	
	    $this->countUser();
	    $this->Countbaidang();
	    $this->CountBaoCao();
	    $this->CountBooking();
	    $this->Countlh1();
	    $this->Countlh2();
	    $this->Countlh5();
	    $this->Countlh6();
	    $this->thang12();
	    $this->thang11();
	    $this->thang10();
	    $this->thang9();
	    $this->thang8();
	    $this->thang7();
	    $this->thang6();
	    $this->thang5();
	    $this->thang4();
	    $this->thang3();
	    $this->thang2();
	    $this->thang1();
	    $this->booking1();
	    $this->booking2();
	    $this->booking3();
	    $this->booking4();
	    $this->booking5();
	    $this->booking6();
	    $this->booking7();
	    $this->booking8();
	    $this->booking9();
	    $this->booking10();
	    $this->booking11();
	    $this->booking12();
	    $this->huybooking1();
	    $this->huybooking2();
	    $this->huybooking3();
	    $this->huybooking4();
	    $this->huybooking5();
	    $this->huybooking6();
	    $this->huybooking7();
	    $this->huybooking8();
	    $this->huybooking9();
	    $this->huybooking10();
	    $this->huybooking11();
	    $this->huybooking12();
	    $this->thbooking1();
	    $this->thbooking2();
	    $this->thbooking3();
	    $this->thbooking4();
	    $this->thbooking5();
	    $this->thbooking6();
	    $this->thbooking7();
	    $this->thbooking8();
	    $this->thbooking9();
	    $this->thbooking10();
	    $this->thbooking11();
	    $this->thbooking12();
		$this->tcbooking1();
	    $this->tcbooking2();
	    $this->tcbooking3();
	    $this->tcbooking4();
	    $this->tcbooking5();
	    $this->tcbooking6();
	    $this->tcbooking7();
	    $this->tcbooking8();
	    $this->tcbooking9();
	    $this->tcbooking10();
	    $this->tcbooking11();
	    $this->tcbooking12();
	    $this->countviewroom();
	    
	    $booking = oder::all();
	    $GetUserPost = $this->GetUserRank('Room');
	    $GetUserbooking = $this->GetUserRank('oder');
	    $GetUserReport = $this->GetUserRank('reports');
			return view('Admin/layout/body',['GetUserPost'=>$GetUserPost,'GetUserbooking'=>$GetUserbooking,'GetUserReport'=>$GetUserReport]);
		}
		private function GetUserRank($model)
		{
			$user =User::where('lv','<>',2)->get();
			$a = $model;
			foreach ($user as $key) 
			{
				# code...
				$model  = DB::table($a)->where('id_user',$key->id)->count();
				$data[]=[$key->FullName,$model];

			}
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
			$data1=[$tam,$name];
			return $data1;
		}
		public function maps()
		{
			$room = Room::all();
			return view('admin/maps/maps',['roooooom'=>$room]);
		}
		public function banner()
		{
			return view('admin/Banner/banner');
		}
		// public function searchadmin(Request $request)
		// {
			
		// 	$value = $request->txtsearch;
		// 	$room = Room::Where('title','LIKE','%'.$value.'%')->orWhere('tien_nghi','LIKE','%'.$value.'%')->orWhere('address','LIKE','%'.$value.'%')->orWhere('loai_hinh','LIKE','%'.$value.'%')->orWhere('info','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->limit(100)->get();

		// 	$User = User::Where('name','LIKE','%'.$value.'%')->orWhere('FullName','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->orWhere('phone','LIKE','%'.$value.'%')->orWhere('email','LIKE','%'.$value.'%')->limit(100)->get();

		// 	$RP = Report::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_user','LIKE','%'.$value.'%')->limit(100)->get();

		// 	$booking = oder::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_nguoidang','LIKE','%'.$value.'%')->limit(100)->get();
		// 	return view('admin/SearchAdmin/Index',['room3'=>$room , 'User'=>$User , 'RP'=>$RP,'booking'=>$booking, 'tukhoa'=>$value] );
		// }
		public function searchadmin(Request $request)
		 {
		 	$value = $request->txtsearch;
		 	$room = Room::Where('title','LIKE','%'.$value.'%')->orWhere('tien_nghi','LIKE','%'.$value.'%')->orWhere('address','LIKE','%'.$value.'%')->orWhere('loai_hinh','LIKE','%'.$value.'%')->orWhere('info','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->count();
		 	$User = User::Where('name','LIKE','%'.$value.'%')->orWhere('FullName','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->orWhere('phone','LIKE','%'.$value.'%')->orWhere('email','LIKE','%'.$value.'%')->count();
		 	$RP = Report::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_user','LIKE','%'.$value.'%')->count();

			$booking = oder::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_nguoidang','LIKE','%'.$value.'%')->count();
		 	return view('admin/SearchAdmin/Index',['tukhoa'=>$request->txtsearch , 'CountRoom'=>$room,'CountUser'=>$User,'CountRP'=>$RP,'Countbooking'=>$booking] );
		 }
		public function SearchAjaxe($tukhoa , $sl , $value)
		 {
		 	$value = $tukhoa;

		 				
			$room = Room::Where('title','LIKE','%'.$value.'%')->orWhere('tien_nghi','LIKE','%'.$value.'%')->orWhere('address','LIKE','%'.$value.'%')->orWhere('loai_hinh','LIKE','%'.$value.'%')->orWhere('info','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->limit(5)->get();

			$User = User::Where('name','LIKE','%'.$value.'%')->orWhere('FullName','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->orWhere('phone','LIKE','%'.$value.'%')->orWhere('email','LIKE','%'.$value.'%')->limit(5)->get();

			$RP = Report::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_user','LIKE','%'.$value.'%')->limit(5)->get();

			$booking = oder::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_nguoidang','LIKE','%'.$value.'%')->limit(5)->get();

			return response()->json(array('code'=>'1','mess'=>'Thành công','Room'=>$room,'User'=>$User,'RP'=>$RP,'booking'=>$booking));
		 }
		 public function SearchAjaxe1($tukhoa , $sl , $value)
		 {
					switch ($value) {
				    case "Room":
				        $ketqua = $this->Room($tukhoa,$sl);
				        break;
				    case "User":
				        $ketqua = $this->User($tukhoa,$sl);
				        break;
				    case "RP":
				        $ketqua = $this->RP($tukhoa,$sl);
				        break;
				    case "booking":
				        $ketqua = $this->booking($tukhoa,$sl);
				        break;
				}
			return response()->json(array('code'=>'1','mess'=>'Thành công',$value=>$ketqua));

		 }

		 public function Room($tukhoa , $sl)
		 {
		 	$value = $tukhoa;
		 	$room = Room::Where('title','LIKE','%'.$value.'%')->orWhere('tien_nghi','LIKE','%'.$value.'%')->orWhere('address','LIKE','%'.$value.'%')->orWhere('loai_hinh','LIKE','%'.$value.'%')->orWhere('info','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->limit($sl)->get();
		 				return $room;
		 }
		 public function User($tukhoa , $sl)
		 {
		 	$value = $tukhoa;
		 	$User = User::Where('name','LIKE','%'.$value.'%')->orWhere('FullName','LIKE','%'.$value.'%')->orWhere('id','LIKE','%'.$value.'%')->orWhere('phone','LIKE','%'.$value.'%')->orWhere('email','LIKE','%'.$value.'%')->limit($sl)->get();
		 				return $User;
		 }
		public function RP($tukhoa , $sl)
		{
		 	$value = $tukhoa;
		 	$RP = Report::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_user','LIKE','%'.$value.'%')->limit($sl)->get();
		 				return $RP;
		}
		public function booking($tukhoa , $sl)
		{
		 	$value = $tukhoa;
		 	$booking = oder::Where('id','LIKE','%'.$value.'%')->orWhere('id_room','LIKE','%'.$value.'%')->orWhere('id_nguoidang','LIKE','%'.$value.'%')->limit($sl)->get();
		 				return $booking;
		}



//quản lý ảnh
		public function Imagesss()
		{
			return view('admin/Img/Index');
		}
public function Imagesss1()
{

	//
	$itemsUser = $this->GetImgUser();

	//User1
	$itemsUser1 = $this->GetImgUser1();
	//end
	//roôm
	$directory = "../public/room";
	$images = glob("$directory/*.{jpg,png,bmp,JPG,PNG,BMP}", GLOB_BRACE);

	$items1 = $this->GetImgRoom($images);

	return response()->json(array('code'=>'1','mess'=>'Thành công','img'=>$images,'img1'=>$items1,'itemsUser1'=>$itemsUser1,'itemsUser'=>$itemsUser));
	//return view('admin/Img/Index',['img'=>$images,'img1'=>$items1,'itemsUser1'=>$itemsUser1,'itemsUser'=>$itemsUser]);
}
public function GetImgUser()
{


	$directoryUser = "../public/User";//lay tất cả các ảnh user
	$imagesUser = glob("$directoryUser/*.{jpg,png,bmp,JPG,PNG,BMP}", GLOB_BRACE);
	$User = User::all();
	foreach ($User as $imgUser) {
		$itemUser[]="../public/User/$imgUser->img";
	}
	foreach ($imagesUser as $keyUser) {
				if (in_array($keyUser, $itemUser)) 
				{
					//trung nhau
				}else
				{
					$itemsUser[]="$keyUser";
				}
	}
	if(empty($itemsUser) )
	{
		return false;
	}else
	{
		return $itemsUser;
	}
	


}
public function GetImgRoom($images)// truyền aray gồm tất cả các file ảnh
{
	$room = Room::all();
	foreach ($room as $key) {
		$items[] ="../public/room/$key->img" ;	
	}
	foreach ($images as $key) {
			if (in_array($key, $items)) 
			{
					//trung nhau
			}else
			{
					$items1[]="$key";
			}
		
	}
	if(empty($items1))
	{
		return false;
	}else
	{
		return $items1;
	}
	
}
public function GetImgUser1()
{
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
}
public function DelImg()
{
	$Idadmin = Auth::user()->id;
	$truong = 'del_img';
	$ketquaCheck = $this->Check($Idadmin,$truong);
	if($ketquaCheck == 1)
	{
		return response()->json(array('code'=>'-2','mess'=>'Không có quyền xóa'));
	}else
	{
	try {
			$User = $this->GetImgUser();
			$User1 = $this->GetImgUser1();
			
			$directory = "../public/room";
			$images = glob("$directory/*.{jpg,png,bmp,JPG,PNG,BMP}", GLOB_BRACE);
			$Room = $this->GetImgRoom($images);
			//xoá User
			if(is_array($User) )
			{
				foreach ($User as $key) {
				if(File::exists($key)) {
					File::delete($key);
				}
			}

			}
			//Xoá user1
			if(is_array($User1))
			{
			foreach ($User1 as $key1) {
				if(File::exists($key1)) {
					File::delete($key1);
				}
			}
			}

			//xoá room
			if(is_array($Room))
			{
			foreach ($Room as $key2) 
				{
					if(File::exists($key2)) 
					{
						File::delete($key2);
					}
				}
			}

			return response()->json(array('code'=>'1','mess'=>'Thành công'));
		}

		
		catch(Exception $e) {
			  return response()->json(array('code'=>'-1','mess'=>'Lỗi'));
		}

	}

}//end
		public function addTT(Request $request)
		{

			if($request->table == 1)
            {
            $Idadmin = Auth::user()->id;
			$truong = 'add_tien_nghi';
			$ketquaCheck = $this->Check($Idadmin,$truong);
				if($ketquaCheck ==1)
				{
					return response()->json(array('code'=>'-2','mess'=>'Chưa cấp quyền'));
				}else
				{
						try 
		            	{
		            		$giatri = tien_nghi::where('name',$request->name)->count();
		            		if($giatri >=1)
		            		{
		            			return response()->json(array('code'=>'-2','mess'=>'đã tồn tại','data'=>$request->name,'data1'=>$request->table));
		            		}else
		            		{
		            			$table = new tien_nghi;
				            	$table->name = $request->name;
				            	$table->save();
				            	$code =1;
				            	return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$request->name,'data1'=>$request->table));
		            		}

		            	}
		            	catch (Exception $e) 
		            	{
		            		return response()->json(array('code'=>'-1','mess'=>'Lỗi','data'=>$e));
		            	}
				}



            }
            //end tiện nghi
            //star chức vụ
            if($request->table == 2)
            {
            	$Idadmin = Auth::user()->id;
				$truong = 'add_cv';
				$ketquaCheck = $this->Check($Idadmin,$truong);
				if($ketquaCheck == 1)
				{
					return response()->json(array('code'=>'-2','mess'=>'Chưa cấp quyền'));
				}else
				{


	            	try 
	            	{
	            			$table = new decentralizationModel;
			            	$table->name = $request->name;
			            	$table->save();

			            	$code =1;
			            	return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$request->name,'data1'=>$request->table));
	            		

	            	} catch (Exception $e) 
	            	{
	            		return response()->json(array('code'=>'-1','mess'=>'Lỗi','data'=>$e));
	            	}
            	}
            	//end

            }
			
	        

		}
		public function getTT($giatri)
		{
			if($giatri == 1)
			{
				$tien_nghi = tien_nghi::all();
				return response()->json(array('code'=>'1','mess'=>'Thành công','data1'=>$tien_nghi ,'giatri'=>$giatri));
			}
			if($giatri == 2)
			{
				$cv = decentralizationModel::where('status',0)->get();
				return response()->json(array('code'=>'1','mess'=>'Thành công','data1'=>$cv,'giatri'=>$giatri));
			}
			if($giatri != 1 && $giatri == 2)
			{
				return response()->json(array('code'=>'-1','mess'=>'Lỗi không xác định'));
			}
		}

		public function ChangeTT($id,$giatri,$bang)//if bảng == 1 thì là bảng tiện nghi , ==2 là bảng chức vụ
		{
			switch ($bang) {
			    case 1:
			    $Idadmin = Auth::user()->id;
				$truong = 'change_tien_nghi';
				$ketquaCheck = $this->Check($Idadmin,$truong);
				if($ketquaCheck ==1)
				{
					return response()->json(array('code'=>'-2','mess'=>'Không có quyền'));
				}else
				{
				
			        $ketqua = $this->Addddddddd($id,$bang,$giatri);
			        if($ketqua ==1)
			        {
			        	return response()->json(array('code'=>'1','mess'=>'Thành công'));
			        }else
			        {
			        	return response()->json(array('code'=>'-1','mess'=>'Lỗi không xác định','e'=>$ketqua->e));
			        }
			        break;
			    }
			    case 2:
			    $Idadmin = Auth::user()->id;
				$truong = 'change_cv';
				$ketquaCheck = $this->Check($Idadmin,$truong);
				if($ketquaCheck == 1)
				{
					return response()->json(array('code'=>'-2','mess'=>'Không có quyền'));
				}else{
			        $ketqua = $this->Addddddddd($id,$bang,$giatri);
			        if($ketqua ==1)
			        {
			        	return response()->json(array('code'=>'1','mess'=>'Thành công'));
			        }else
			        {
			        	return response()->json(array('code'=>'-1','mess'=>'Lỗi không xác định','e'=>$ketqua->e));
			        }
			        break;
			    }
			    
			}
		}
		public function Addddddddd($id,$bang,$giatri)
		{
			if($bang ==1)
			{
				try {
					$tien_nghi =tien_nghi::find($id);
					$tien_nghi->name = $giatri;
					$tien_nghi->save();
					$code =1;
					return $code;
				} catch (Exception $e) {
					$code =0;
					return $code;
				}

			}
			if($bang ==2)
			{
				try {
					$cv =decentralizationModel::find($id);
					$cv->name = $giatri;
					$cv->save();
					$code =1;
					return $code;
				} catch (Exception $e) {
					$code =0;
					return ['code'=>$code ,'e'=>$e];
				}

			}

		}
		public function delTT($id,$bang)
		{
			switch ($bang) {
				case 1:
				$Idadmin = Auth::user()->id;
				$truong = 'del_tien_nghi';
				$ketquaCheck = $this->Check($Idadmin,$truong);
				if($ketquaCheck == 1)
				{
					return response()->json(array('code'=>'-2','mess'=>'Không có quyền'));
				}else
				{
				try {
					$tien_nghi = tien_nghi::where('id',$id)->delete();
					return response()->json(array('code'=>'1','mess'=>'Thành công'));
					} catch (Exception $e) {
						
					}

				break;
				}

				case 2:
				$Idadmin = Auth::user()->id;
				$truong = 'del_cv';
				$ketquaCheck = $this->Check($Idadmin,$truong);
				if($ketquaCheck == 1)
				{
					return response()->json(array('code'=>'-2','mess'=>'Không có quyền'));
				}else
				{
					try 
					{
						$cv = decentralizationModel::find($id);
						$cv->status = 1;
						$cv->save();
						return response()->json(array('code'=>'1','mess'=>'Thành công'));
					} catch (Exception $e) {
						return response()->json(array('code'=>'-1','mess'=>'Lỗi không xác định','e'=>$e));
					}

						break;
				}
			}
		}
		//phần thống kê . xuất ra file excel

			

}

