<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendMail;
use App\loai_hinh;
use App\tinhthanhpho;
use App\xaphuong;
use App\quanhuyen;
use App\Room;
use App\likeroom;
use App\Oder;
use App\Report;
use App\User;
use App\Message;
use App\banner;
use App\decentralizationModel;
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
    public function __construct()
	  {
	    $this->Loai_Hinh();
	    $this->loadTP();
	    $this->loadQH();
	    $this->countRoomchuaduyet();
	    $this->countRoomdahuy();
	    $this->countRP();	    
	    $this->loadRoom();
	    $this->hot();
	    $this->loadAllRoom();


	    $this->Getdecentralization();
	    //
	  }

	  public function Loai_Hinh()
	  {
	  	//its just a dummy data object.
	    $loai_hinh = loai_hinh::all();

	    // Sharing is caring
	    View()->share('loai_hinh', $loai_hinh);
	  }
	  public function loadTP()
	  {
	  	
	  	$tp= tinhthanhpho::all();
	  	View()->share('tp', $tp);
	  }
	  public function loadQH()
	  {
	  	$qh = quanhuyen::all();
	  	View()->share('qh', $qh);
	  }
	  public function CheckOder()
	  {
	  	$oder = Oder::where('status',1)->orWhere('status',4)->get();
	  	if($oder->count() != 0)
	  	{
	  	foreach ($oder as $key) 
	  	{
	  		$room = Room::find($key->id_room);
	  		$room->soluong = $room->soluong+1;
	  		$date = date('Y-m-d H:i:s');// today
	  		$NewOder = Oder::find($key->id);
	  		$days = (strtotime($date) - strtotime($NewOder->date)) / (60 * 60 * 24);
	  		if($days > 3)
	  		{
	  		$NewOder->status =3 ;
	  		$NewOder->noi_dung = "Đã hết hạn nên tự huỷ";
	  		$NewOder->nguoiviet = 0;
                    $message = new Message;
                    //người đăng và người đặt đều chung oder nên không cần truye vấn qua id oder
                    $message->id_user = $NewOder->id_user;//nguoi dat phong
                    $message->id_user1 = $NewOder->id_nguoidang;
                    $message->id_oder3= $NewOder->id;
                    $message->noi_dung ="Đã hết hạn nên tự huỷ";
                    $message->save();
	  				$NewOder->save();
	  				
	  		}

	  	}
	  	}


	  }
	  public function loadRoom()
	  {
	  	$room = Room::where('status',2)->get();
	  	view()->share('room',$room);
	  }
	  public function hot()
	  {
	  	$hot = Room::where('hot',2)->count();
	  	view()->share('hot',$hot);
	  }
	  public function loadAllRoom()
	  {
	  	$Allroom = Room::all();
	  	view()->share('Allroom',$Allroom);
	  }
	  public function countRoomchuaduyet()
	  {
	  	$countRoomchuaduyet = Room::where('status',1)->count();
	  	
	  	view()->share('countRoomchuaduyet',$countRoomchuaduyet);
	  	
	  }
	  public function countRoomdahuy()
	  {
	  	$countRoomdahuy = Room::where('status',3)->count();
	  	view()->share('countRoomdahuy',$countRoomdahuy);
	  }
	  public function countRP()
	  {
	  	$rp1 = Report::where('read_report',1)->count();
	  	view()->share('rp1',$rp1);
	  }
	  public function countUser()
	  {
	  	$countUser = User::All()->count();
	  	
	  	view()->share('countUser',$countUser);
	  }
	  public function Countbaidang()
	  {
	  	$baidang = Room::All()->count();
	  	
	  	view()->share('baidang',$baidang);
	  }
	  public function CountBaoCao()
	  {
	  	$CountBaoCao = Report::All()->count();
	  	
	  	view()->share('CountBaoCao',$CountBaoCao);
	  }
	  public function CountBooking()
	  {
	  	$CountBooking = Oder::All()->count();
	  	
	  	view()->share('CountBooking',$CountBooking);
	  }
	  public function Countlh1()
	  {
	  	$lh1 = Room::where('loai_hinh',1)->count();
	  	view()->share('lh1',$lh1);
	  }
	  public function Countlh2()
	  {
	  	$lh2 = Room::where('loai_hinh',2)->count();
	  	view()->share('lh2',$lh2);
	  }
	  public function Countlh5()
	  {
	  	$lh5 = Room::where('loai_hinh',5)->count();
	  	view()->share('lh5',$lh5);
	  }
	  public function Countlh6()
	  {
	  	$lh6 = Room::where('loai_hinh',6)->count();
	  	view()->share('lh6',$lh6);
	  }
	  // thong ke thang theo bai dang
	  public function thang1()
	  {	
	  	$t1=Room::whereMonth('created_at', '=', '01')->count();
	  	view()->share('t1',$t1);
	  }
	  public function thang2()
	  {
	  	$t2=Room::whereMonth('created_at', '=', '02')->count();
	  	view()->share('t2',$t2);
	  }
	  public function thang3()
	  {
	  	$t3=Room::whereMonth('created_at', '=', '03')->count();
	  	view()->share('t3',$t3);
	  }
	  public function thang4()
	  {
	  	$t4=Room::whereMonth('created_at', '=', '04')->count();
	  	view()->share('t4',$t4);
	  }
	  public function thang5()
	  {
	  	$t5=Room::whereMonth('created_at', '=', '05')->count();
	  	view()->share('t5',$t5);
	  }
	  public function thang6()
	  {
	  	$t6=Room::whereMonth('created_at', '=', '06')->count();
	  	view()->share('t6',$t6);
	  }
	  public function thang7()
	  {
	  	$t7=Room::whereMonth('created_at', '=', '07')->count();
	  	view()->share('t7',$t7);
	  }
	  public function thang8()
	  {
	  	$t8=Room::whereMonth('created_at', '=', '08')->count();
	  	view()->share('t8',$t8);
	  }
	  public function thang9()
	  {
	  	$t9=Room::whereMonth('created_at', '=', '09')->count();
	  	view()->share('t9',$t9);
	  }
	  public function thang10()
	  {
	  	$t10=Room::whereMonth('created_at', '=', '10')->count();
	  	view()->share('t10',$t10);
	  }
	  public function thang11()
	  {
	  	$t11=Room::whereMonth('created_at', '=', '11')->count();
	  	view()->share('t11',$t11);
	  }
	  public function thang12()
	  {
	  	$t12=Room::whereMonth('created_at', '=', '12')->count();
	  	view()->share('t12',$t12);
	  }
	
	  //
	  public function booking1()
	  {
	  	$booking1=Oder::whereMonth('created_at', '=', '01')->count();
	  	view()->share('booking1',$booking1);
	  }
	  public function booking2()
	  {
	  	$booking2=Oder::whereMonth('created_at', '=', '02')->count();
	  	view()->share('booking2',$booking2);
	  }
	  public function booking3()
	  {
	  	$booking3=Oder::whereMonth('created_at', '=', '03')->count();
	  	view()->share('booking3',$booking3);
	  }
	  public function booking4()
	  {
	  	$booking4=Oder::whereMonth('created_at', '=', '04')->count();
	  	view()->share('booking4',$booking4);
	  }
	  public function booking5()
	  {
	  	$booking5=Oder::whereMonth('created_at', '=', '05')->count();
	  	view()->share('booking5',$booking5);
	  }
	  public function booking6()
	  {
	  	$booking6=Oder::whereMonth('created_at', '=', '06')->count();
	  	view()->share('booking6',$booking6);
	  }
	  public function booking7()
	  {
	  	$booking7=Oder::whereMonth('created_at', '=', '07')->count();
	  	view()->share('booking7',$booking7);
	  }
	  public function booking8()
	  {
	  	$booking8=Oder::whereMonth('created_at', '=', '08')->count();
	  	view()->share('booking8',$booking8);
	  }
	  public function booking9()
	  {
	  	$booking9=Oder::whereMonth('created_at', '=', '09')->count();
	  	view()->share('booking9',$booking9);
	  }
	  public function booking10()
	  {
	  	$booking10=Oder::whereMonth('created_at', '=', '10')->count();
	  	view()->share('booking10',$booking10);
	  }
	  public function booking11()
	  {
	  	$booking11=Oder::whereMonth('created_at', '=', '11')->count();
	  	view()->share('booking11',$booking11);
	  }
	  public function booking12()
	  {
	  	$booking12=Oder::whereMonth('created_at', '=', '12')->count();
	  	view()->share('booking12',$booking12);
	  }
	  //
	  public function huybooking1()
      {
        $huybooking1=Oder::whereMonth('created_at', '=', '01')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking1',$huybooking1);
      }
      public function huybooking2()
      {
        $huybooking2=Oder::whereMonth('created_at', '=', '02')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking2',$huybooking2);
      }
      public function huybooking3()
      {
        $huybooking3=Oder::whereMonth('created_at', '=', '03')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking3',$huybooking3);
      }
      public function huybooking4()
      {
        $huybooking4=Oder::whereMonth('created_at', '=', '04')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking4',$huybooking4);
      }
      public function huybooking5()
      {
        $huybooking5=Oder::whereMonth('created_at', '=', '05')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking5',$huybooking5);
      }
      public function huybooking6()
      {
        $huybooking6=Oder::whereMonth('created_at', '=', '06')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking6',$huybooking6);
      }
      public function huybooking7()
      {
        $huybooking7=Oder::whereMonth('created_at', '=', '07')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking7',$huybooking7);
      }
      public function huybooking8()
      {
        $huybooking8=Oder::whereMonth('created_at', '=', '08')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking8',$huybooking8);
      }
      public function huybooking9()
      {
        $huybooking9=Oder::whereMonth('created_at', '=', '09')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking9',$huybooking9);
      }
      public function huybooking10()
      {
        $huybooking10=Oder::whereMonth('created_at', '=', '10')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking10',$huybooking10);
      }
      public function huybooking11()
      {
        $huybooking11=Oder::whereMonth('created_at', '=', '11')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking11',$huybooking11);
      }
      public function huybooking12()
      {
        $huybooking12=Oder::whereMonth('created_at', '=', '12')
        ->where(function($query)
                    {

                        
                        $query->where('status',3);
                    })->count();
        view()->share('huybooking12',$huybooking12);
      }
      //th booking
      public function thbooking1()
      {
        $thbooking1=Oder::whereMonth('created_at', '=', '01')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking1',$thbooking1);
      }
      public function thbooking2()
      {
        $thbooking2=Oder::whereMonth('created_at', '=', '02')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking2',$thbooking2);
      }
      public function thbooking3()
      {
        $thbooking3=Oder::whereMonth('created_at', '=', '03')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking3',$thbooking3);
      }
      public function thbooking4()
      {
        $thbooking4=Oder::whereMonth('created_at', '=', '04')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking4',$thbooking4);
      }
      public function thbooking5()
      {
        $thbooking5=Oder::whereMonth('created_at', '=', '05')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking5',$thbooking5);
      }
      public function thbooking6()
      {
        $thbooking6=Oder::whereMonth('created_at', '=', '06')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking6',$thbooking6);
      }
      public function thbooking7()
      {
        $thbooking7=Oder::whereMonth('created_at', '=', '07')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking7',$thbooking7);
      }
      public function thbooking8()
      {
        $thbooking8=Oder::whereMonth('created_at', '=', '08')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking8',$thbooking8);
      }
      public function thbooking9()
      {
        $thbooking9=Oder::whereMonth('created_at', '=', '09')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking9',$thbooking9);
      }
      public function thbooking10()
      {
        $thbooking10=Oder::whereMonth('created_at', '=', '10')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking10',$thbooking10);
      }
      public function thbooking11()
      {
        $thbooking11=Oder::whereMonth('created_at', '=', '11')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking11',$thbooking11);
      }
      public function thbooking12()
      {
        $thbooking12=Oder::whereMonth('created_at', '=', '12')
        ->where(function($query)
                    {

                        
                        $query->where('status',1);
                    })->count();
        view()->share('thbooking12',$thbooking12);
      }
      //tc bôking
      public function tcbooking1()
      {
        $tcbooking1=Oder::whereMonth('created_at', '=', '01')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking1',$tcbooking1);
      }
      public function tcbooking2()
      {
        $tcbooking2=Oder::whereMonth('created_at', '=', '02')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking2',$tcbooking2);
      }
      public function tcbooking3()
      {
        $tcbooking3=Oder::whereMonth('created_at', '=', '03')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking3',$tcbooking3);
      }
      public function tcbooking4()
      {
        $tcbooking4=Oder::whereMonth('created_at', '=', '04')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking4',$tcbooking4);
      }
      public function tcbooking5()
      {
        $tcbooking5=Oder::whereMonth('created_at', '=', '05')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking5',$tcbooking5);
      }
      public function tcbooking6()
      {
        $tcbooking6=Oder::whereMonth('created_at', '=', '06')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking6',$tcbooking6);
      }
      public function tcbooking7()
      {
        $tcbooking7=Oder::whereMonth('created_at', '=', '07')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking7',$tcbooking7);
      }
      public function tcbooking8()
      {
        $tcbooking8=Oder::whereMonth('created_at', '=', '08')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking8',$tcbooking8);
      }
      public function tcbooking9()
      {
        $tcbooking9=Oder::whereMonth('created_at', '=', '09')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking9',$tcbooking9);
      }
      public function tcbooking10()
      {
        $tcbooking10=Oder::whereMonth('created_at', '=', '10')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking10',$tcbooking10);
      }
      public function tcbooking11()
      {
        $tcbooking11=Oder::whereMonth('created_at', '=', '11')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking11',$tcbooking11);
      }
      public function tcbooking12()
      {
        $tcbooking12=Oder::whereMonth('created_at', '=', '12')
        ->where(function($query)
                    {

                        
                        $query->where('status',2);
                    })->count();
        view()->share('tcbooking12',$tcbooking12);
      }
      //ddem  bai dang co luot view nhieu naht
      public function countviewroom()
	  {
	  	$countviewroom = Room::orderBy('view', 'desc')->where('status',2)->get()->take(6);
	  	view()->share('countviewroom',$countviewroom);
	  }
	  //banner
	  public function banner()
	  {
		$banner1= banner::all();
		view()->share('banner1',$banner1);
	  }
//
	  public function getAllCityHCM()
	  {
	  	$getCityHCM=Room::Where('address','LIKE','%Hồ Chí Minh%')->where(function($query)
                    {
                        $query->where('status',2);
                    })->get();
	  	view()->share('getCityHCM',$getCityHCM);
	  }
	  	  public function getAllCityHN()
	  {
	  	$getCityHN=Room::Where('address','LIKE','%Hà Nội%')->where(function($query)
                    {
                        $query->where('status',2);
                    })->get();
	  	view()->share('getCityHN',$getCityHN);
	  }
	  	  public function getAllCityDN()
	  {
	  	$getCityDN=Room::Where('address','LIKE','%Đà Nẵng%')->where(function($query)
                    {
                        $query->where('status',2);
                    })->get();
	  	view()->share('getCityDN',$getCityDN);
	  }
	  	  public function getAllCityHP()
	  {
	  	$getCityHP=Room::Where('address','LIKE','%Hải Phòng%')->where(function($query)
                    {
                        $query->where('status',2);
                    })->get();
	  	view()->share('getCityHP',$getCityHP);
	  }
	  	  public function getAllCityCT()
	  {
	  	$getCityCT=Room::Where('address','LIKE','%Cần Thơ%')->where(function($query)
                    {
                        $query->where('status',2);
                    })->get();
	  	view()->share('getCityCT',$getCityCT);
	  }
	  //get tất cả các chức
	  public function Getdecentralization()
	  {
	  	$c = decentralizationModel::all();
	  	view()->share('decentralization',$c);
	  }

	  
}