<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Jenssegers\Agent\Agent;
use Stevebauman\Location\Facades\Location; // Getting User Loction
use Laravel\Socialite\Facades\Socialite; // Login with Social Media
class UserController extends Controller
{
    public function index(Request $request){
        $agent = new Agent();
        if($request->session()->has('USER_LOGIN') && $request->session()->has('USER_EMAIL')){
            return redirect('/user/profile');
         }else{
            return view('user.login');
         }
    }
   public function singup(Request $request){
    if($request->session()->has('USER_LOGIN')){
        return redirect('/user/profile');
     }else{
        return view('user.singup');
     }
    }
    public function logincheck(Request $request){
        $email = $request->post('email');
        $pass = $request->post('password');
        $user = User::where('email',$email)->get();
        if(count($user) > 0){
            foreach ($user as $users){
                $user_id = $users->id;
            }
            $result = User::where(['email'=>$email])->first();
            if($result){
                if(Hash::check($pass,$result->password)){
                    $request->session()->put('USER_LOGIN',true);
                    $request->session()->put('USER_EMAIL',$email);
                    $request->session()->put('USER_ID',$user_id);
                    return redirect('/');
                }else{
                    Session::flash('message', 'Wrong Password');
                    return redirect()->back();
                }
            }else{
                Session::flash('message', 'No account has been opened with this email');
                return redirect()->back();
            }
        }else{
            Session::flash('message', 'No account has been opened with this email');
            return redirect()->back();
        }
    }


    public function userstore(Request $request){
        $ip = request()->ip();
        $ip_featch = Location::get($ip);
        $email = strip_tags($request->post('email'));
        $name = strip_tags($request->post('name'));
        $gender = strip_tags($request->post('gender'));
        $pass = $request->password;
        $count = User::where('email',$email)->get()->count();
        if($count == 0){
            if(!empty($email) && !empty($name) && !empty($pass)){
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $namelen = strlen($name);
                    if($namelen<35 && $namelen>2){
                        $this->validate($request,array(
                            'email' => 'required|email|unique:users,email'
                        ));
                        if($gender == 1 || $gender == 2 || $gender == 3){
                            $user =  new User();
                            $user->name = $name;
                            $user->email = $email;
                            $user->gender = $gender;
                            $user->password = Hash::make($pass);
                            //User Data
                            if(!$ip_featch == false){
                            $user->ip = $ip;
                            $user->countryName = $ip_featch->countryName;
                            $user->countryCode = $ip_featch->countryCode;
                            $user->regionCode = $ip_featch->regionCode;
                            $user->regionName = $ip_featch->regionName;
                            $user->cityName = $ip_featch->cityName;
                            $user->zipCode = $ip_featch->zipCode;
                            $user->areaCode = $ip_featch->areaCode;
                            $user->timezone = $ip_featch->timezone;
                            }
                            $user->save();
                            Session::flash('message', 'Your account has been created successfully!');
                            return redirect()->back();
                        }else{
                            Session::flash('message', 'Gender Validation Error');
                            return redirect()->back();
                        }
                    }else{
                        Session::flash('message', 'Name too Long or Short!');
                        return redirect()->back();
                    }
            }else{
                Session::flash('message', 'Please use a valid email!'); 
                return redirect()->back();
            }
            }else{
                Session::flash('message', 'Please provide correct information for all inputs!'); 
                return redirect()->back();
            }
        }else{
            Session::flash('message', 'Email already used!'); 
            return redirect()->back(); 
        }
        
    }
    public function forgot(){
        return "Forgot Password System Coming Soon";
    }
    public function profile(Request $request){
        $agent = new Agent();
       $session =  $request->session()->has('USER_LOGIN');
       $liked = DB::table('devices')->join('likes','devices.id','likes.device_id')->where('user_id',$request->session()->get('USER_ID'))->orderBy('likes.id','desc')->paginate(10);
       $email =  Session::get('USER_EMAIL');
       $user = User::where('email',$email)->get();
       if($session == true){
        $count = User::where('email',$email)->get()->count();
        if($count>0){
            $user['userdetail'] = User::where('email',$email)->get();
            if($agent->isMobile()){
                return view('user.mobile.profile',$user)->with(compact('liked'));
            }else{
                return view('user.desktop.profile',$user)->with(compact('liked'));
            }

        }else{
            return redirect('/');
        }
       }else{
        return redirect('/');
       }
    }
    public function loginWithGoogle(){
       return Socialite::driver('google')->redirect();
    }
    public function googleCallback(Request $request){
        try {
            $ip = request()->ip();
            $ip_featch = Location::get($ip);
           $user =  Socialite::driver('google')->user();
           $userget = User::where('email',$user->getEmail())->get();
           if(count($userget) > 0){
            foreach($userget as $item){
                $usrid = $item->id;
               }
            $request->session()->put('USER_LOGIN',true);
            $request->session()->put('USER_EMAIL',$user->getEmail());
            $request->session()->put('USER_ID',$usrid);
            return redirect('/');
           }else{
            
            $userStore = new User();
            $userStore->name = $user->getName();
            $userStore->email = $user->getEmail();
            $userStore->gender = 4; 
            $userStore->social_id = $user->getId();
            $userStore->avatar = $user->getAvatar();
            $userStore->password = rand(0,100000000);
            //User Data
            if(!$ip_featch == false){
                $user->ip = $ip;
                $user->countryName = $ip_featch->countryName;
                $user->countryCode = $ip_featch->countryCode;
                $user->regionCode = $ip_featch->regionCode;
                $user->regionName = $ip_featch->regionName;
                $user->cityName = $ip_featch->cityName;
                $user->zipCode = $ip_featch->zipCode;
                $user->areaCode = $ip_featch->areaCode;
                $user->timezone = $ip_featch->timezone;
                }
            $userStore->save();
            $userget2 = User::where('email',$user->getEmail())->get();
            foreach($userget2 as $item){
                $usrid = $item->id;
            }
            $request->session()->put('USER_LOGIN',true);
            $request->session()->put('USER_EMAIL',$user->getEmail());
            $request->session()->put('USER_ID',$usrid);
            return redirect('/');
           }
           
        } catch (\Throwable $th) {
            throw $th;
        }
    }
}
