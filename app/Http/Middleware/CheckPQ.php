<?php

namespace App\Http\Middleware;
use Illuminate\Support\Facades\Auth;
use Closure;
use App\decentralization_user;
class CheckPQ
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next,$truong)
    {
        $id = Auth::user()->id;
        $value = decentralization_user::where('id',$id)->first();
        if($value->$truong == 0)
        {
            return redirect('admin/')->with('Mess','Chưa cấp quyền');
        }
        return $next($request);
    }
}
