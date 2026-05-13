<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\User;
use App\setdecentralization;
use App\decentralization_user;
class decentralizationController extends Controller
{
	//check
	public function Check($id , $truong)
    {
    	$user = User::find($id);
    	foreach($user->setdecentralization1 as $get)
    	{
    		$value = $get->$truong;
    		
    	}
    	return $value;
    }
    //end check
    public function Index()
    {
    	$user = User::where('lv',2)->paginate(9);
    	return view('admin/phanquyen/Account',['user'=>$user]);
    }

    public function del($id)
    {
    	
    	$usser = User::find($id);
    	$nguoiblock =Auth::user()->id;
    	$truong = 'block_account';
    	$value = $this->Check($nguoiblock , $truong);

    	if($value ==1)
    	{
    		return response()->json(array('code'=>'-1','mess'=>'Thất bại'));
    	}
    	if($usser->status == 2)
    	{
    		$usser->status = 1;
    		$usser->save();
    		return response()->json(array('code'=>'0','mess'=>'Thành công'));
    	}else
    	{
    	$usser->status = 2;
    	$usser->save();
    	return response()->json(array('code'=>'1','mess'=>'Thành công'));
    	}

    }
    public function getID($id)
    {
    	$id1 = Auth::user()->id;   
    	$truong = 'decentralization';
    	$value = $this->Check($id1,$truong);
    	if($value == 1)
    	{
    		return redirect()->back()->with('thongbao','Bạn không có quyền');
    	}else
    	{
    		$user = User::find($id);
    		$phanquyen = setdecentralization::find($id);
    		return response()->json(array('code'=>'1','mess'=>'Thành công','phanquyen'=>$phanquyen));
    	}

    }
    public function UnlockCN($chucnang ,$id)
    {
    	$id1 = Auth::user()->id;   
    	$truong = 'decentralization';
    	$value = $this->Check($id1,$truong);
    	if($value == 1)
    	{
    		return response()->json(array('code'=>'-1','mess'=>'Bạn chưa cấp quyền'));
    	}else
    	{
    		
    		$setquyen = setdecentralization::find($id);
    		$setquyen->$chucnang = 0;
    		$setquyen->save();
    		return response()->json(array('code'=>'1','mess'=>'Thành công'));
    	}
    }
    public function BlockCN($chucnang ,$id)
    {
    	$id1 = Auth::user()->id;   
    	$truong = 'decentralization';
    	$value = $this->Check($id1,$truong);
    	if($value == 1)
    	{
    		return response()->json(array('code'=>'-1','mess'=>'Bạn chưa cấp quyền'));
    	}else
    	{
    		$setquyen = setdecentralization::find($id);
            $setquyen->$chucnang = 1;
            $setquyen->save();
            return response()->json(array('code'=>'1','mess'=>'Thành công'));
    	}
    }
    public function created_account(Request $request)
    {
        $id1 = Auth::user()->id;   
        $truong = 'AddAccount';
        $value = $this->Check($id1,$truong);
        if($value == 1)
        {
            return redirect()->back()->with('thongbao','Bạn không có quyền');
        }else
        {
            $this->validate($request,
            [
                'name'=>'required|min:3|max:50|regex:/(^([a-zA-z]+)(\d+)?$)/u|unique:user,name',
                'date'=>'required',
                'FullName'=>'required',
                'pas'=>'required',
                'email'=>'required',
                'phone'=>'required',
                'code'=>'min:0|not_in:0'
                
                //'price'=>'integer',

            ],
            [   
                'name.required'=>'Bạn Chưa nhập dữ liệu ',
                'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                'name.unique'=>'Tên đăng nhập đã tồn tại',
                'name.regex'=>'Tên đăng nhập không có khoảng trắng và ký tự đặc biệt',
                'FullName.required'=>'họ tên không đc để trống',
                'pas.required'=>'mật khẩu không được để trống không đc để trống',
                'phone.required'=>'số điện thoại không đc để trống',
                'email.required'=>'đia chỉ mail không được để trống không đc để trống',
                'date.required'=>'ngày sinh không đc để trống',
                'code.min'=>'Chưa chọn chức vụ',
                'code.not_in'=>'Chưa chọn chức vụ',
                //'name.required'=>'Bạn Chưa nhập dữ liệu ',
                //'name.min'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.max'=>'Tên tối thiểu 3 kí tự và tối đa 50 kí tự',
                //'name.unique'=>'Tên đã tồn tại',
                //'phone.required'=>'Bạn Chưa nhập Số điện thoại',
                //'hinh.required'=>'Bạn chưa Nhập Liệu',
                //'phone.integer'=>'Bạn Chưa nhập số',
                //'phone.min'=>'Số điện thoại không hợp lệ',

                //'price.integer'=>'Thí Chủ hãy nhập số',
                //'file_img.image'=>'không phải định dạng ảnh (png , jpg , jpeg)',



            ]);
            $User = new User;
            $User->name = $request->name;
            $User->FullName = $request->FullName;
            $User->password = bcrypt($request->pas);
            $User->phone = $request->phone;
            $User->email=$request->email;
            $User->img = "user.jpg";
            $User->lv=2;
            $User->status = 1;
            $User->code=$request->code;
            $User->save();
            $phanquyen = setdecentralization::find($request->code);
            $phanquyen1 = decentralization_user::find($User->id);

            if($phanquyen == null)
            {
                $taophanquyen = new setdecentralization;
                $taophanquyen->id = $request->code;
                $taophanquyen->save();
            }
            if($phanquyen1 == null)
            {
                $taophanquyen1 = new decentralization_user;
                $taophanquyen1->id = $User->id;
                $taophanquyen1->save();
            }
            //echo $User->id;
            return redirect()->back()->with('thongbao1','Tạo thành công');
        }

    }
    public function getphanquyenUser($id)
    {
        $user=User::find($id);
        return response()->json(array('code'=>'1','mess'=>'thành công', 'data'=>$user->decentralization_user));
    }
    public function Checked($value,$id,$truong)
    {
        //$AllPQ = array('post','report','account','booking','thongke','phanquyen','quanlyanh','thuoctinh');
        switch ($value) {
            case 'checked':
            $getphanquyenUser =decentralization_user::where('id',$id)->first();
            $getphanquyenUser->$truong =1;
            $getphanquyenUser->save();
            return response()->json(array('code'=>'1','mess'=>'thành công'));
                break;
            case 'Unchecked':
            $getphanquyenUser =decentralization_user::where('id',$id)->first();
            $getphanquyenUser->$truong =0;
            $getphanquyenUser->save();
            return response()->json(array('code'=>'1','mess'=>'thành công'));
                break;
        }
    }
}
