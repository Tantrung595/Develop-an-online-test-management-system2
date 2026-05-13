<?php

namespace App\Http\Controllers;
use App\oder;
use Illuminate\Http\Request;
use App\Message;
class BookingAdminController extends Controller
{
    public function get()
    {
    	$booking = oder::orderBy('id','desc')->paginate(5);
    	return view('admin/Booking/get',['booking'=>$booking]);
    }
    public function view($id)
    {
    	$booking = oder::find($id);

    	return view('admin/Booking/view',['booking'=>$booking]);
    }
        public function dangcho()
    {
    	$booking = oder::where('status',1)->paginate(5);
    	return view('admin/Booking/get',['booking'=>$booking]);
    }
        public function thanhcong()
    {
    	$booking = oder::where('status',2)->paginate(5);
    	return view('admin/Booking/get',['booking'=>$booking]);
    }
        public function huy()
    {
    	$booking = oder::where('status',3)->paginate(5);
    	return view('admin/Booking/get',['booking'=>$booking]);
    }
}
