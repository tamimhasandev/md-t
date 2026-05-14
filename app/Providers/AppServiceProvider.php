<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Brands;
use App\Models\Device;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(){
        Paginator::useBootstrap();
        $devices = Device::select('title','slug','product_image')->where('cat_id',1)->orderby('updated_at','desc')->limit(5)->get();

        $brands = Brands::limit(36)->get();
        View::share('all_brand',$brands);
        View::share('recent',$devices);
    }
}
