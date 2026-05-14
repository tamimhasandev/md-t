<?php

namespace App\Http\Controllers;

use App\Models\Affiliate;
use App\Models\Brands;
use Illuminate\Http\Request;
use Jenssegers\Agent\Agent;
use App\Models\Device;
use App\Models\Country;
use App\Models\ShortURL;
use Illuminate\Support\Facades\DB;
use App\Models\Like;
use App\Models\Comment;
use App\Models\article;
class ViewController extends Controller
{
    /*
==================================================
                   Index Page
==================================================
*/
    public function index(){
        $articles = article::limit(5)->orderby('id','desc')->get(); 
        $devices = Device::select('title','slug','product_image')->orderby('updated_at','desc')->where('cat_id',2)->limit(6)->get();
        $device_info = Device::select('title','slug','product_image')->orderby('updated_at','desc')->where('cat_id',1)->paginate(20);
        $agent = new Agent();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.index',compact('devices'),compact('device_info'))->with(compact('articles'));
        }else{
            return view('desktop.pages.index',compact('devices'),compact('device_info'))->with(compact('articles'));
        }
    }
/*
==================================================
                   BRAND LIST
==================================================
*/
    public function allbrands(){
        $brands['brands'] = Brands::get();
        $agent = new Agent();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.brands',$brands);
        }else{
            return view('desktop.pages.brands',$brands);
        }
        
    }
/*
==================================================
                DEVICE FROM BRAND
==================================================
*/
    public function devicebybrand($brandname){
        $agent = new Agent();
        $get = $brandname;
        $count = Brands::where('brand_name',$get)->get()->count();
        if($count > 0){
            $brand = Brands::where('brand_name',$get)->get();
            foreach($brand as $item){
                $brand_id = $item->id;
                $brand_name['brand_name'] = $item->brand_name;
                $brand_image['brand_image'] = $item->brand_image;
             }
             
             $device['device_info'] = Device::select('title','slug','product_image','brand_name')->where('brand_id',$brand_id)->where('cat_id',1)->orderby('updated_at','desc')->paginate(20);
             if ($agent->isMobile() && !$agent->isTablet()) {
                return view('mobile.pages.device-from-brand',$device,)->with($brand_name,$brand_image);
             }else{
                return view('desktop.pages.device-from-brand',$device,)->with($brand_name,$brand_image);
             }
        }else{ return redirect('/'); }

    }

/*
==================================================
                LIVE SEARCH SYSTEM
==================================================
*/
    public function livesearch(Request $request){
        $search_trem = $request->searchQuery;
        if(str_contains($search_trem,'+')){
            $string = str_replace('+', ' plus', $search_trem);
            $search_trem = $string;
        }
        if(!empty($search_trem)){
            $search_device = Device::select('title','slug','product_image')->where('title','like',"%$search_trem%")->limit(5)->orderby('updated_at','desc')->get();
            if(count($search_device) > 0){
                $data = '';
                $asset = asset('uploads');
                $url = url('/');
                foreach($search_device as $item){
                    $data .="<li><a href='$url/mobiles/$item->slug'><img src='$asset/$item->product_image' ><span>$item->title</span></a></li>";
                }
            }else{
                $data = "<li style='display:flex;justify-content:center;align-items:center;padding-bottom:10px;'> Nothing Found</li>";
            }
            return response()->json(['data' => "$data"]);
        }else{
            $data = '';
            $asset = asset('uploads');
                $url = url('/');
            $devices = Device::select('title','slug','product_image')->where('cat_id',1)->orderby('updated_at','desc')->limit(5)->get();
            foreach($devices as $item){
                $data .="<li><a href='$url/$item->slug'><img src='$asset/$item->product_image' ><span>$item->title</span></a></li>";
            }
            return response()->json(['data' => "$data"]);
        }
        

    }
/*
==================================================
                   DEVICE SEARCH
==================================================
*/
   public function search(Request $request){
    $search_trem = $request->get('q');
    $q['search_Query'] = $request->get('q');
    if(!empty($search_trem)){
        $search_device['device_info'] = Device::select('title','slug','product_image')->where('title','like',"%$search_trem%")->limit(20)->orderby('updated_at','desc')->get();
        $agent = new Agent();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.search',$search_device,$q);
        }else{
            return view('desktop.pages.search',$search_device,$q);
        }
    }else{
        return redirect()->back();
    }
   }
/*
==================================================
                   COMPARE PAGE VIEW
==================================================
*/
   public function compare(Request $request){
    $agent = new Agent();
    $deviceFslug = Device::where('Slug',$request->device1)->get();
   // return $device;
    if(count($deviceFslug) > 0){
        $devices['devices'] = Device::select('title','slug','product_image')->where('cat_id',1)->orderby('updated_at','desc')->limit(5)->get();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.compare',compact('deviceFslug'));
        }else{
            return view('desktop.pages.compare',$devices,compact('deviceFslug'));
        }
    }else{
        $devices['devices'] = Device::select('title','slug','product_image')->where('cat_id',1)->orderby('updated_at','desc')->limit(5)->get();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.compare');
        }else{
            return view('desktop.pages.compare',$devices);
        }  
    }

   
   }

/*
==================================================
        SEARCH FOR COMPARE DESKTOP VERSION
==================================================
*/
   public function compare_search(Request $request){
    $search_trem = $request->searchQueryCompare;
    if(str_contains($search_trem,'+')){
        $string = str_replace('+', ' plus', $search_trem);
        $search_trem = $string;
    }
    if(!empty($search_trem)){
        $search_device = Device::select('title','slug','product_image')->where('title','like',"%$search_trem%")->limit(5)->get();
        if(count($search_device) >0){
            $data = '';
            $asset = asset('uploads');
            $url = url('/');
            foreach($search_device as $item){
                $data .="<li><a class='compare-items' data-slug='$item->slug'><img src='$asset/$item->product_image'><span>$item->title</span></a></li>";
            }
        }else{
            $data = "<li style='display:flex;justify-content:center;align-items:center;padding-bottom:10px;'> Nothing Found</li>";
        }
        return response()->json(['data' => "$data"]);
    }
   }
/*
==================================================
         SEARCH FOR COMPARE MOBILE VERSION
==================================================
*/
    public function compare_device_mobile_v(Request $request){
        $search_trem = $request->q;
        if(str_contains($search_trem,'+')){
            $string = str_replace('+', ' plus', $search_trem);
            $search_trem = $string;
        }
        if(!empty($search_trem)){
            $search_device = Device::select('title','slug','product_image','Released')->where('title','like',"%$search_trem%")->limit(5)->get();
            if(count($search_device) >0){
                $data = '';
                $asset = asset('uploads');
                $url = url('/');
                foreach($search_device as $item){
                    $data .="<li class='device-item' data-slug='$item->slug'>
                    <img src='$asset/$item->product_image'>
                    <div class='meta-compare' data-slug='$item->slug'><span>$item->title</span><span class='launch-com'>$item->Released</span></div></li>";
                }
                
            }else{
                $data = "<li style='display:flex;justify-content:center;align-items:center;padding-bottom:10px;'> Nothing Found</li>";
            }
            return response($data);
        }
    }

/*
==================================================
                    DEVICE COMPARE
==================================================
*/
            public function compare_device(Request $request){
                $get_slug = $request->Slug;
               $device_info = Device::where('slug',$get_slug)->get();
               if(count($device_info) > 0){
                return response()->json(['data' => "$device_info"]);
               }
            }
/*
==================================================
                    SINGLE DEVICE
==================================================
*/
public function device_by_country(Request $request,$slug,$country){
    $agent = new Agent;
    $country = Country::where('CountrySlug',$country)->get();
    if(count($country) > 0){
     $device = Device::where('slug',$slug)->get();
     if(count($device)>0){
        foreach($device as $info){
            $id = $info->id;
            $price = $info->USD;
            $bybrand = $info->brand_id;
        }
        if(!$price == NULL){
            if($price <= 100){
                $high = $price+30;
                $lowest = $price-30;
            }elseif($price > 101 && $price <= 500){
                $high = $price+50;
                $lowest = $price-50;
            }elseif($price > 501 && $price <= 1000){
                $high = $price+200;
                $lowest = $price-100;
            }elseif($price > 1001 && $price <= 2000){
                $high = 2000;
                $lowest = 1000;
            }elseif($price > 2001){
                $high = $price+2000;
                $lowest = 1500;
            }else{
                $high = 500;
                $lowest = 100;
            }
            $similar = Device::select('title','slug','product_image')->whereBetween('USD', ["$lowest", "$high"])->where('slug','!=' ,$slug)->limit(6)->orderby('created_at','desc')->where('cat_id',1)->get();
        }else{
            $similar = Device::select('title','slug','product_image')->where('USD',NULL)->where('slug','!=' ,$slug)->limit(6)->orderby('created_at','desc')->where('cat_id',1)->get();
        }
        $Like = Like::where('device_id',$id)->where('user_id',$request->session()->get('USER_ID'))->get()->count();
        $comments = Comment::where('device_id',$id)->where('status','approved')->orderby('id','desc')->limit(5)->get();
        $more_from_brand = Device::select('title','slug','product_image')->where('brand_id',$bybrand)->limit(6)->orderby('created_at','desc')->where('slug','!=' ,$slug)->where('cat_id',1)->get();
        DB::table('devices')->where('slug',$slug)->increment('Views');
        $affiliate = Affiliate::where('device_id',$id)->get();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.single',compact('device'))->with(compact('similar'))->with(compact('more_from_brand'))->with(compact('country'))->with(compact('affiliate'))->with(compact('Like'))->with(compact('comments'));
        }else{
            $LikeCount = Like::where('device_id',$id)->get()->count();
            return view('desktop.pages.single',compact('device'))->with(compact('similar'))->with(compact('more_from_brand'))->with(compact('country'))->with(compact('affiliate'))->with(compact('Like'))->with(compact('LikeCount'))->with(compact('comments'));
        }
     }else{return redirect('/');}
    }else{return redirect('/');}
    
}
// Device Image
public function device_images(Request $request){
    $slug = $request->slug;
    $device = Device::where('slug',$slug)->get();
    if(count($device) > 0){
        foreach($device as $info){
            $id = $info->id;
            $price = $info->USD;
            $bybrand = $info->brand_id;
        }
        $Like = Like::where('device_id',$id)->where('user_id',$request->session()->get('USER_ID'))->get()->count();
        $agent = new Agent();
        if($agent->isMobile() && !$agent->isTablet()){
            return view('mobile.pages.images',compact('device'))->with(compact('Like'))->with(compact('id'));
        }else{
            $LikeCount = Like::where('device_id',$id)->get()->count();
            return view('desktop.pages.images',compact('device'))->with(compact('Like'))->with(compact('id'))->with(compact('LikeCount'));
        }
    }else{
        return redirect()->back();
    }

}
/*
==================================================
                    REDIRECT
==================================================
*/
        public function short_redirect(Request $request){
           $getlink = $request->link;
           $shortURL = ShortURL::where('ShortLink',$getlink)->get();
           if(count($shortURL) > 0){
            DB::table('short_urls')->where('ShortLink',$getlink)->increment('hits',1);
            foreach($shortURL as $url){
                $mainURL = $url->OriginalLink;
            }
            return redirect($mainURL);
           }else{
            return redirect('/');
           }
        }

/*
==================================================
                    Single Device
==================================================
*/
        public function single(Request $request){
            $slug = $request->slug;
            //Redirect Country
            if(strpos($slug,'-price-in-') !== false){
                $slug = strstr($slug,'-price-in-',true);
                $url = strstr(basename($_SERVER['REQUEST_URI']), 'price-in-');
            $urlget = basename($_SERVER['REQUEST_URI']);
        if (preg_match('/\bprice-in-us\b/', $url)) {
            return redirect("mobiles/$slug",301);
        }elseif((preg_match('/\bprice-in-bangladesh\b/', $url))){
            return redirect("mobiles/$slug/price-in-bangladesh",301);
        }elseif((preg_match('/\bprice-in-pakistan\b/', $url))){
            return redirect("mobiles/$slug/price-in-pakistan",301);
        }elseif((preg_match('/\bprice-in-india\b/', $url))){
            return redirect("mobiles/$slug/price-in-india",301);
        }elseif((preg_match('/\bprice-in-myanmar\b/', $url))){
            return redirect("mobiles/$slug/price-in-myanmar",301);
        }elseif((preg_match('/\bprice-in-singapore\b/', $url))){
            return redirect("mobiles/$slug/price-in-singapore",301);
        }elseif((preg_match('/\bprice-in-philippines\b/', $url))){
            return redirect("mobiles/$slug/price-in-philippines",301);
        }elseif((preg_match('/\bprice-in-uae\b/', $url))){
            return redirect("mobiles/$slug/price-in-uae",301);
        }elseif((preg_match('/\bprice-in-saudi-arabia\b/', $url))){
            return redirect("mobiles/$slug/price-in-ksa",301);
        }elseif((preg_match('/\bprice-in-qatar\b/', $url))){
            return redirect("mobiles/$slug/price-in-qatar",301);
        }elseif((preg_match('/\bprice-in-kenya\b/', $url))){
            return redirect("mobiles/$slug/price-in-kenya",301);
        }elseif((preg_match('/\bprice-in-ghana\b/', $url))){
            return redirect("mobiles/$slug/price-in-ghana",301);
        }elseif((preg_match('/\bprice-in-kuwait\b/', $url))){
            return redirect("mobiles/$slug/price-in-kuwait",301);
        }elseif((preg_match('/\bprice-in-australia\b/', $url))){
            return redirect("mobiles/$slug/price-in-australia",301);
        }elseif((preg_match('/\bprice-in-germany\b/', $url))){
            return redirect("mobiles/$slug/price-in-germany",301);
        }else{
            return 'Something wrong';}
            }else{
                
                $agent = new Agent();
                $device = Device::where('slug',$slug)->get();
                if(count($device)>0){
                    foreach($device as $info){
                        $id = $info->id;
                        $price = $info->USD;
                        $bybrand = $info->brand_id;
                    }
                    if(!$price == NULL){
                        if($price <= 100){
                            $high = $price+30;
                            $lowest = $price-30;
                        }elseif($price > 101 && $price <= 500){
                            $high = $price+50;
                            $lowest = $price-50;
                        }elseif($price > 501 && $price <= 1000){
                            $high = $price+200;
                            $lowest = $price-100;
                        }elseif($price > 1001 && $price <= 2000){
                            $high = 2000;
                            $lowest = 1000;
                        }elseif($price > 2001){
                            $high = $price+2000;
                            $lowest = 1500;
                        }else{
                            $high = 500;
                            $lowest = 100;
                        }
                        $similar = Device::select('title','slug','product_image')->whereBetween('USD', ["$lowest", "$high"])->where('slug','!=' ,$slug)->limit(6)->orderby('created_at','desc')->where('cat_id',1)->get();
                    }else{
                        $similar = Device::select('title','slug','product_image')->where('USD',NULL)->where('slug','!=' ,$slug)->limit(6)->orderby('created_at','desc')->where('cat_id',1)->get();
                    }
                    $comments = Comment::where('device_id',$id)->where('status','approved')->orderby('id','desc')->limit(5)->get();
                    $Like = Like::where('device_id',$id)->where('user_id',$request->session()->get('USER_ID'))->get()->count();
                    $more_from_brand = Device::select('title','slug','product_image')->where('brand_id',$bybrand)->limit(6)->orderby('created_at','desc')->where('slug','!=' ,$slug)->where('cat_id',1)->get();
                    DB::table('devices')->where('slug',$slug)->increment('Views');
                    $affiliate = Affiliate::where('device_id',$id)->get();
                    if($agent->isMobile() && !$agent->isTablet()){
                        return view('mobile.pages.single',compact('device'))->with(compact('similar'))->with(compact('more_from_brand'))->with(compact('affiliate'))->with(compact('Like'))->with(compact('comments'));
                    }else{
                        $LikeCount = Like::where('device_id',$id)->get()->count();
                        return view('desktop.pages.single',compact('device'))->with(compact('similar'))->with(compact('more_from_brand'))->with(compact('affiliate'))->with(compact('Like'))->with(compact('LikeCount'))->with(compact('comments'));
                    }
                }else{return redirect('/');}
                        }
        }
/*
==================================================
                    Sitemap
==================================================
*/
        public function sitemap(){
            $country = Country::select('CountrySlug')->get();
            return response()->view('sitemap.sitemap',compact('country'))->header('Content-Type', 'text/xml');
        }
        public function sitemapDevice(){
            $device = Device::select('slug','updated_at')->get();
            return response()->view('sitemap.sitemap-device',compact('device'))->header('Content-Type', 'text/xml');
        }
        public function sitemapCountry(Request $request){
            $country = Country::where('CountrySlug',$request->country)->get();
            if(count($country) > 0){
                foreach($country as $item){
                    $slug = $item->CountrySlug;
                }
                $device = Device::select('slug','updated_at')->get();
                return response()->view('sitemap.sitemap-device',compact('device'))->header('Content-Type', 'text/xml')->header('country',$slug);
            }else{
                return redirect()->back();
            }
           
        }
        public function articleSitemap(){
            $articles = article::all();
           return response()->view('sitemap.sitemap-article',compact('articles'))->header('Content-Type', 'text/xml');
        }

        public function storieSitemap(){
            $device = Device::select('slug','updated_at')->where('cat_id',1)->get();
            return response()->view('sitemap.stories',compact('device'))->header('Content-Type', 'text/xml');
        }
/*
==================================================
                    RSS FEED
==================================================
*/
public function RssFeed(){
    $device =  Device::select('slug','updated_at','title','product_image','created_at','id')->orderby('id','desc')->limit(50)->get();
    return response()->view('feed.feed',compact('device'))->header('Content-Type', 'text/xml');
}
public function RssFeedCT(Request $request){
    $country = Country::where('CountrySlug',$request->country)->get();
    if(count($country) > 0){
        foreach($country as $item){
            $slug = $item->CountrySlug;
        }
        $device = Device::select('slug','updated_at','title','product_image','created_at','id')->orderby('id','desc')->limit(50)->get();
        return response()->view('feed.feed',compact('device'))->header('Content-Type', 'text/xml')->header('country',$slug);
    }else{
        return redirect()->back();
    }
}
public function storiesFeed(){
    $device =  Device::select('slug','updated_at','title','product_image','created_at','id')->orderby('id','desc')->where('cat_id',1)->limit(50)->get();
    return response()->view('feed.stories',compact('device'))->header('Content-Type', 'text/xml');
}
/*
==================================================
                    Article
==================================================
*/
        public function article($slug){
            $agent = new Agent;
            $articles = article::where('slug',$slug)->get();
            $devices = Device::select('title','slug','product_image')->orderby('updated_at')->where('cat_id',1)->limit(6)->get();
            $upcoming = Device::select('title','slug','product_image')->orderby('updated_at')->where('cat_id',2)->limit(6)->get();
            if(count($articles) > 0){

                foreach($articles as $getcat){
                    $catName = $getcat->category;
                    $id = $getcat->id;
                }
                $articlesRelated = article::where('category',$catName)->where('id','!=',$id)->orderby('id','desc')->limit(5)->get();
                DB::table('articles')->where('slug',$slug)->increment('Views');
                if($agent->isMobile() && !$agent->isTablet()){
                    return view('mobile.pages.article',compact('articles'),compact('devices'))->with(compact('articlesRelated'));
                }else{
                    return view('desktop.pages.article',compact('articles'),compact('devices'))->with(compact('upcoming'))->with(compact('articlesRelated'));
                }
                
            }else{
                return redirect('/');
            }
           
        }
/*
==================================================
                    Web Stories
==================================================
*/
        public function stories($slug){
            $device = Device::where('slug',$slug)->get();
            if(count($device) > 0){
                return view('pages.stories',compact('device'));
            }else{
                return redirect('/');
            }
            
        }

}