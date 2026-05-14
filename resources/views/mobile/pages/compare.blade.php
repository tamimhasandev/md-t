@extends('mobile.layout')
@section('title')
    {{ config('app.name') }} - {{ 'Compare' }}
@endsection
@section('content')
<h1 class="brand-title">{{ "Compare Device" }} </h1>
@if (isset($deviceFslug))
@foreach ($deviceFslug as $menualCompare)
<div class="compare">
    <div class="compare-device">
        <div class="compare-items">
            <div class="compare-left-item">
                
                <div id="left-plus" class="add-device-wrapper none">
                    <svg class="add-icon" viewBox="0 0 24 24" style="width:45px; margin-bottom:3px; fill: #555555;"><path d="M17,13H13V17H11V13H7V11H11V7H13V11H17M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path></svg>
                <span>Add Device</span>
                </div>
                <div class="compare-device-show gnt1 block">
                    <a class="left-link" href="{{ url('/mobiles') }}/{{ $menualCompare->slug }}">
                        <img class="left-img" src="{{ asset('/uploads') }}/{{ $menualCompare->product_image }}">
                    </a>
                    <span class="left-title">{{ $menualCompare->title }}</span>
                    <svg id="cross-left" class="icon-cross" viewBox="0 0 24 24" style="width:19px;"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
                </div>
            </div>
            <div class="compare-right-item">
                
                <div id="right-plus" class="add-device-wrapper">
                <svg class="add-icon" viewBox="0 0 24 24" style="width:45px; margin-bottom:3px; fill: #555555;"><path d="M17,13H13V17H11V13H7V11H11V7H13V11H17M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path></svg>
                <span>Add Device</span>
                </div>
                <div class="compare-device-show gnt2">
                    <a class="right-link" href="#">
                        <img class="right-img" src="">
                    </a>
                    <span class="right-title"></span>
                    <svg id="cross-right" class="icon-cross" viewBox="0 0 24 24" style="width:19px;"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
                </div>
            </div>
            <small class="vs-text">vs</small>
        </div>
    </div>
    <div class="device-search">
        <div class="sm-popup">
            <svg class="icon-close" viewBox="0 0 24 24" style="width:35px;fill:white;"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
            <span>Add Device To Comparison</span>
        </div>
        <div class="search-content">
            <div class="search-content-wrapper">
                <div style="padding: 8px 0;color: var(--header-color);">Search or select a device and it'll be added to comparison.</div>
                <div class="sm-search-input">
                    <input id="m-search" type="text" class="mobile-search" placeholder="Search">
                </div>
                <div class="compare-search-res">
                    <ul class="compare-seach-items">
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <table class="compare-table">
        <tbody>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Device Type</h5></td>
            </tr>
            <tr>
                <td class="1st-Device-Type">{{ $menualCompare->DeviceType }}</td>
                <td class="2st-Device-Type"></td>
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Model</h5></td>
            </tr>
            <tr>
                <td class="1st-Model">{{ $menualCompare->DeviceModel }}</td>
                <td class="2st-Model"></td>
               
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Availability</h5></td>
            </tr>
            
            <tr>
                <td class="1st-Availability">{{ $menualCompare->Availability }}</td>
                <td class="2st-Availability"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Released</h5></td>
            </tr>
            <tr>
                <td class="1st-Released">{{ $menualCompare->Released }}</td>
                <td class="2st-Released"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>2G Bands</h5></td>
            </tr>
             <tr>
                 <td class="1st-2g">{{ $menualCompare->towGNetwork }}</td>
                 <td class="2st-2g"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>3G Bands</h5></td>
            </tr>
             <tr>
                 <td class="1st-3g">{{ $menualCompare->threeGNetwork }}</td>
                 <td class="2st-3g"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>4G Bands</h5></td>
            </tr>
             <tr>
                <td class="1st-4g">{{ $menualCompare->fourGNetwork }}</td>
                <td class="2st-4g"></td>
                
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>5G Bands</h5></td>
            </tr>
             <tr>
                 <td class="1st-5g">{{ $menualCompare->fiveNetwork }}</td>
                 <td class="2st-5g"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Speed</h5></td>
            </tr>
             <tr>
                <td class="1st-Speed">{{ $menualCompare->Speed }}</td>
                <td class="2st-Speed"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>GPRS</h5></td>
            </tr>
            <tr>
                <td class="1st-GPRS">{{ $menualCompare->GPRS }}</td>
                <td class="2st-GPRS"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>EDGE</h5></td>
            </tr>
            <tr>
                <td class="1st-EDGE">{{ $menualCompare->EDGE }}</td>
                <td class="2st-EDGE"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Operating System</h5></td>
            </tr>
             <tr>
                 <td class="1st-os">{{ $menualCompare->OperatingSystem }}</td>
                 <td class="2st-os"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Chipset</h5></td>
            </tr>
             <tr>
                 <td class="1st-Chipset">{{ $menualCompare->Chipset }}</td>
                 <td class="2st-Chipset"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>CPU</h5></td>
            </tr>
             <tr>
                 <td class="1st-CPU">{{ $menualCompare->CPU }}</td>
                 <td class="2st-CPU"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>GPU</h5></td>
            </tr>
             <tr>
                 <td class="1st-GPU">{{ $menualCompare->GPU }}</td>
                 <td class="2st-GPU"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>RAM</h5></td>
            </tr>
             <tr>
                 <td class="1st-RAM">{{ $menualCompare->RAM }}</td>
                 <td class="2st-RAM"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Storage</h5></td>
            </tr>
             <tr>
                 <td class="1st-Storage">{{ $menualCompare->Storage }}</td>
                 <td class="2st-Storage"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Card Slot</h5></td>
            </tr>
             <tr>
                 <td class="1st-Card-Slot">{{ $menualCompare->CardSlot }}</td>
                 <td class="2st-Card-Slot"></td>  
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Dimensions</h5></td>
            </tr>
             <tr>
                 <td class="1st-Dimensions">{{ $menualCompare->Dimensions }}</td>
                 <td class="2st-Dimensions"></td>  
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Weight</h5></td>
            </tr>
             <tr>
                 <td class="1st-Weight">{{ $menualCompare->Weight }}</td>
                 <td class="2st-Weight"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Colors</h5></td>
            </tr>
             <tr>
                 <td class="1st-Colors">{{ $menualCompare->Colors }}</td>
                 <td class="2st-Colors"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Body Material</h5></td>
            </tr>
             <tr>
                 <td class="1st-Body-Material">{{ $menualCompare->BodyMaterial }}</td>
                 <td class="2st-Body-Material"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>SIMs</h5></td>
            </tr>
             <tr>
                 <td class="1st-SIMs">{{ $menualCompare->SIMs }}</td>
                 <td class="2st-SIMs"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Water Dust</h5></td>
            </tr>
             <tr>
                 <td class="1st-Water-Dust">{{ $menualCompare->WaterDust }}</td>
                 <td class="2st-Water-Dust"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Size</h5></td>
            </tr>
             <tr>
                 <td class="1st-Size">{{ $menualCompare->Size }}</td>
                 <td class="2st-Size"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Type</h5></td>
            </tr>
             <tr>
                 <td class="1st-Display-Type">{{ $menualCompare->DisplayType }}</td>
                 <td class="2st-Display-Type"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Resolution</h5></td>
            </tr>
             <tr>
                 <td class="1st-Resolution">{{ $menualCompare->Resolution }}</td>
                 <td class="2st-Resolution"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Pixel Density</h5></td>
            </tr>
             <tr>
                 <td class="1st-Pixel-Density">{{ $menualCompare->PixelDensity }}</td>
                 <td class="2st-Pixel-Density"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Multitouch</h5></td>
            </tr>
             <tr>
                <td class="1st-Multitouch">{{ $menualCompare->Multitouch }}</td>
                <td class="2st-Multitouch"></td>
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Protection</h5></td>
            </tr>
            <tr>
                <td class="1st-Display-Protection">{{ $menualCompare->DisplayProtection }}</td>
                <td class="2st-Display-Protection"></td>
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Back Camera</h5></td>
            </tr>
            <tr>
                <td class="1st-Back-Camera">{{ $menualCompare->BackCamera }}</td>
                <td class="2st-Back-Camera"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Features</h5></td>
            </tr>
            <tr>
                <td class="1st-Features">{{ $menualCompare->Features }}</td>
                <td class="2st-Features"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Video</h5></td>
            </tr>
            <tr>
                <td class="1st-Video">{{ $menualCompare->Video }}</td>
                <td class="2st-Video"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Front Camera</h5></td>
            </tr>
            <tr>
                <td class="1st-Front">{{ $menualCompare->Front }}</td>
                <td class="2st-Front"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Battery Type</h5></td>
            </tr>
            <tr>
                <td class="1st-Battery-Type">{{ $menualCompare->BatteryType }}</td>
                <td class="2st-Battery-Type"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Capacity</h5></td>
            </tr>
            <tr>
                <td class="1st-Capacity">{{ $menualCompare->Capacity }}</td>
                <td class="2st-Capacity"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Placement</h5></td>
            </tr>
            <tr>
                <td class="1st-Placement">{{ $menualCompare->Placement }}</td>
                <td class="2st-Placement"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Talk Time</h5></td>
            </tr>
            <tr>
                <td class="1st-Talk-Time">{{ $menualCompare->TalkTime }}</td>
                <td class="2st-Talk-Time"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Stand By</h5></td>
            </tr>
            <tr>
                <td class="1st-Stand-By">{{ $menualCompare->StandBy }}</td>
                <td class="2st-Stand-By"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Fast Charging</h5></td>
            </tr>
            <tr>
                <td class="1st-Fast-Charging">{{ $menualCompare->FastCharging }}</td>
                <td class="2st-Fast-Charging"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Wireless Charging</h5></td>
            </tr>
            <tr>
                <td class="1st-Wireless-Charging">{{ $menualCompare->WirelessCharging }}</td>
                <td class="2st-Wireless-Charging"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Sound</h5></td>
            </tr>
            <tr>
                <td class="1st-Sound">{{ $menualCompare->Sound }}</td>
                <td class="2st-Sound"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Sensors</h5></td>
            </tr>
            <tr>
                <td class="1st-Sensors">{{ $menualCompare->Sensors }}</td>
                <td class="2st-Sensors"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Bluetooth</h5></td>
            </tr>
            <tr>
                <td class="1st-Bluetooth">{{ $menualCompare->Bluetooth }}</td>
                <td class="2st-Bluetooth"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>GPS</h5></td>
            </tr>
            <tr>
                <td class="1st-GPS">{{ $menualCompare->GPS }}</td>
                <td class="2st-GPS"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>USB</h5></td>
            </tr>
            <tr>
                <td class="1st-USB">{{ $menualCompare->USB }}</td>
                <td class="2st-USB"></td>
               
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Wi Fi</h5></td>
            </tr>
            <tr>
                <td class="1st-Wi-Fi">{{ $menualCompare->WiFi }}</td>
                <td class="2st-Wi-Fi"></td>
               
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>NFC</h5></td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f2f3;">
                <td class="1st-NFC">{{ $menualCompare->NFC }}</td>
                <td class="2st-NFC"></td>
            </tr>
        </tbody>
    </table>
</div>
@endforeach
@else
<div class="compare">
    <div class="compare-device">
        <div class="compare-items">
            <div class="compare-left-item">
                <div id="left-plus" class="add-device-wrapper">
                    <svg class="add-icon" viewBox="0 0 24 24" style="width:45px; margin-bottom:3px; fill: #555555;"><path d="M17,13H13V17H11V13H7V11H11V7H13V11H17M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path></svg>
                <span>Add Device</span>
                </div>
                <div class="compare-device-show gnt1">
                    <a class="left-link" href="#">
                        <img class="left-img" src="">
                    </a>
                    <span class="left-title"></span>
                    <svg id="cross-left" class="icon-cross" viewBox="0 0 24 24" style="width:19px;"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
                </div>
            </div>
            <div class="compare-right-item">
                <div id="right-plus" class="add-device-wrapper">
                <svg class="add-icon" viewBox="0 0 24 24" style="width:45px; margin-bottom:3px; fill: #555555;"><path d="M17,13H13V17H11V13H7V11H11V7H13V11H17M12,2A10,10 0 0,0 2,12A10,10 0 0,0 12,22A10,10 0 0,0 22,12A10,10 0 0,0 12,2Z"></path></svg>
                <span>Add Device</span>
                </div>
                <div class="compare-device-show gnt2">
                    <a class="right-link" href="#">
                        <img class="right-img" src="">
                    </a>
                    <span class="right-title"></span>
                    <svg id="cross-right" class="icon-cross" viewBox="0 0 24 24" style="width:19px;"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
                </div>
            </div>
            <small class="vs-text">vs</small>
        </div>
    </div>
    <div class="device-search">
        <div class="sm-popup">
            <svg class="icon-close" viewBox="0 0 24 24" style="width:35px;fill:white;"><path d="M19,6.41L17.59,5L12,10.59L6.41,5L5,6.41L10.59,12L5,17.59L6.41,19L12,13.41L17.59,19L19,17.59L13.41,12L19,6.41Z"></path></svg>
            <span>Add Device To Comparison</span>
        </div>
        <div class="search-content">
            <div class="search-content-wrapper">
                <div style="padding: 8px 0;color: var(--header-color);">Search or select a device and it'll be added to comparison.</div>
                <div class="sm-search-input">
                    <input id="m-search" type="text" class="mobile-search" placeholder="Search">
                </div>
                <div class="compare-search-res">
                    <ul class="compare-seach-items">
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <table class="compare-table">
        <tbody>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Device Type</h5></td>
            </tr>
            <tr>
                <td class="1st-Device-Type"></td>
                <td class="2st-Device-Type"></td>
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Model</h5></td>
            </tr>
            <tr>
                <td class="1st-Model"></td>
                <td class="2st-Model"></td>
               
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Availability</h5></td>
            </tr>
            
            <tr>
                <td class="1st-Availability"></td>
                <td class="2st-Availability"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Released</h5></td>
            </tr>
            <tr>
                <td class="1st-Released"></td>
                <td class="2st-Released"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>2G Bands</h5></td>
            </tr>
             <tr>
                 <td class="1st-2g"></td>
                 <td class="2st-2g"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>3G Bands</h5></td>
            </tr>
             <tr>
                 <td class="1st-3g"></td>
                 <td class="2st-3g"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>4G Bands</h5></td>
            </tr>
             <tr>
                <td class="1st-4g"></td>
                <td class="2st-4g"></td>
                
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>5G Bands</h5></td>
            </tr>
             <tr>
                 <td class="1st-5g"></td>
                 <td class="2st-5g"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Speed</h5></td>
            </tr>
             <tr>
                <td class="1st-Speed"></td>
                <td class="2st-Speed"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>GPRS</h5></td>
            </tr>
            <tr>
                <td class="1st-GPRS"></td>
                <td class="2st-GPRS"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>EDGE</h5></td>
            </tr>
            <tr>
                <td class="1st-EDGE"></td>
                <td class="2st-EDGE"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Operating System</h5></td>
            </tr>
             <tr>
                 <td class="1st-os"></td>
                 <td class="2st-os"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Chipset</h5></td>
            </tr>
             <tr>
                 <td class="1st-Chipset"></td>
                 <td class="2st-Chipset"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>CPU</h5></td>
            </tr>
             <tr>
                 <td class="1st-CPU"></td>
                 <td class="2st-CPU"></td>
                 
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>GPU</h5></td>
            </tr>
             <tr>
                 <td class="1st-GPU"></td>
                 <td class="2st-GPU"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>RAM</h5></td>
            </tr>
             <tr>
                 <td class="1st-RAM"></td>
                 <td class="2st-RAM"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Storage</h5></td>
            </tr>
             <tr>
                 <td class="1st-Storage"></td>
                 <td class="2st-Storage"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Card Slot</h5></td>
            </tr>
             <tr>
                 <td class="1st-Card-Slot"></td>
                 <td class="2st-Card-Slot"></td>  
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Dimensions</h5></td>
            </tr>
             <tr>
                 <td class="1st-Dimensions"></td>
                 <td class="2st-Dimensions"></td>  
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Weight</h5></td>
            </tr>
             <tr>
                 <td class="1st-Weight"></td>
                 <td class="2st-Weight"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Colors</h5></td>
            </tr>
             <tr>
                 <td class="1st-Colors"></td>
                 <td class="2st-Colors"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Body Material</h5></td>
            </tr>
             <tr>
                 <td class="1st-Body-Material"></td>
                 <td class="2st-Body-Material"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>SIMs</h5></td>
            </tr>
             <tr>
                 <td class="1st-SIMs"></td>
                 <td class="2st-SIMs"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Water Dust</h5></td>
            </tr>
             <tr>
                 <td class="1st-Water-Dust"></td>
                 <td class="2st-Water-Dust"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Size</h5></td>
            </tr>
             <tr>
                 <td class="1st-Size"></td>
                 <td class="2st-Size"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Type</h5></td>
            </tr>
             <tr>
                 <td class="1st-Display-Type"></td>
                 <td class="2st-Display-Type"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Resolution</h5></td>
            </tr>
             <tr>
                 <td class="1st-Resolution"></td>
                 <td class="2st-Resolution"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Pixel Density</h5></td>
            </tr>
             <tr>
                 <td class="1st-Pixel-Density"></td>
                 <td class="2st-Pixel-Density"></td>
             </tr>
             <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Multitouch</h5></td>
            </tr>
             <tr>
                <td class="1st-Multitouch"></td>
                <td class="2st-Multitouch"></td>
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Display Protection</h5></td>
            </tr>
            <tr>
                <td class="1st-Display-Protection"></td>
                <td class="2st-Display-Protection"></td>
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Back Camera</h5></td>
            </tr>
            <tr>
                <td class="1st-Back-Camera"></td>
                <td class="2st-Back-Camera"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Features</h5></td>
            </tr>
            <tr>
                <td class="1st-Features"></td>
                <td class="2st-Features"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Video</h5></td>
            </tr>
            <tr>
                <td class="1st-Video"></td>
                <td class="2st-Video"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Front Camera</h5></td>
            </tr>
            <tr>
                <td class="1st-Front"></td>
                <td class="2st-Front"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Battery Type</h5></td>
            </tr>
            <tr>
                <td class="1st-Battery-Type"></td>
                <td class="2st-Battery-Type"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Capacity</h5></td>
            </tr>
            <tr>
                <td class="1st-Capacity"></td>
                <td class="2st-Capacity"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Placement</h5></td>
            </tr>
            <tr>
                <td class="1st-Placement"></td>
                <td class="2st-Placement"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Talk Time</h5></td>
            </tr>
            <tr>
                <td class="1st-Talk-Time"></td>
                <td class="2st-Talk-Time"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Stand By</h5></td>
            </tr>
            <tr>
                <td class="1st-Stand-By"></td>
                <td class="2st-Stand-By"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Fast Charging</h5></td>
            </tr>
            <tr>
                <td class="1st-Fast-Charging"></td>
                <td class="2st-Fast-Charging"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Wireless Charging</h5></td>
            </tr>
            <tr>
                <td class="1st-Wireless-Charging"></td>
                <td class="2st-Wireless-Charging"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Sound</h5></td>
            </tr>
            <tr>
                <td class="1st-Sound"></td>
                <td class="2st-Sound"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Sensors</h5></td>
            </tr>
            <tr>
                <td class="1st-Sensors"></td>
                <td class="2st-Sensors"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Bluetooth</h5></td>
            </tr>
            <tr>
                <td class="1st-Bluetooth"></td>
                <td class="2st-Bluetooth"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>GPS</h5></td>
            </tr>
            <tr>
                <td class="1st-GPS"></td>
                <td class="2st-GPS"></td>
                
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>USB</h5></td>
            </tr>
            <tr>
                <td class="1st-USB"></td>
                <td class="2st-USB"></td>
               
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>Wi Fi</h5></td>
            </tr>
            <tr>
                <td class="1st-Wi-Fi"></td>
                <td class="2st-Wi-Fi"></td>
               
            </tr>
            <tr class="specs-title" colspan="4">
                <td colspan="4"><h5>NFC</h5></td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f2f3;">
                <td class="1st-NFC"></td>
                <td class="2st-NFC"></td>
            </tr>
        </tbody>
    </table>
</div>
@endif
<script class="type="rocketload"">
    let COMPARE = true;
    const COMPARE_SEARCH_MOBILE = "{{ route('compare_device_mobile_v') }}";
    const COMPARE_DEVICE = "{{ route('compare_device') }}";
</script>
<script type="rocketload" src="{{ asset('mobile/ajax.js') }}"></script>
@endsection
@section('head')
<style>
    .gnt1,.gnt2{
        display: none;
    }
    svg.icon-cross {
    position: absolute;
    top: -13px;
    right: 0;
}
.compare-device-show >a {display: block;}
.compare-device-show >a>img {width: 51%;}
.compare-device-show {position: relative;}
/* .compare-device-show >span {
    display: block;
    font-size: 13px;
    font-family: system-ui;
    font-weight: 400;
    text-align: left;
    position: absolute;
    bottom: -22px;
    left: 7px;
    width: 95%;
    color: var(--header-color);
} */
span.right-title,span.left-title {
    font-size: 14px;
}

    small.vs-text {
    display: block;
    position: absolute;
    top: 50%;
    left: 50%;
    font-size: 16px;
    font-weight: 500;
    font-family: inherit;
    padding: 6px 8px;
    border-radius: 50%;
    background: #eee;
    margin: -24px 0 0 -16px;
}
.add-device-wrapper > span {
    display: block;
    width: 100%;
}
    .open-popup{
    z-index: 32 !important;
    opacity: 1 !important;
    transform: scaleY(1) !important;
    top: 125px !important;
    bottom: 0px !important;
    }
    .device-search {
    background: hsl(207,100%,98%);
    box-shadow: 0 7px 7px 7px #0000004d;
    position: fixed;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 11;
    opacity: 0;
    transform: scaleY(0);
    transform-origin: bottom;
    will-change: transform;
    display: flex;
    flex-direction: column;
    max-height: 90%;
    transition: .2s;
}

.sm-popup {
    display: flex;
    align-items: center;
    background: var(--link-color);
    color: #fff;
    z-index: 3;
    flex: 0;
    padding: 8px 5px;
}

.sm-popup > span {
    flex: 1;
    padding: 0 12px;
    font-size: 16px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.search-content {
    display: flex;
    flex-direction: column;
    flex: 1;
}

.search-content-wrapper {
    background: white;
    padding: 12px;
    flex: 1 1 0%;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.sm-search-input {
    width: 100%;
    max-width: 600px;
}

input.mobile-search {
    display: block;
    padding: 7px 10px;
    border: 1px solid #d2d2d2;
    border-top-color: silver;
    color: #000;
    width: 94%;
    font-size: 14px;
    line-height: 21px;
    max-height: 300px;
    border-radius: 3px;
    font-family: inherit;
    outline: 0;
}
ul.compare-seach-items > li > img {
    width: 40px;
    float: left;
    pointer-events: none;
}

.meta-compare > span {
    display: block;
    font-size: 13px;
    margin-bottom: 4px;
    color: var(--specs-color);
    pointer-events: none;
}
.meta-compare>span:first-child {
    margin-bottom: 10px;
    font-size: 14px;
    color: var(--header-color);
}
.meta-compare {
    margin-left: 50px;
    margin-top: 0px;
}

ul.compare-seach-items > li {
    overflow: hidden;
    border-bottom: 1px solid #e2e2e2;
    padding-bottom: 5px;
    margin-bottom: 5px;
}
.compare-search-res {
    overflow: auto;
    margin-top: 10px;
    flex: 1;
}
.compare-left-item, .compare-right-item > span {
    font-family: 'Specs';
    font-size: 15px;
}
.compare-left-item{
    border-right: 1px solid #eeeeee;
}
.compare-items {
    display: flex;
    width: 100%;
    position: relative;
    border-top: 1px solid #eee;
}
.compare-left-item,.compare-right-item {
    display: flex;
    flex-direction: column;
    justify-content: center;
    text-align: center;
    padding: 1.1429rem 0;
    min-height: 154px;
    cursor: pointer;
    width: 50%;
    background: white;
}
    table.compare-table {
      position: relative;
      width: 100%;
      border-collapse: collapse;
      font-size: 13px;
      margin-bottom: 0;
      /* table-layout: fixed; */
    }
    
table.compare-table > tbody > tr > td {
    width: 50%;
    max-width: 50%;
    border: 1px solid #f1f2f3;
    display: table-cell;
    color: #373a3d;
    border-bottom: none;
    position: relative;
    font: 14px Specs, Arial;
    vertical-align: middle;
    padding: 8px 0px 8px 7px;
    line-height: 1.4;
    background: #fff;
    word-break: break-word;
    text-align: center;
    }
    .compare {
      margin-top: 15px;
      overflow: hidden;
    }
    table.compare-table > tbody > tr > td:first-child > h5 {
      color: #6c6c6c;
    }

    tr.specs-title>td {
    padding: 3px !important;
    background: #f7f9fa !important;
}
    </style>
@endsection
@section('script')
    <script type="rocketload"> compare()</script>
@endsection
@section('meta')
<meta name="description" content="Compare the latest mobile phone models, specs and prices with our easy-to-use mobile phone comparison tool. Find your perfect phone today!">
@endsection