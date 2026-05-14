<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use App\Models\Brands;
use App\Models\Category;
use App\Models\Device;
use App\Models\Images;
use App\Models\Country;
use App\Models\ShortURL;
use App\Models\Affiliate;
use App\Models\Like;
use \Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Auth\Events\Validated;
use App\Models\User;
use App\Models\Comment;
use App\Models\articleCategory;
use App\Models\article;
class BackendController extends Controller
{
    public function dashboard(){
        $users = User::count();
        $comments = Comment::count();
        $Likes = Like::count();
        $device = Device::sum('views');
        $links = ShortURL::orderby('id','desc')->paginate(15);
        return view('admin.pages.dashboard',compact('users'))->with(compact('device'))->with(compact('Likes'))->with(compact('comments'))->with(compact('links'));
    }
    public function add_device(){
        $brands = Brands::all();
        $category = Category::all();
        $images = Images::orderby('created_at','desc')->paginate(24);
        return view('admin.pages.add-device',compact('brands'),compact('category'))->with(compact('images'));
    }
/*
==================================================
                    DEVICE ADD
==================================================
*/
    public function device_pub(Request $request){
        $brand_name = Brands::find($request->post('brand_id'));
        $get_brand_name = strtolower($brand_name->brand_name);
        $product = new Device();
        //New Added
        $product->product_image = $request->post('image');
        $product->product_all_image = $request->post('all_image');
        $product->Color=$request->post('bg_color');
        //Genarel
        $product->title = $request->post('title');
        $product->slug = SlugService::createSlug(Device::class,'slug', $request->title);
        $product->brand_id = $request->post('brand_id');
        $product->brand_name = $get_brand_name;
        $product->cat_id = $request->post('cat_id');
        $product->DeviceType=$request->post('DeviceType');
        $product->DeviceModel=$request->post('DeviceModel');
        $product->Availability=$request->post('Availability');
        $product->Released=$request->post('Released');
        //Design
        $product->Dimensions=$request->post('Dimensions');
        $product->Weight=$request->post('Weight');
        $product->Colors=$request->post('Colors');
        $product->BodyMaterial=$request->post('BodyMaterial');
        $product->SIMs=$request->post('SIMs');
        $product->WaterDust=$request->post('WaterDust');
        //Display 
        $product->Size=$request->post('Size');
        $product->DisplayType=$request->post('DisplayType');
        $product->Resolution=$request->post('Resolution');
        $product->PixelDensity=$request->post('PixelDensity');
        $product->Multitouch=$request->post('Multitouch');
        $product->DisplayProtection=$request->post('DisplayProtection');
        //Network
        $product->towGNetwork=$request->post('2GNetwork');
        $product->threeGNetwork=$request->post('3GNetwork');
        $product->fourGNetwork=$request->post('4GNetwork');
        $product->fiveNetwork=$request->post('5GNetwork');
        $product->Speed=$request->post('Speed');
        $product->GPRS=$request->post('GPRS');
        $product->EDGE=$request->post('EDGE');
        //Camera
        $product->BackCamera=$request->post('BackCamera');
        $product->Features=$request->post('Features');
        $product->Video=$request->post('Video');
        $product->Front=$request->post('Front');
        //Performance
        $product->OperatingSystem=$request->post('OperatingSystem');
        $product->Chipset=$request->post('Chipset');
        $product->CPU=$request->post('CPU');
        $product->GPU=$request->post('GPU');
        $product->RAM=$request->post('RAM');
        $product->Storage=$request->post('Storage');
        $product->CardSlot=$request->post('CardSlot');
        //Battery
        $product->BatteryType=$request->post('BatteryType');
        $product->Capacity=$request->post('Capacity');
        $product->Placement=$request->post('Placement');
        $product->TalkTime=$request->post('TalkTime');
        $product->StandBy=$request->post('StandBy');
        $product->FastCharging=$request->post('FastCharging');
        $product->WirelessCharging=$request->post('WirelessCharging');
        //Commons
        $product->Sound=$request->post('Sound');
        $product->Sensors=$request->post('Sensors');
        $product->Bluetooth=$request->post('Bluetooth');
        $product->GPS=$request->post('GPS');
        $product->USB=$request->post('USB');
        $product->WiFi=$request->post('WiFi');
        $product->NFC=$request->post('NFC');
        //Price
        $product->USD=$request->post('USD');
        //description
        $product->description=$request->post('description');
        //Save Command
        $product->save();
        Session::flash('massage', 'Device Added Successful');
        return redirect()->back();
    }

/*
==================================================
                    DEVICE MANAGE
==================================================
*/
    public function device_manage(){
        $data = Device::orderby('updated_at','desc')->paginate(30);
        $most_viewd = Device::orderby('views','desc')->paginate(30);
       return view('admin.pages.manage-device',compact('data'),compact('most_viewd'));
    }
    public function device_edit($id){
        $device = Device::where('id',$id)->get();
        $brands = Brands::all();
        $category = Category::all();
        $images = Images::orderby('created_at','desc')->paginate(24);
        return view('admin.pages.edit-device',compact('device'),compact('brands'))->with(compact('category'))->with(compact('images'));
    }
/*
==================================================
                    DEVICE EDIT
==================================================
*/
    public function device_edit_pub(Request $request){
        $update = Device::find($request->id);
        if($update->title == $request->post('title')){
         $update->brand_id=$request->post('brand_id');
         $update->cat_id=$request->post('cat_id');
         //New Added
         $update->product_image=$request->post('image');
         $update->product_all_image=$request->post('all_image');
         $update->Color=$request->post('bg_color');
         //Genarel Data
         $update->DeviceType=$request->post('DeviceType');
         $update->DeviceModel=$request->post('DeviceModel');
         $update->Availability=$request->post('Availability');
         $update->Released=$request->post('Released');
         //Design
         $update->Dimensions=$request->post('Dimensions');
         $update->Weight=$request->post('Weight');
         $update->Colors=$request->post('Colors');
         $update->BodyMaterial=$request->post('BodyMaterial');
         $update->SIMs=$request->post('SIMs');
         $update->WaterDust=$request->post('WaterDust');
         //Display 
         $update->Size=$request->post('Size');
         $update->DisplayType=$request->post('DisplayType');
         $update->Resolution=$request->post('Resolution');
         $update->PixelDensity=$request->post('PixelDensity');
         $update->Multitouch=$request->post('Multitouch');
         $update->DisplayProtection=$request->post('DisplayProtection');
         //Network
         $update->towGNetwork=$request->post('2GNetwork');
         $update->threeGNetwork=$request->post('3GNetwork');
         $update->fourGNetwork=$request->post('4GNetwork');
         $update->fiveNetwork=$request->post('5GNetwork');
         $update->Speed=$request->post('Speed');
         $update->GPRS=$request->post('GPRS');
         $update->EDGE=$request->post('EDGE');
         //Camera
         $update->BackCamera=$request->post('BackCamera');
         $update->Features=$request->post('Features');
         $update->Video=$request->post('Video');
         $update->Front=$request->post('Front');
         //Performance
         $update->OperatingSystem=$request->post('OperatingSystem');
         $update->Chipset=$request->post('Chipset');
         $update->CPU=$request->post('CPU');
         $update->GPU=$request->post('GPU');
         $update->RAM=$request->post('RAM');
         $update->Storage=$request->post('Storage');
         $update->CardSlot=$request->post('CardSlot');
         //Battery
         $update->BatteryType=$request->post('BatteryType');
         $update->Capacity=$request->post('Capacity');
         $update->Placement=$request->post('Placement');
         $update->TalkTime=$request->post('TalkTime');
         $update->StandBy=$request->post('StandBy');
         $update->FastCharging=$request->post('FastCharging');
         $update->WirelessCharging=$request->post('WirelessCharging');
         //Commons
         $update->Sound=$request->post('Sound');
         $update->Sensors=$request->post('Sensors');
         $update->Bluetooth=$request->post('Bluetooth');
         $update->GPS=$request->post('GPS');
         $update->USB=$request->post('USB');
         $update->WiFi=$request->post('WiFi');
         $update->NFC=$request->post('NFC');
         //Price
         $update->USD=$request->post('USD');
         //description
         $update->description=$request->post('description');
         $update->save();
         Session::flash('massage','Device Edited');
         return redirect()->back();
        }else{
         /** else st */
         $update=Device::find($request->id);
         $update->title=$request->post('title');
         $update->slug=SlugService::createSlug(Device::class,'slug', $request->title);
         $update->brand_id=$request->post('brand_id');
         $update->cat_id=$request->post('cat_id');
         //New Added
         $update->product_image=$request->post('image');
         $update->product_all_image=$request->post('all_image');
         $update->Color=$request->post('bg_color');
         //Genarel Data
         $update->DeviceType=$request->post('DeviceType');
         $update->DeviceModel=$request->post('DeviceModel');
         $update->Availability=$request->post('Availability');
         $update->Released=$request->post('Released');
         //Design
         $update->Dimensions=$request->post('Dimensions');
         $update->Weight=$request->post('Weight');
         $update->Colors=$request->post('Colors');
         $update->BodyMaterial=$request->post('BodyMaterial');
         $update->SIMs=$request->post('SIMs');
         $update->WaterDust=$request->post('WaterDust');
         //Display 
         $update->Size=$request->post('Size');
         $update->DisplayType=$request->post('DisplayType');
         $update->Resolution=$request->post('Resolution');
         $update->PixelDensity=$request->post('PixelDensity');
         $update->Multitouch=$request->post('Multitouch');
         $update->DisplayProtection=$request->post('DisplayProtection');
         //Network
         $update->towGNetwork=$request->post('2GNetwork');
         $update->threeGNetwork=$request->post('3GNetwork');
         $update->fourGNetwork=$request->post('4GNetwork');
         $update->fiveNetwork=$request->post('5GNetwork');
         $update->Speed=$request->post('Speed');
         $update->GPRS=$request->post('GPRS');
         $update->EDGE=$request->post('EDGE');
         //Camera
         $update->BackCamera=$request->post('BackCamera');
         $update->Features=$request->post('Features');
         $update->Video=$request->post('Video');
         $update->Front=$request->post('Front');
         //Performance
         $update->OperatingSystem=$request->post('OperatingSystem');
         $update->Chipset=$request->post('Chipset');
         $update->CPU=$request->post('CPU');
         $update->GPU=$request->post('GPU');
         $update->RAM=$request->post('RAM');
         $update->Storage=$request->post('Storage');
         $update->CardSlot=$request->post('CardSlot');
         //Battery
         $update->BatteryType=$request->post('BatteryType');
         $update->Capacity=$request->post('Capacity');
         $update->Placement=$request->post('Placement');
         $update->TalkTime=$request->post('TalkTime');
         $update->StandBy=$request->post('StandBy');
         $update->FastCharging=$request->post('FastCharging');
         $update->WirelessCharging=$request->post('WirelessCharging');
         //Commons
         $update->Sound=$request->post('Sound');
         $update->Sensors=$request->post('Sensors');
         $update->Bluetooth=$request->post('Bluetooth');
         $update->GPS=$request->post('GPS');
         $update->USB=$request->post('USB');
         $update->WiFi=$request->post('WiFi');
         $update->NFC=$request->post('NFC');
         //Price
         $update->USD=$request->post('USD');
         //description
         $update->description=$request->post('description');
         $update->save();
         Session::flash('massage','Product Edited');
         return redirect()->back();
        }
    }

/*
==================================================
                    IMAGE SEARCH
==================================================
*/
        public function img_search(Request $request){
            $search_trem = $request->get('serach_value');
            if(!empty($search_trem)){
                $searchData = Images::where('title','like',"%$search_trem%")->orWhere('path','like',"%$search_trem%")->limit(24)->get();
                $data = '';
                    $asset = asset('uploads');
                    foreach($searchData as $item){
                        $data .="<li data-path='$item->path' data-full-path='$asset/$item->path'  class='attachment save-ready item-x'>
                        <div class='attachment-preview js--select-attachment type-image subtype-jpeg landscape'>
                          <div class='thumbnail'>
                            <div class='centered'>
                              <img src='$asset/$item->path'>
                            </div>
                          </div>
                        </div>
                      </li>";
                    }
                return response($data);
            }else{
                $images = Images::orderby('created_at','desc')->paginate(24);
                $data = '';
                    $asset = asset('uploads');
                    foreach($images as $item){
                        $data .="<li data-path='$item->path' data-full-path='$asset/$item->path'  class='attachment save-ready item-x'>
                        <div class='attachment-preview js--select-attachment type-image subtype-jpeg landscape'>
                          <div class='thumbnail'>
                            <div class='centered'>
                              <img src='$asset/$item->path'>
                            </div>
                          </div>
                        </div>
                      </li>";
                    }
                return response($data);
            }
        }
/*
==================================================
                    IMAGE Upload Dropzone JS
==================================================
*/
        public function img_dropzone(Request $request){
           
            $image = new Images();
            $file = $request->file('file');
            $file_extension = $file->extension();
            $filename = $file->getClientOriginalName();
            $image_name = preg_replace('/\s+/', '_', pathinfo($filename,PATHINFO_FILENAME)).'.webp';
            if($file_extension == 'jpg'){
                $img = imagecreatefromjpeg($file);
                $location_sv = "uploads/";
                imagepalettetotruecolor($img);
                imagealphablending($img,true);
                imagesavealpha($img,true);
                imagewebp($img,$location_sv.$image_name,80);
                imagedestroy($img);
            }elseif($file_extension == 'png'){
                $img = imagecreatefrompng($file);
                $location_sv = "uploads/";
                imagepalettetotruecolor($img);
                imagealphablending($img,true);
                imagesavealpha($img,true);
                imagewebp($img,$location_sv.$image_name,70);
                imagedestroy($img);
            }elseif($file_extension == 'webp'){
                $location_sv = "uploads/";
                $file->move($location_sv,$image_name);
            }else{
                return "Image Should be JPEG OR PNG";
            }
            $image->title = preg_replace("/[^a-zA-Z]+/", " ", pathinfo($filename,PATHINFO_FILENAME));
            $image->path = $image_name ;
            $image->save();
            $images = Images::orderby('created_at','desc')->paginate(24);
            $data = '';
                $asset = asset('uploads');
                foreach($images as $item){
                    $data .="<li data-path='$item->path' data-full-path='$asset/$item->path'  class='attachment save-ready item-x'>
                    <div class='attachment-preview js--select-attachment type-image subtype-jpeg landscape'>
                      <div class='thumbnail'>
                        <div class='centered'>
                          <img src='$asset/$item->path'>
                        </div>
                      </div>
                    </div>
                  </li>";
                }
            return response($data);
        }
/*
====================================================================
                DEVICE SEARCH AND DELETE AND CLONE ADMIN 
====================================================================
*/
        public function device_search(Request $request){
            $q = $request->q;
        $data = Device::where('title', 'like', "%{$q}%")->get();
        return view('admin.pages.search',compact('data'));
        }
        public function delete_device(Request $request,$id){
            $model =Device::find($id);
            $model->delete();
            Session::flash('massage','Product Deleted');
            return redirect()->back();
        }
        public function clone_device($id){
            $pro_find = Device::where('id',$id)->get();
            foreach ($pro_find as $clone){}
        $product = new Device();
         //New Added
         $product->product_image=$clone->image;
         $product->Color=$clone->Color;
        //Genarel
        $product->title=$clone->title;
        $product->slug=SlugService::createSlug(Device::class,'slug', $clone->title."-cloned");
        $product->brand_id=$clone->brand_id;
        $product->cat_id=3;
        $product->product_image=$clone->product_image;
        $product->DeviceType=$clone->DeviceType;
        $product->DeviceModel=$clone->DeviceModel;
        $product->Availability=$clone->Availability;
        $product->Released=$clone->Released;
        //Design
        $product->Dimensions=$clone->Dimensions;
        $product->Weight=$clone->Weight;
        $product->Colors=$clone->Colors;
        $product->BodyMaterial=$clone->BodyMaterial;
        $product->SIMs=$clone->SIMs;
        $product->WaterDust=$clone->WaterDust;
        //Display 
        $product->Size=$clone->Size;
        $product->DisplayType=$clone->DisplayType;
        $product->Resolution=$clone->Resolution;
        $product->PixelDensity=$clone->PixelDensity;
        $product->Multitouch=$clone->Multitouch;
        $product->DisplayProtection=$clone->DisplayProtection;
        //Network
        $product->towGNetwork=$clone->towGNetwork;
        $product->threeGNetwork=$clone->threeGNetwork;
        $product->fourGNetwork=$clone->fourGNetwork;
        $product->fiveNetwork=$clone->fiveNetwork;
        $product->Speed=$clone->Speed;
        $product->GPRS=$clone->GPRS;
        $product->EDGE=$clone->EDGE;
        //Camera
        $product->BackCamera=$clone->BackCamera;
        $product->Features=$clone->Features;
        $product->Video=$clone->Video;
        $product->Front=$clone->Front;
        //Performance
        $product->OperatingSystem=$clone->OperatingSystem;
        $product->Chipset=$clone->Chipset;
        $product->CPU=$clone->CPU;
        $product->GPU=$clone->GPU;
        $product->RAM=$clone->RAM;
        $product->Storage=$clone->Storage;
        $product->CardSlot=$clone->CardSlot;
        //Battery
        $product->BatteryType=$clone->BatteryType;
        $product->Capacity=$clone->Capacity;
        $product->Placement=$clone->Placement;
        $product->TalkTime=$clone->TalkTime;
        $product->StandBy=$clone->StandBy;
        $product->FastCharging=$clone->FastCharging;
        $product->WirelessCharging=$clone->WirelessCharging;
        //Commons
        $product->Sound=$clone->Sound;
        $product->Sensors=$clone->Sensors;
        $product->Bluetooth=$clone->Bluetooth;
        $product->GPS=$clone->GPS;
        $product->USB=$clone->USB;
        $product->WiFi=$clone->WiFi;
        $product->NFC=$clone->NFC;
        //Save Command
        $product->save();
        Session::flash('massage','Product Cloned');
        return redirect()->back();
        }


/*
====================================================================
                BRAND MANAGE
====================================================================
*/
            public function add_brand(){
                return view('admin.pages.add-brand');
            }
            public function manage_brand(){
                $data = Brands::all();
                return view('admin.pages.manage-brands',compact('data'));
            }
            public function brand_store(Request $request){
                $request->validate([
                    'brand_name'=>'required|unique:brands'
                ]);
                $model = new Brands();
                $model->brand_name=$request->post('brand_name');
                $model->brand_description=$request->post('brand_description');
                $model->save();
                Session::flash('massage','Brands Added');
                return redirect()->back();
            }

/*
====================================================================
                          Category MANAGE
====================================================================
*/
            public function manage_cat(){
                $data = Category::all();
                return view('admin.pages.manage-cat',compact('data'));
            }
/*
====================================================================
                          AFFILIATE MANAGE
====================================================================
*/
            public function affiliate($id){
                $affiliates = Affiliate::where('device_id',$id)->orderby('created_at','desc')->get();
                $country = Country::all();
                $device = Device::where('id',$id)->get();
                $images = Images::orderby('created_at','desc')->paginate(24);
                return view('admin.pages.affiliate',compact('device'),compact('country'))->with(compact('images'))->with(compact('affiliates'));
            }

            public function affiliate_store(Request $request){  
                define("URL_LENGTH", 7);
                define("CHARSET","0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ");
                    $charset = str_shuffle(CHARSET);
                    $shortURL = substr($charset, 0, URL_LENGTH);

                    $short = ShortURL::where('ShortLink',$shortURL)->get()->count();
                    if($short < 0){
                        $shortlink = $shortURL;
                    }else{$shortlink = $shortURL.rand(0,1000);}
                        // ShortURL Store
                        $short_url_store = new ShortURL();
                        $short_url_store->OriginalLink = $request->post('product_link');
                        $short_url_store->ShortLink = $shortlink;
                        $short_url_store->save();
                        // Afflilate Store
                        $affiliate_store = new Affiliate();
                        $affiliate_store->device_id = $request->post('device_id');
                        $affiliate_store->store_name = $request->post('store_name');
                        $affiliate_store->store_icon = $request->post('store_icon');
                        $affiliate_store->status = $request->post('status');
                        $affiliate_store->AllowdCountry = serialize($request->post('AllowdCountry'));
                        $affiliate_store->DisallowdCountry = serialize($request->post('DisallowdCountry'));
                        $affiliate_store->link = $shortlink;
                        $affiliate_store->price = $request->post('price');
                        $affiliate_store->save();
                        Session::flash('massage','Affiliate Added Successful');
                        return redirect()->back();
            }
            public function affiliate_delete(Request $request){
                $affiliate = Affiliate::find($request->aff_id);
                $affiliate->delete();
               return response('success');
            }
            public function toplink(){
                $ShortLink = ShortURL::orderby('hits','desc')->paginate(30);
                return view('admin.pages.top-link',compact('ShortLink'));
            }
            public function affiliateManage(){
                $affiliate = Affiliate::orderby('id','desc')->paginate(50);
                return view('admin.pages.affiliate-manage',compact('affiliate'));
            }
/*
====================================================================
                          COUNTRY MANAGE
====================================================================
*/
            public function add_country(){
                return view('admin.pages.add-country');
            }
            public function country_store(Request $request){
                $country = new Country();
                $country->CountryName = $request->post('CountryName');
                $country->CountrySlug = $request->post('CountrySlug');
                $country->CountryShortForm = $request->post('CountryShortForm');
                $country->USD_RATE = $request->post('USD_RATE');
                $country->CurrencyIcon = $request->post('CurrencyIcon');
                $country->CurrencyShortForm = $request->post('CurrencyShortForm');
                $country->save();
                Session::flash('massage','Country Added Successful');
                return redirect()->back();
            }
            public function manage_country(){
                $country = Country::all();
                return view('admin.pages.manage-countries',compact('country'));
            }
            public function edit_country(Request $request){
                $request->id;
                $country = Country::where('id',$request->id)->get();
                return view('admin.pages.edit-country',compact('country'));
            }
            public function edit_country_pub(Request $request){
                $update = Country::find($request->post('id'));
                $update->CountryName = $request->post('CountryName');
                $update->CountrySlug = $request->post('CountrySlug');
                $update->CountryShortForm = $request->post('CountryShortForm');
                $update->USD_RATE = $request->post('USD_RATE');
                $update->CurrencyIcon = $request->post('CurrencyIcon');
                $update->CurrencyShortForm = $request->post('CurrencyShortForm');
                $update->save();
                Session::flash('massage','Country Edited Successful');
                return redirect()->back();
            }
/*
====================================================================
                          Like Store
====================================================================
*/
            public function likeStore(Request $request){
                if($request->session()->has('USER_LOGIN') && $request->session()->has('USER_EMAIL')){
                    $devid = $request->post('deviceId');
                    $useremail = $request->session()->get('USER_EMAIL');
                    $user = User::where('email',$useremail)->get('id');
                    $userId = $user[0]['id'];
                    $like = Like::where('user_id',$userId)->where('device_id',$devid)->get();
                    if(count($like) > 0){
                        $LikeDelete = Like::where('user_id',$userId)->where('device_id',$devid);
                        $LikeDelete->delete();
                        return response(100);
                    }else{
                        $LikeStore = new Like();
                        $LikeStore->user_id = $userId;
                        $LikeStore->device_id = $devid;
                        $LikeStore->save();
                        return response(200);
                    }
                }else{
                    return response('You must login to like and comment');
                }
            }
/*
====================================================================
                          Comment Store
====================================================================
*/
            public function commentStore(Request $request){
                if($request->session()->has('USER_LOGIN') && $request->session()->has('USER_EMAIL')){
                $comment = strip_tags($request->post('comment'));
                $deviceId = $request->post('deviceId');
                $device = Device::where('id',$deviceId)->get();
                foreach($device as $item){
                    $deviceSlug = $item->slug;
                    $deviceTitle = $item->title;
                }
                $userId = session::get('USER_ID');
                $getUsr = User::where('id',$userId)->get();
                foreach($getUsr as $item){
                    $userName = $item->name;
                }
                if(!empty($comment)){
                    if(strlen($comment) < 512 && strlen($comment) > 5){
                        $commentNew = new Comment();
                        $commentNew->device_id = $deviceId;
                        $commentNew->device_slug = $deviceSlug;
                        $commentNew->device_title = $deviceTitle;
                        $commentNew->user_name = $userName;
                        $commentNew->user_id = $userId;
                        $commentNew->status = 'pending';
                        $commentNew->user_comment = $comment;
                        $commentNew->save();
                        return response(200);
                    }else{
                        return response('errorLen');
                    }
                }else{
                    return response('empty');
                }
                }else{
                    return response(401);
                }
                
            }
/*
====================================================================
                          Comment CRUD
====================================================================
*/
            public function comments(){
                $comments = Comment::where('status','pending')->orderby('created_at','desc')->paginate(30);
                if(count($comments) > 0){
                    return view('admin.pages.comments',compact('comments'));
                }else{
                    return view('admin.pages.comments',compact('comments'));
                }
            }
            public function commentsApproved(){
                $comments = Comment::where('status','approved')->orderby('created_at','desc')->paginate(30);
                if(count($comments) > 0){
                    return view('admin.pages.comments',compact('comments'));
                }else{
                    return view('admin.pages.comments',compact('comments'));
                }
            }
            
            public function commentsDelete(Request $request){
                $comment = Comment::where('id',$request->id)->delete();
                return response('deletd');
            }
            public function commentsUpdate(Request $request){
                $comment = Comment::find($request->id);
                $comment->status = 'approved';
                $comment->save();
                return response('ok');
            }
/*
====================================================================
                          Article CRUD
====================================================================
*/
            public function addArticle(){
                $images = Images::orderby('created_at','desc')->paginate(24);
                $category = articleCategory::all();
                return view('admin.pages.add-article',compact('category'),compact('images'));
            }
            public function pushArticle(Request $request){
                $article = new article();
                $article->title = $request->post('title');
                $article->slug = SlugService::createSlug(article::class,'slug', $request->title);
                $article->description = $request->post('description');
                $article->category = $request->post('category');
                $article->image = $request->post('image');
                $article->save();
                Session::flash('massage','Article Added Successful');
                return redirect()->back();
            }
            public function manageArticle(){
                $data = article::orderby('id','desc')->paginate(20);
              return view('admin.pages.manage-article',compact('data'));
            }
            public function editArticle($id){
                $images = Images::orderby('created_at','desc')->paginate(24);
                $category = articleCategory::all();
                $article = article::where('id',$id)->get();
              return view('admin.pages.edit-article',compact('category'))->with(compact('article'))->with(compact('images'));
            }
            public function editArticlePush(Request $request){
                $reqtitle = $request->post('title');
                $articles = article::find($request->post('id'));
                $articlesgettitle = article::where('id',$request->post('id'))->get();
                    foreach ($articlesgettitle as $item){
                        $title = $item->title;
                     }
                     if($title == $reqtitle){
                         $articles->description = $request->post('description');
                         $articles->image = $request->post('image');
                         $articles->category = $request->post('category');
                         $articles->save();
                         Session::flash('massage','Article Edited Successful');
                         return redirect()->back();
                     }else{
                    $articles->title = $request->post('title');
                    $articles->slug = SlugService::createSlug(article::class,'slug', $request->title);
                    $articles->description = $request->post('description');
                    $articles->image = $request->post('image');
                    $articles->category = $request->post('category');
                    $articles->save();
                    Session::flash('massage','Article Edited Successful');
                         return redirect()->back();
                     }
                
            }
            public function deleteArticle($id){
               $delete = article::find($id);
               $delete->delete();
               Session::flash('massage','Article Deleted Successful');
                return redirect()->back();
            }
/*
====================================================================
                          CK Editor Image Upload
====================================================================
*/
            // public function ckupload(Request $request) {
            //     $image = new Images();
            //     if($request->hasFile('file')){
            //         $file = $request->file('file');
            //         $file_extension = $file->getClientOriginalExtension();
            //         $filename = $file->getClientOriginalName();
            //         $image_name = preg_replace('/\s+/', '_', pathinfo($filename,PATHINFO_FILENAME)).'.webp';
            //         if($file_extension == 'jpg'){
            //             $img = imagecreatefromjpeg($file);
            //             $location_sv = "uploads/";
            //             imagepalettetotruecolor($img);
            //             imagealphablending($img,true);
            //             imagesavealpha($img,true);
            //             imagewebp($img,$location_sv.$image_name,80);
            //             imagedestroy($img);
            //         }elseif($file_extension == 'png'){
            //             $img = imagecreatefrompng($file);
            //             $location_sv = "uploads/";
            //             imagepalettetotruecolor($img);
            //             imagealphablending($img,true);
            //             imagesavealpha($img,true);
            //             imagewebp($img,$location_sv.$image_name,70);
            //             imagedestroy($img);
            //         }elseif($file_extension == 'webp'){
            //             $location_sv = "uploads/";
            //             $file->move($location_sv,$image_name);
            //         }else{
            //             return "Image Should be JPEG OR PNG";
            //         }
            //         $image->title = preg_replace("/[^a-zA-Z]+/", " ", pathinfo($filename,PATHINFO_FILENAME));
            //         $image->path = $image_name ;
            //         $image->save();
            //         $url = asset("uploads/$image->path");
            //         return response()->json(['filename' => $image->title , 'uploaded' => 1, 'url' => $url]);
            //     }else{
            //         return response('no image');
            //     }

            // }
}
