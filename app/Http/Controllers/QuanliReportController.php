<?php

namespace App\Http\Controllers;
use App\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Report;
class QuanliReportController extends Controller
{
    public function get()
    {
    	$report = Report::orderBy('id','desc')->paginate(5);
    	return view('admin/Report/get',['report'=>$report]);	

    }
    public function viewlock()
    {
    	$report = Report::where('read_report',1)->orderBy('id','desc')->paginate(5);
    	return view('admin/Report/get',['report'=>$report]);	

    }
    public function viewRP($id)
    {
        $goiUs= new User;
        $idadmin = Auth::user()->id;
        $chucnang ='RP_read';
        $value = $goiUs->Check($idadmin,$chucnang);
        
        if($value == 1)
        {
            return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
        $report = Report::find($id);
        $report->read_report = 2;
        $report->save();
        return view('admin/Report/chitiet',['report'=>$report]);
        }

    }
    public function xuli($id)
    {
        $goiUs= new User;
        $idadmin = Auth::user()->id;
        $chucnang ='RP_status';
        $value = $goiUs->Check($idadmin,$chucnang);
        
        if($value == 1)
        {
            return redirect()->back()->with('thongbao1','Bạn không có quyền');
        }else
        {
        $report = Report::find($id);
        $report->status = 2;
        $report->save();
        return redirect()->back()->with('thongbao','đã xử lí');
        }

    }
}
