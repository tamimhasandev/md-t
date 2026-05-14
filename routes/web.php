<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ViewController;
use App\Http\Controllers\BackendController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// RSS Feed
Route::get('/feed',[ViewController::class,'RssFeed']);
Route::get('/feed/stories',[ViewController::class,'storiesFeed']);
Route::get('/feed/{country}',[ViewController::class,'RssFeedCT']);
// Sitemaps
Route::get('/sitemap.xml',[ViewController::class,'sitemap']);
Route::get('/sitemap/articles.xml',[ViewController::class,'articleSitemap']);
Route::get('/sitemap/device.xml',[ViewController::class,'sitemapDevice']);
Route::get('/sitemap/stories.xml',[ViewController::class,'storieSitemap']);
Route::get('/sitemap/{country}.xml',[ViewController::class,'sitemapCountry']);
// MINIFIRE MIDDLEWARE
Route::group(['middleware'=>'Minifier'],function(){
    //Index
    Route::get('/',[ViewController::class,'index']); 
    //Index
    Route::get('/web-stories/{slug}',[ViewController::class,'stories']);
    //Article
Route::get('/article/{slug}',[ViewController::class,'article']);

//Brands
Route::get('/brands',[ViewController::class,'allbrands']);
//Redirect
Route::get('/buy/{link}',[ViewController::class,'short_redirect']);
Route::get('/brand/{brandname}',[ViewController::class,'devicebybrand']);
Route::get('/live',[ViewController::class,'livesearch'])->name('live_search');
Route::get('/search',[ViewController::class,'search'])->name('search');
//Compre
Route::get('/compare',[ViewController::class,'compare']);
Route::get('/compare/search',[ViewController::class,'compare_search'])->name('compare_search');
Route::get('/compare/device',[ViewController::class,'compare_device'])->name('compare_device');
Route::get('/compare/device/mobile-v',[ViewController::class,'compare_device_mobile_v'])->name('compare_device_mobile_v');
//Single
Route::get('/mobiles/{slug}/price-in-{country}',[ViewController::class,'device_by_country']);
Route::get('/mobiles/{slug}',[ViewController::class,'single']);
Route::get('/mobiles/{slug}/images',[ViewController::class,'device_images']);
Route::get('/finder',function(){
    return "Finder Coming Soon";});
// Pages
Route::get('/about/',function (){ return view('pages.about');});
Route::get('/privacy/',function (){ return view('pages.privacy');});
Route::get('/contact/',function (){ return view('pages.contact');});
Route::get('/ads/',function (){ return view('pages.advertise');});

 });

/*
=============================================================
                            USER AREA
=============================================================
*/
Route::get('/user/login',[UserController::class,'index']);
Route::get('/user/loginwith/google',[UserController::class,'loginWithGoogle'])->name('google.login');
Route::get('/user/loginwith/google/callback',[UserController::class,'googleCallback']);
Route::post('/user/login',[UserController::class,'logincheck'])->name('login');
Route::post('/user/singup',[UserController::class,'userstore'])->name('singup');
Route::get('/user/singup',[UserController::class,'singup']);
Route::get('/user/forgot-password',[UserController::class,'forgot']);
Route::post('/user/like/store',[BackendController::class,'likeStore'])->name('like.store');
Route::post('/user/comment/store',[BackendController::class,'commentStore'])->name('comment.store');

Route::group(['middleware'=>'user_auth'],function(){
    Route::get('/user/logout',function(){
        session()->forget('USER_LOGIN');
        session()->forget('USER_EMAIL');
        session()->forget('USER_ID');
        return redirect('/');
    });
Route::get('/user/profile',[UserController::class,'profile']);
});
/*
=============================================================
                            ADIMN AREA
=============================================================
*/

Route::get('/exe/admin',function(){
    return view('admin.pages.dashboard');
});
//Route::get('/admin/store',[AdminController::class,'adminUP']);
Route::get('/exe/login',[AdminController::class,'login']);
Route::post('/exe/login',[AdminController::class,'login_check'])->name('admin.login');

Route::group(['middleware'=>'admin_auth'],function(){
    Route::get('/exe/logout', function(){
        session()->forget('ADMIN_X_LOGIN');
        session()->forget('ADMIN_X_EMAIL');
        return redirect('/exe/login');
    });
    //Pages
    Route::get('/exe/image/search',[BackendController::class,'img_search'])->name('img.search');
    Route::post('/exe/image/dropzone',[BackendController::class,'img_dropzone'])->name('img.dropzone');
    Route::get('/exe/dashboard',[BackendController::class,'dashboard']);
    Route::get('/exe/add-device',[BackendController::class,'add_device']);
    Route::post('/exe/add-device',[BackendController::class,'device_pub'])->name('device.pub');
    Route::get('/exe/manage-device',[BackendController::class,'device_manage']);
    Route::get('/exe/device-edit/{id}',[BackendController::class,'device_edit']);
    Route::post('/exe/device-edit/pub',[BackendController::class,'device_edit_pub'])->name('edit.pub');
    Route::get('/exe/manage-device/seach',[BackendController::class,'device_search'])->name('device.search');
    Route::get('/exe/device-delete/{id}',[BackendController::class,'delete_device']);
    Route::get('/exe/device-clone/{id}',[BackendController::class,'clone_device']);
    //Brand
    Route::get('/exe/add-brands',[BackendController::class,'add_brand']);
    Route::get('/exe/manage-brands',[BackendController::class,'manage_brand']);
    Route::post('/exe/add-brands',[BackendController::class,'brand_store'])->name('insert.brand');
    //Category
    Route::get('/exe/manage-cat',[BackendController::class,'manage_cat']);
    // Affiliate
    Route::get('/exe/affiliates/manage',[BackendController::class,'affiliateManage']);
    Route::get('/exe/affiliate/{id}',[BackendController::class,'affiliate']);
    Route::get('/exe/toplink',[BackendController::class,'toplink']);
    Route::delete('/exe/affiliate/delete',[BackendController::class,'affiliate_delete'])->name('affiliate.delete');
    Route::post('/exe/affiliate/store',[BackendController::class,'affiliate_store'])->name('affiliate.store');
    // Country 
    Route::get('/exe/add-country',[BackendController::class,'add_country']);
    Route::get('/exe/manage-country',[BackendController::class,'manage_country']);
    Route::get('/exe/edit-country/{id}',[BackendController::class,'edit_country']);
    Route::post('/exe/edit-country/pub',[BackendController::class,'edit_country_pub'])->name('update.country');
    Route::post('/exe/add-country',[BackendController::class,'country_store'])->name('insert.country');
    //Comments
    Route::get('/exe/comments/approved',[BackendController::class,'commentsApproved']);
    Route::get('/exe/comments',[BackendController::class,'comments']);
    Route::delete('/exe/comments/delete',[BackendController::class,'commentsDelete'])->name('comment.delete');
    Route::post('/exe/comments/update',[BackendController::class,'commentsUpdate'])->name('comment.update');
    // Articles
    Route::get('/exe/add/article',[BackendController::class,'addArticle']);
    Route::get('/exe/manage/article',[BackendController::class,'manageArticle']);
    Route::get('exe/manage/edit-article/{id}',[BackendController::class,'editArticle']);
    Route::post('exe/manage/edit-article/push',[BackendController::class,'editArticlePush'])->name('edit.push');
    Route::post('/exe/add/article/pub',[BackendController::class,'pushArticle'])->name('article.push');
    Route::get('/exe/article-delete/{id}',[BackendController::class,'deleteArticle']);
//Ck Editor
    Route::post('/exe/ck/imageupload',[BackendController::class,'ckupload'])->name('ckupload');
});