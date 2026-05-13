<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\User;
use App\Room;
use App\oder;
use Illuminate\Support\Facades\Auth;
use DB;
use Excel;
class ThongKeController extends Controller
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
	public function Index()
	{
		return View('admin/statistical/Index');
	}
	public function Showdata($bang,$loai,$ngay)
	{
		$idadmin = Auth::user()->id;
		$truong='thongke';
		$ketquacheck = $this->Check($idadmin , $truong);
		if($ketquacheck == 1)
		{
			return response()->json(array('code'=>'-2','mess'=>'Bạn không có quyền'));
		}else
		{
			if($bang=='User')
			{
				$ketqua = $this->GetUser($loai,$ngay);
			}
			if($bang == 'room')
			{
				$ketqua = $this->GetTableRoom($loai,$ngay,$bang);
			}
			if($bang =='oder')
			{
				$ketqua = $this->GetTableBooking($loai,$ngay,$bang);
			}
		}
		return response()->json(array('code'=>'1','mess'=>'Thành công','data'=>$ketqua,'bang'=>$bang));
	}
	public function GetUser($status,$date)
	{
		$today =date("Y-m-d");
		$befordate = "-$date day";
		$date1 = date('Y/m/d',strtotime($befordate,strtotime($today)));
			// $user = Room::whereDate('created_at','<',$date)->get();
		$giatri = User::whereDate('created_at','>',$date1)->where(function($query)use ($status)
			{
				if($status>0)
				{
					$query->where('lv','=',$status);
				}

			})->get();

		return $giatri;
	}
	public function GetTableRoom($status,$date,$table)//bang room
	{
		$today =date("Y-m-d");
		$befordate = "-$date day";
		$date1 = date('Y/m/d',strtotime($befordate,strtotime($today)));

		// $giatri = DB::table($table)->where('status', $status)->where(function($query){
		// 	$query->whereDate('created_at','>',$date1);
		$giatri = Room::whereDate('created_at','>',$date1)->where(function($query)use ($status)
                    {
                    	if($status >0)
                    	{
                    		$query->where('status',$status);
                    	}
                        
                    })->get();
		
		return $giatri;
	}
	public function GetTableBooking($status,$date,$table)//bang room
	{
		$today =date("Y-m-d");
		$befordate = "-$date day";
		$date1 = date('Y/m/d',strtotime($befordate,strtotime($today)));

		// $giatri = DB::table($table)->where('status', $status)->where(function($query){
		// 	$query->whereDate('created_at','>',$date1);
		$giatri = oder::whereDate('created_at','>',$date1)->where(function($query)use ($status)
                    {
                    	if($status >0)
                    	{
                    		$query->where('status',$status);
                    	}
                        
                    })->get();
		
		return $giatri;
	}
	public function excel($bang,$loai,$ngay)
	{
		$idadmin = Auth::user()->id;
		$truong='thongke';
		$ketquacheck = $this->Check($idadmin , $truong);
		if($ketquacheck == 1)
		{
			return response()->json(array('code'=>'-2','mess'=>'Bạn không có quyền'));
		}else
		{
			try 
			{
			if($bang=='User')
			{
				$ketqua = $this->GetUser($loai,$ngay);
				$array_Data[] = array('Họ và tên','phone','email','Chức vụ','Tình trạng','created_at');
				$namelv= "";
				$tinhtrang="";
				foreach ($ketqua as $key) 
				{
					if($key->status ==1)
					{
						$tinhtrang="Đang hoạt động";
					}
					if($key->status ==2)
					{
						$tinhtrang="Đã khoá";
					}
					if($key->lv !=2)
					{
						
						if ($key->lv ==1) 
						{
							$namelv ="Người đi thuê";
						}
						if($key->lv ==3)
						{
							$namelv ="Người cho thuê";
						}

					}else
					{
						foreach ($key->decentralization as $key1) 
						{
							$namelv = $key1->name;
						}						
					}

				$array_Data[] = array('Họ và tên' =>$key->FullName ,'phone'=>$key->phone ,'email'=>$key->email,'Chức vụ'=>$namelv,'Tình trạng'=>$tinhtrang,'created_at'=>$key->created_at );	
//lap cac gia tri roi insert vao excel
				}
				
			}
			if($bang=='room')
			{
				$ketqua = $this->GetTableRoom($loai,$ngay,$bang);
				$tinhtrang="";
				$loaihinh = "";
				$hot ="";
				$array_Data[] = array('Họ và tên','Số điện thoại','Địa chỉ','giá','Loại hình','Tình trạng','Hot','Lượt xem','Ngày tạo');

					foreach ($ketqua as $key) 
					{
					if($key->status ==1)
					{
						$tinhtrang="Chưa duyệt";
					}
					if($key->status ==2)
					{
						$tinhtrang="Đang hoạt động";
					}
					if($key->status ==3)
					{
						$tinhtrang="Đã khoá";
					}
					if($key->status ==4)
					{
						$tinhtrang="Đã xoá";
					}
					if($key->hot ==2)
					{
						$hot="Đang Hot";
					}
					if($key->hot ==1)
					{
						$hot="...";
					}
						foreach ($key->Loai_hinh as $key2) {
							$loaihinh=$key2->name;
						}
						foreach ($key->User as $key1) 
						{
				$array_Data[] = array('Họ và tên' =>$key1->FullName ,
					'phone'=>$key1->phone ,
					'Địa chỉ'=>$key->address,
					'giá'=>$key->price,
					'Loại hình'=>$loaihinh,
					'Tình trạng'=>$tinhtrang,
					'Hot'=>$hot,
					'Lượt xem'=> $key->view,
					'created_at'=>$key->created_at );
						}
					}									
			}
			if($bang=='oder')
			{
				$ketqua = $this->GetTableBooking($loai,$ngay,$bang);
				$array_Data[] = array('Người đặt','Số điện thoại','email','Người cho thuê','giá','Số lượng','Tình trạng','Ngày nhận','Ngày đặt');
				$tinhtrang="";
				$nguoidangtin = "";
				foreach ($ketqua as $key) 
				{
					if($key->status == 1)
					{
						$date1 = date('Y-m-d H:i:s');
						if($key->date < $date1)
						{
							$tinhtrang="Hết hạn";
						}else
						{
							$tinhtrang="Đang tiến hành";
						}
					}
					if($key->status == 2)
					{
						$tinhtrang="Thành công";
					}
					if($key->status == 3)
					{
						$tinhtrang="Đã huỷ";
					}

					foreach ($key->nguoidang as $key2) 
					{
						$nguoidangtin = $key2->FullName;
					}
					foreach ($key->User as $key1) 
					{
				$array_Data[] = array('Người đặt phòng' =>$key1->FullName ,
					'phone'=>$key1->phone ,
					'Email'=>$key1->email,
					'Người cho thuê'=>$nguoidangtin,
					'Giá'=>$key->SumPrice,
					'Số lượng'=>$key->slRoom,
					'Tình trạng'=>$tinhtrang,
					'Ngày nhận'=> $key->date,
					'Ngày đặt'=>$key->created_at );						
					}
				}
			}
			Excel::create($bang,function($excel) use ($array_Data ,$bang)
			{
				$excel->setTitle($bang);
				$excel->sheet($bang,function($sheet) use($array_Data,$bang){
				$sheet->fromArray($array_Data,null,'A1',false,false);	
				});
			})->download('xlsx');
			} catch (Exception $e) 
			{
				return response()->json(array('code'=>'-1','mess'=>'Thất bại'));
			}
		}		
	}

}
