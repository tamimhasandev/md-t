<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use App\Models\Admin;

class AdminController extends Controller
{
    public function login(){
        if(Session::has('ADMIN_X_LOGIN')){
            return redirect('/exe/dashboard');
        }else{
            if(Session::has('SESS_TIME')){
                if(Session::get('SESS_TIME') <= Carbon::now()){
                    session()->forget('WRONG_PASS');
                    session()->forget('SESS_TIME');
               }
            }
            return view('admin.pages.login');
        }
        
    }
    public function login_check(Request $request){
        $email = $request->email;
        $password = $request->password;
        $count = Admin::where('email',$email)->get()->count();
        if($request->session()->has('SESS_TIME')){
           if(Session::get('SESS_TIME') <= Carbon::now()){
                session()->forget('WRONG_PASS');
                session()->forget('SESS_TIME');
           }else{
            return redirect()->back();
           }
        }else{
            if($count > 0){
                $result = Admin::where(['email'=>$email])->first();
                if(Hash::check($password,$result->password)){
                    $request->session()->put('ADMIN_X_LOGIN',true);
                    $request->session()->put('ADMIN_X_EMAIL',$result->email);
                    if($request->session()->has('WRONG_PASS')){
                        session()->forget('WRONG_PASS');
                     }
                    return redirect('/exe/dashboard');
                }else{
                    Session::flash('message', 'Wrong Password');
                    $newTime = Carbon::now()->addMinute(1);
                   if($request->session()->has('WRONG_PASS')){
                    $wrong_pass = Session::get('WRONG_PASS');
                    $request->session()->put('WRONG_PASS',$wrong_pass+1);
                    if($wrong_pass >= 5){
                        $request->session()->put('SESS_TIME',$newTime);
                    };
                   }
                   else{
                    Session::put('WRONG_PASS',1);
                   }
                    return redirect()->back();
                }
            }else{
                Session::flash('message', 'Account Not Found');
                return redirect()->back();
            }
        }
    }
    public function adminUP(){
           //     $r =Admin::find(1);
    //     $r->password=Hash::make('Tamim@xyz');
    //     $r->save();
    }

}
