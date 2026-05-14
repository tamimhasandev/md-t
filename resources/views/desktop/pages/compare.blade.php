@extends('desktop.layout')
@section('deskbg')
<style type="text/css">
.review-box::after {
    filter: none;
    background-repeat: no-repeat;
    background-size: cover;
    background-position: bottom;
    background-image: url({{ asset('images/compare-device.jpeg') }});
    }
 </style>
 @endsection
 @section('title')
    {{ config('app.name') }} - {{ "Compare" }}
@endsection
@section('head')
<style>
table.compare-table {
  position: relative;
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
  margin-bottom: 0;
  table-layout: fixed;
}

table.compare-table > tbody > tr > td {
  width: 25%;
  border: 1px solid #f1f2f3;
  display: table-cell;
  padding: 5px;
  color: #373a3d;
  border-bottom: none;
  position: relative;
  font: 15px Specs, Arial;
  vertical-align: middle;
  overflow-wrap: break-word;
}
.device-info {
    text-align: center;
}
table.compare-table > tbody > tr > td:first-child {
  background: #f7f8f9;
  width: 20%;
  vertical-align: middle;
  font-weight: 500;
  font-size: 14px;
  font-family: system-ui;
  color: #727374;
}
.compare-x {
  width: 85%;
  left: 5px;
  top: 51.75px;
  border: 1px solid #f6f6f6;
  position: absolute;
  z-index: 1;
  background: #ffffff;
  border-radius: 3px;
}
.compare-devices {
  position: relative;
  padding-bottom: 10px;
}

.device-search > input {
  outline: 0;
  padding: 5px 0;
  padding-left: 6px;
  border: 1px solid #e4e4e4;
  border-radius: 3px;
  width: 85%;
}
.device-search > strong {
  padding: 5px;
  display: block;
  padding-top: 0;
  font-size: 12px;
  font-weight: 500;
}
.list-phone-res li a {
  cursor: pointer;
}
.device-info > img {
  display: block;
}
.device-info > a {
  display: inline-block;
}
.device-info > img {
  text-align: center;
  width: 35%;
  margin: auto;
}
.device-info > a {
  font-family: "Google-Oswald";
  padding: 10px 0 11px 0;
  font-size: 20px;
}
.device-info > a:hover {
  color: var(--site-x);
  text-decoration: underline;
}
span.dim {
  color: #bebebe;
}
.compare {
  margin-top: 15px;
}
table.compare-table > tbody > tr > td:first-child > h5 {
  font-family: "Google-Oswald";
  color: var(--site-x);
}
/* .compare-items-fixd {
    position: fixed;
    background: #fbfbfb;
    top: 50px;
    z-index: 1;
    width: 1051px;
} */
.device-search > input::placeholder {
  color: #bcbcbc;
}
.list-phone-res li a > strong {
  display: block;
  text-align: left;
}

</style>
@endsection
@section('other-page-title')
    <h1 class="other-page-title">Compare Device </h1>
@endsection
@section('upper-footer')
<div class="wrapper">
<script>
    var COMPARE_SEARCH = "{{ route('compare_search') }}";
    var COMPARE_DEVICE = "{{ route('compare_device') }}";
</script>
@if (isset($deviceFslug))
@foreach ($deviceFslug as $menualCompare)
<div class="compare">
    <table class="compare-table">
        <tbody>
            <tr id="item-combo">
                <td></td>
                <td style="vertical-align: top">
                    <div class="compare-devices">
                        <div class="device-search">
                            <strong>COMPARE WITH</strong>
                            <input type="text" class="comapre-input" placeholder="Type Model">
                        </div>
                        <div class="device-info">
                            <a class="1st-link-com" href="{{ url('/mobiles') }}/{{ $menualCompare->slug }}">
                                <strong class="1st-device-name compare-d-title">{{ $menualCompare->title }}</strong>
                            </a>
                            <img class="1st-device-image" src="{{ asset('/uploads') }}/{{ $menualCompare->product_image }}">
                        </div>
                    </div>
                    <div class="compare-x none">
                        <div class="results-x-live">
                           <span class="auto-comp-decs">DEVICES</span>
                           <ul id="1st" class="list-phone-res">
                            @foreach ($devices as $item)
                                <li><a class='compare-items' data-slug='{{  $item->slug  }}'>
                                    <img src="{{ asset("/uploads/$item->product_image") }}"><strong>{{ $item->title }}</strong></a>
                                </li>
                            @endforeach
                           </ul>
                        </div>
                     </div>
                </td>
                <td style="vertical-align: top">
                    <div class="compare-devices">
                        <div class="device-search">
                            <strong>COMPARE WITH</strong>
                            <input type="text" class="comapre-input" placeholder="Type Model">
                        </div>
                        <div class="device-info">
                            <a class="2st-link-com" href="#">
                                <strong class="2st-device-name compare-d-title"></strong>
                            </a>
                            <img class="2st-device-image" src="">
                        </div>
                    </div>
                    <div class="compare-x none">
                        <div class="results-x-live">
                           <span class="auto-comp-decs">DEVICES</span>
                           <ul id="2nd" class="list-phone-res"> 
                            @foreach ($devices as $item)
                                <li><a class='compare-items' data-slug='{{  $item->slug  }}'>
                                    <img src="{{ asset("/uploads/$item->product_image") }}"><strong>{{ $item->title }}</strong></a>
                                </li>
                            @endforeach                      
                           </ul>
                        </div>
                     </div>
                </td>
                <td style="vertical-align: top">
                    <div class="compare-devices">
                        <div class="device-search">
                            <strong>COMPARE WITH</strong>
                            <input type="text" class="comapre-input" placeholder="Type Model">
                            <div class="device-info">
                                <a class="3st-link-com" href="#">
                                    <strong class="3st-device-name compare-d-title"></strong>
                                </a>
                                <img class="3st-device-image" src="">
                            </div>
                        </div>
                    </div>
                    <div class="compare-x none">
                        <div class="results-x-live">
                           <span class="auto-comp-decs">DEVICES</span>
                           <ul id="3rd" class="list-phone-res">    
                            @foreach ($devices as $item)
                                <li><a class='compare-items' data-slug='{{  $item->slug  }}'>
                                    <img src="{{ asset("/uploads/$item->product_image") }}"><strong>{{ $item->title }}</strong></a>
                                </li>
                            @endforeach                 
                           </ul>
                        </div>
                     </div>
                </td>
            </tr>
            <tr class="compare-head-line">
               <td style="background: #fff" colspan="4"><h5>GENERAL</h5></td>
            </tr>
            <tr>
                <td>Device Type</td>
                <td class="1st-Device-Type">{{ $menualCompare->DeviceType }}</td>
                <td class="2st-Device-Type"></td>
                <td class="3st-Device-Type"></td>
            </tr>
            <tr>
                <td>Model</td>
                <td class="1st-Model">{{ $menualCompare->DeviceModel }}</td>
                <td class="2st-Model"></td>
                <td class="3st-Model"></td>
            </tr>
            <tr>
                <td>Availability</td>
                <td class="1st-Availability">{{ $menualCompare->Availability }}</td>
                <td class="2st-Availability"></td>
                <td class="3st-Availability"></td>
            </tr>
            <tr>
                <td>Released</td>
                <td class="1st-Released">{{ $menualCompare->Released }}</td>
                <td class="2st-Released"></td>
                <td class="3st-Released"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>NETWORK</h5></td>
             </tr>
             <tr>
                 <td>2G Bands</td>
                 <td class="1st-2g">{{ $menualCompare->towGNetwork }}</td>
                 <td class="2st-2g"></td>
                 <td class="3st-2g"></td>
             </tr>
             <tr>
                 <td>3G Bands</td>
                 <td class="1st-3g">{{ $menualCompare->threeGNetwork }}</td>
                 <td class="2st-3g"></td>
                 <td class="3st-3g"></td>
             </tr>
             <tr>
                <td>4G Bands</td>
                <td class="1st-4g">{{ $menualCompare->fourGNetwork }}</td>
                <td class="2st-4g"></td>
                <td class="3st-4g"></td>
             </tr>
             <tr>
                 <td>5G Bands</td>
                 <td class="1st-5g">{{ $menualCompare->fiveNetwork }}</td>
                 <td class="2st-5g"></td>
                 <td class="3st-5g"></td>
             </tr>
             <tr>
                <td>Speed</td>
                <td class="1st-Speed">{{ $menualCompare->Speed }}</td>
                <td class="2st-Speed"></td>
                <td class="3st-Speed"></td>
            </tr>
            <tr>
                <td>GPRS</td>
                <td class="1st-GPRS">{{ $menualCompare->GPRS }}</td>
                <td class="2st-GPRS"></td>
                <td class="3st-GPRS"></td>
            </tr>
            <tr>
                <td>EDGE</td>
                <td class="1st-EDGE">{{ $menualCompare->EDGE }}</td>
                <td class="2st-EDGE"></td>
                <td class="3st-EDGE"></td>
            </tr>
             <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>PERFORMANCE</h5></td>
             </tr>
             <tr>
                 <td>Operating System</td>
                 <td class="1st-os">{{ $menualCompare->OperatingSystem }}</td>
                 <td class="2st-os"></td>
                 <td class="3st-os"></td>
             </tr>
             <tr>
                 <td>Chipset</td>
                 <td class="1st-Chipset">{{ $menualCompare->Chipset }}</td>
                 <td class="2st-Chipset"></td>
                 <td class="3st-Chipset"></td>
             </tr>
             <tr>
                 <td>CPU</td>
                 <td class="1st-CPU">{{ $menualCompare->CPU }}</td>
                 <td class="2st-CPU"></td>
                 <td class="3st-CPU"></td>
             </tr>
             <tr>
                 <td>GPU</td>
                 <td class="1st-GPU">{{ $menualCompare->GPU }}</td>
                 <td class="2st-GPU"></td>
                 <td class="3st-GPU"></td>
             </tr>
             <tr>
                 <td>RAM</td>
                 <td class="1st-RAM">{{ $menualCompare->RAM }}</td>
                 <td class="2st-RAM"></td>
                 <td class="3st-RAM"></td>
             </tr>
             <tr>
                 <td>Storage</td>
                 <td class="1st-Storage">{{ $menualCompare->Storage }}</td>
                 <td class="2st-Storage"></td>
                 <td class="3st-Storage"></td>
             </tr>
             <tr>
                 <td>Card Slot</td>
                 <td class="1st-Card-Slot">{{ $menualCompare->CardSlot }}</td>
                 <td class="2st-Card-Slot"></td>
                 <td class="3st-Card-Slot"></td>
             </tr>
             <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>DESIGN</h5></td>
             </tr>
             <tr>
                 <td>Dimensions</td>
                 <td class="1st-Dimensions">{{ $menualCompare->Dimensions }}</td>
                 <td class="2st-Dimensions"></td>
                 <td class="3st-Dimensions"></td>
             </tr>
             <tr>
                 <td>Weight</td>
                 <td class="1st-Weight">{{ $menualCompare->Weight }}</td>
                 <td class="2st-Weight"></td>
                 <td class="3st-Weight"></td>
             </tr>
             <tr>
                 <td>Colors</td>
                 <td class="1st-Colors">{{ $menualCompare->Colors }}</td>
                 <td class="2st-Colors"></td>
                 <td class="3st-Colors"></td>
             </tr>
             <tr>
                 <td>Body Material</td>
                 <td class="1st-Body-Material">{{ $menualCompare->BodyMaterial }}</td>
                 <td class="2st-Body-Material"></td>
                 <td class="3st-Body-Material"></td>
             </tr>
             <tr>
                 <td>SIMs</td>
                 <td class="1st-SIMs">{{ $menualCompare->SIMs }}</td>
                 <td class="2st-SIMs"></td>
                 <td class="3st-SIMs"></td>
             </tr>
             <tr>
                 <td>Water & Dust</td>
                 <td class="1st-Water-Dust">{{ $menualCompare->WaterDust }}</td>
                 <td class="2st-Water-Dust"></td>
                 <td class="3st-Water-Dust"></td>
             </tr>
             <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>DISPLAY</h5></td>
             </tr>
             <tr>
                 <td>Size</td>
                 <td class="1st-Size">{{ $menualCompare->Size }}</td>
                 <td class="2st-Size"></td>
                 <td class="3st-Size"></td>
             </tr>
             <tr>
                 <td>Display Type</td>
                 <td class="1st-Display-Type">{{ $menualCompare->DisplayType }}</td>
                 <td class="2st-Display-Type"></td>
                 <td class="3st-Display-Type"></td>
             </tr>
             <tr>
                 <td>Resolution</td>
                 <td class="1st-Resolution">{{ $menualCompare->Resolution }}</td>
                 <td class="2st-Resolution"></td>
                 <td class="3st-Resolution"></td>
             </tr>
             <tr>
                 <td>Pixel Density</td>
                 <td class="1st-Pixel-Density">{{ $menualCompare->PixelDensity }}</td>
                 <td class="2st-Pixel-Density"></td>
                 <td class="3st-Pixel-Density"></td>
             </tr>
             <tr>
                <td>Multitouch</td>
                <td class="1st-Multitouch">{{ $menualCompare->Multitouch }}</td>
                <td class="2st-Multitouch"></td>
                <td class="3st-Multitouch"></td>
            </tr>
            <tr>
                <td>Display Protection</td>
                <td class="1st-Display-Protection">{{ $menualCompare->DisplayProtection }}</td>
                <td class="2st-Display-Protection"></td>
                <td class="3st-Display-Protection"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>CAMERA</h5></td>
            </tr>
            <tr>
                <td>Back Camera</td>
                <td class="1st-Back-Camera">{{ $menualCompare->BackCamera }}</td>
                <td class="2st-Back-Camera"></td>
                <td class="3st-Back-Camera"></td>
            </tr>
            <tr>
                <td>Features</td>
                <td class="1st-Features">{{ $menualCompare->Features }}</td>
                <td class="2st-Features"></td>
                <td class="3st-Features"></td>
            </tr>
            <tr>
                <td>Video</td>
                <td class="1st-Video">{{ $menualCompare->Video }}</td>
                <td class="2st-Video"></td>
                <td class="3st-Video"></td>
            </tr>
            <tr>
                <td>Front</td>
                <td class="1st-Front">{{ $menualCompare->Front }}</td>
                <td class="2st-Front"></td>
                <td class="3st-Front"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>BATTERY</h5></td>
            </tr>
            <tr>
                <td>Battery Type</td>
                <td class="1st-Battery-Type">{{ $menualCompare->BatteryType }}</td>
                <td class="2st-Battery-Type"></td>
                <td class="3st-Battery-Type"></td>
            </tr>
            <tr>
                <td>Capacity</td>
                <td class="1st-Capacity">{{ $menualCompare->Capacity }}</td>
                <td class="2st-Capacity"></td>
                <td class="3st-Capacity"></td>
            </tr>
            <tr>
                <td>Placement</td>
                <td class="1st-Placement">{{ $menualCompare->Placement }}</td>
                <td class="2st-Placement"></td>
                <td class="3st-Placement"></td>
            </tr>
            <tr>
                <td>Talk Time</td>
                <td class="1st-Talk-Time">{{ $menualCompare->TalkTime }}</td>
                <td class="2st-Talk-Time"></td>
                <td class="3st-Talk-Time"></td>
            </tr>
            <tr>
                <td>Stand By</td>
                <td class="1st-Stand-By">{{ $menualCompare->StandBy }}</td>
                <td class="2st-Stand-By"></td>
                <td class="3st-Stand-By"></td>
            </tr>
            <tr>
                <td>Fast Charging</td>
                <td class="1st-Fast-Charging">{{ $menualCompare->FastCharging }}</td>
                <td class="2st-Fast-Charging"></td>
                <td class="3st-Fast-Charging"></td>
            </tr>
            <tr>
                <td>Wireless Charging</td>
                <td class="1st-Wireless-Charging">{{ $menualCompare->WirelessCharging }}</td>
                <td class="2st-Wireless-Charging"></td>
                <td class="3st-Wireless-Charging"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>COMMONS</h5></td>
            </tr>
            <tr>
                <td>Sound</td>
                <td class="1st-Sound">{{ $menualCompare->Sound }}</td>
                <td class="2st-Sound"></td>
                <td class="3st-Sound"></td>
            </tr>
            <tr>
                <td>Sensors</td>
                <td class="1st-Sensors">{{ $menualCompare->Sensors }}</td>
                <td class="2st-Sensors"></td>
                <td class="3st-Sensors"></td>
            </tr>
            <tr>
                <td>Bluetooth</td>
                <td class="1st-Bluetooth">{{ $menualCompare->Bluetooth }}</td>
                <td class="2st-Bluetooth"></td>
                <td class="3st-Bluetooth"></td>
            </tr>
            <tr>
                <td>GPS</td>
                <td class="1st-GPS">{{ $menualCompare->GPS }}</td>
                <td class="2st-GPS"></td>
                <td class="3st-GPS"></td>
            </tr>
            <tr>
                <td>USB</td>
                <td class="1st-USB">{{ $menualCompare->USB }}</td>
                <td class="2st-USB"></td>
                <td class="3st-USB"></td>
            </tr>
            <tr>
                <td>Wi Fi</td>
                <td class="1st-Wi-Fi">{{ $menualCompare->WiFi }}</td>
                <td class="2st-Wi-Fi"></td>
                <td class="3st-Wi-Fi"></td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f2f3;">
                <td>NFC</td>
                <td class="1st-NFC">{{ $menualCompare->NFC }}</td>
                <td class="2st-NFC"></td>
                <td class="3st-NFC"></td>
            </tr>
        </tbody>
    </table>
</div>
@endforeach
{{--! END ISSET --}}
@else
<div class="compare">
    <table class="compare-table">
        <tbody>
            <tr id="item-combo">
                <td></td>
                <td style="vertical-align: top">
                    <div class="compare-devices">
                        <div class="device-search">
                            <strong>COMPARE WITH</strong>
                            <input type="text" class="comapre-input" placeholder="Type Model">
                        </div>
                        <div class="device-info">
                            <a class="1st-link-com" href="#">
                                <strong class="1st-device-name compare-d-title"></strong>
                            </a>
                            <img class="1st-device-image" src="">
                        </div>
                    </div>
                    <div class="compare-x none">
                        <div class="results-x-live">
                           <span class="auto-comp-decs">DEVICES</span>
                           <ul id="1st" class="list-phone-res">
                            @foreach ($devices as $item)
                                <li><a class='compare-items' data-slug='{{  $item->slug  }}'>
                                    <img src="{{ asset("/uploads/$item->product_image") }}"><strong>{{ $item->title }}</strong></a>
                                </li>
                            @endforeach
                           </ul>
                        </div>
                     </div>
                </td>
                <td style="vertical-align: top">
                    <div class="compare-devices">
                        <div class="device-search">
                            <strong>COMPARE WITH</strong>
                            <input type="text" class="comapre-input" placeholder="Type Model">
                        </div>
                        <div class="device-info">
                            <a class="2st-link-com" href="#">
                                <strong class="2st-device-name compare-d-title"></strong>
                            </a>
                            <img class="2st-device-image" src="">
                        </div>
                    </div>
                    <div class="compare-x none">
                        <div class="results-x-live">
                           <span class="auto-comp-decs">DEVICES</span>
                           <ul id="2nd" class="list-phone-res"> 
                            @foreach ($devices as $item)
                                <li><a class='compare-items' data-slug='{{  $item->slug  }}'>
                                    <img src="{{ asset("/uploads/$item->product_image") }}"><strong>{{ $item->title }}</strong></a>
                                </li>
                            @endforeach                      
                           </ul>
                        </div>
                     </div>
                </td>
                <td style="vertical-align: top">
                    <div class="compare-devices">
                        <div class="device-search">
                            <strong>COMPARE WITH</strong>
                            <input type="text" class="comapre-input" placeholder="Type Model">
                            <div class="device-info">
                                <a class="3st-link-com" href="#">
                                    <strong class="3st-device-name compare-d-title"></strong>
                                </a>
                                <img class="3st-device-image" src="">
                            </div>
                        </div>
                    </div>
                    <div class="compare-x none">
                        <div class="results-x-live">
                           <span class="auto-comp-decs">DEVICES</span>
                           <ul id="3rd" class="list-phone-res">    
                            @foreach ($devices as $item)
                                <li><a class='compare-items' data-slug='{{  $item->slug  }}'>
                                    <img src="{{ asset("/uploads/$item->product_image") }}"><strong>{{ $item->title }}</strong></a>
                                </li>
                            @endforeach                 
                           </ul>
                        </div>
                     </div>
                </td>
            </tr>
            <tr class="compare-head-line">
               <td style="background: #fff" colspan="4"><h5>GENERAL</h5></td>
            </tr>
            <tr>
                <td>Device Type</td>
                <td class="1st-Device-Type"></td>
                <td class="2st-Device-Type"></td>
                <td class="3st-Device-Type"></td>
            </tr>
            <tr>
                <td>Model</td>
                <td class="1st-Model"></td>
                <td class="2st-Model"></td>
                <td class="3st-Model"></td>
            </tr>
            <tr>
                <td>Availability</td>
                <td class="1st-Availability"></td>
                <td class="2st-Availability"></td>
                <td class="3st-Availability"></td>
            </tr>
            <tr>
                <td>Released</td>
                <td class="1st-Released"></td>
                <td class="2st-Released"></td>
                <td class="3st-Released"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>NETWORK</h5></td>
             </tr>
             <tr>
                 <td>2G Bands</td>
                 <td class="1st-2g"></td>
                 <td class="2st-2g"></td>
                 <td class="3st-2g"></td>
             </tr>
             <tr>
                 <td>3G Bands</td>
                 <td class="1st-3g"></td>
                 <td class="2st-3g"></td>
                 <td class="3st-3g"></td>
             </tr>
             <tr>
                <td>4G Bands</td>
                <td class="1st-4g"></td>
                <td class="2st-4g"></td>
                <td class="3st-4g"></td>
             </tr>
             <tr>
                 <td>5G Bands</td>
                 <td class="1st-5g"></td>
                 <td class="2st-5g"></td>
                 <td class="3st-5g"></td>
             </tr>
             <tr>
                <td>Speed</td>
                <td class="1st-Speed"></td>
                <td class="2st-Speed"></td>
                <td class="3st-Speed"></td>
            </tr>
            <tr>
                <td>GPRS</td>
                <td class="1st-GPRS"></td>
                <td class="2st-GPRS"></td>
                <td class="3st-GPRS"></td>
            </tr>
            <tr>
                <td>EDGE</td>
                <td class="1st-EDGE"></td>
                <td class="2st-EDGE"></td>
                <td class="3st-EDGE"></td>
            </tr>
             <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>PERFORMANCE</h5></td>
             </tr>
             <tr>
                 <td>Operating System</td>
                 <td class="1st-os"></td>
                 <td class="2st-os"></td>
                 <td class="3st-os"></td>
             </tr>
             <tr>
                 <td>Chipset</td>
                 <td class="1st-Chipset"></td>
                 <td class="2st-Chipset"></td>
                 <td class="3st-Chipset"></td>
             </tr>
             <tr>
                 <td>CPU</td>
                 <td class="1st-CPU"></td>
                 <td class="2st-CPU"></td>
                 <td class="3st-CPU"></td>
             </tr>
             <tr>
                 <td>GPU</td>
                 <td class="1st-GPU"></td>
                 <td class="2st-GPU"></td>
                 <td class="3st-GPU"></td>
             </tr>
             <tr>
                 <td>RAM</td>
                 <td class="1st-RAM"></td>
                 <td class="2st-RAM"></td>
                 <td class="3st-RAM"></td>
             </tr>
             <tr>
                 <td>Storage</td>
                 <td class="1st-Storage"></td>
                 <td class="2st-Storage"></td>
                 <td class="3st-Storage"></td>
             </tr>
             <tr>
                 <td>Card Slot</td>
                 <td class="1st-Card-Slot"></td>
                 <td class="2st-Card-Slot"></td>
                 <td class="3st-Card-Slot"></td>
             </tr>
             <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>DESIGN</h5></td>
             </tr>
             <tr>
                 <td>Dimensions</td>
                 <td class="1st-Dimensions"></td>
                 <td class="2st-Dimensions"></td>
                 <td class="3st-Dimensions"></td>
             </tr>
             <tr>
                 <td>Weight</td>
                 <td class="1st-Weight"></td>
                 <td class="2st-Weight"></td>
                 <td class="3st-Weight"></td>
             </tr>
             <tr>
                 <td>Colors</td>
                 <td class="1st-Colors"></td>
                 <td class="2st-Colors"></td>
                 <td class="3st-Colors"></td>
             </tr>
             <tr>
                 <td>Body Material</td>
                 <td class="1st-Body-Material"></td>
                 <td class="2st-Body-Material"></td>
                 <td class="3st-Body-Material"></td>
             </tr>
             <tr>
                 <td>SIMs</td>
                 <td class="1st-SIMs"></td>
                 <td class="2st-SIMs"></td>
                 <td class="3st-SIMs"></td>
             </tr>
             <tr>
                 <td>Water & Dust</td>
                 <td class="1st-Water-Dust"></td>
                 <td class="2st-Water-Dust"></td>
                 <td class="3st-Water-Dust"></td>
             </tr>
             <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>DISPLAY</h5></td>
             </tr>
             <tr>
                 <td>Size</td>
                 <td class="1st-Size"></td>
                 <td class="2st-Size"></td>
                 <td class="3st-Size"></td>
             </tr>
             <tr>
                 <td>Display Type</td>
                 <td class="1st-Display-Type"></td>
                 <td class="2st-Display-Type"></td>
                 <td class="3st-Display-Type"></td>
             </tr>
             <tr>
                 <td>Resolution</td>
                 <td class="1st-Resolution"></td>
                 <td class="2st-Resolution"></td>
                 <td class="3st-Resolution"></td>
             </tr>
             <tr>
                 <td>Pixel Density</td>
                 <td class="1st-Pixel-Density"></td>
                 <td class="2st-Pixel-Density"></td>
                 <td class="3st-Pixel-Density"></td>
             </tr>
             <tr>
                <td>Multitouch</td>
                <td class="1st-Multitouch"></td>
                <td class="2st-Multitouch"></td>
                <td class="3st-Multitouch"></td>
            </tr>
            <tr>
                <td>Display Protection</td>
                <td class="1st-Display-Protection"></td>
                <td class="2st-Display-Protection"></td>
                <td class="3st-Display-Protection"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>CAMERA</h5></td>
            </tr>
            <tr>
                <td>Back Camera</td>
                <td class="1st-Back-Camera"></td>
                <td class="2st-Back-Camera"></td>
                <td class="3st-Back-Camera"></td>
            </tr>
            <tr>
                <td>Features</td>
                <td class="1st-Features"></td>
                <td class="2st-Features"></td>
                <td class="3st-Features"></td>
            </tr>
            <tr>
                <td>Video</td>
                <td class="1st-Video"></td>
                <td class="2st-Video"></td>
                <td class="3st-Video"></td>
            </tr>
            <tr>
                <td>Front</td>
                <td class="1st-Front"></td>
                <td class="2st-Front"></td>
                <td class="3st-Front"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>BATTERY</h5></td>
            </tr>
            <tr>
                <td>Battery Type</td>
                <td class="1st-Battery-Type"></td>
                <td class="2st-Battery-Type"></td>
                <td class="3st-Battery-Type"></td>
            </tr>
            <tr>
                <td>Capacity</td>
                <td class="1st-Capacity"></td>
                <td class="2st-Capacity"></td>
                <td class="3st-Capacity"></td>
            </tr>
            <tr>
                <td>Placement</td>
                <td class="1st-Placement"></td>
                <td class="2st-Placement"></td>
                <td class="3st-Placement"></td>
            </tr>
            <tr>
                <td>Talk Time</td>
                <td class="1st-Talk-Time"></td>
                <td class="2st-Talk-Time"></td>
                <td class="3st-Talk-Time"></td>
            </tr>
            <tr>
                <td>Stand By</td>
                <td class="1st-Stand-By"></td>
                <td class="2st-Stand-By"></td>
                <td class="3st-Stand-By"></td>
            </tr>
            <tr>
                <td>Fast Charging</td>
                <td class="1st-Fast-Charging"></td>
                <td class="2st-Fast-Charging"></td>
                <td class="3st-Fast-Charging"></td>
            </tr>
            <tr>
                <td>Wireless Charging</td>
                <td class="1st-Wireless-Charging"></td>
                <td class="2st-Wireless-Charging"></td>
                <td class="3st-Wireless-Charging"></td>
            </tr>
            <tr class="compare-head-line">
                <td style="background: #fff" colspan="4"><h5>COMMONS</h5></td>
            </tr>
            <tr>
                <td>Sound</td>
                <td class="1st-Sound"></td>
                <td class="2st-Sound"></td>
                <td class="3st-Sound"></td>
            </tr>
            <tr>
                <td>Sensors</td>
                <td class="1st-Sensors"></td>
                <td class="2st-Sensors"></td>
                <td class="3st-Sensors"></td>
            </tr>
            <tr>
                <td>Bluetooth</td>
                <td class="1st-Bluetooth"></td>
                <td class="2st-Bluetooth"></td>
                <td class="3st-Bluetooth"></td>
            </tr>
            <tr>
                <td>GPS</td>
                <td class="1st-GPS"></td>
                <td class="2st-GPS"></td>
                <td class="3st-GPS"></td>
            </tr>
            <tr>
                <td>USB</td>
                <td class="1st-USB"></td>
                <td class="2st-USB"></td>
                <td class="3st-USB"></td>
            </tr>
            <tr>
                <td>Wi Fi</td>
                <td class="1st-Wi-Fi"></td>
                <td class="2st-Wi-Fi"></td>
                <td class="3st-Wi-Fi"></td>
            </tr>
            <tr style="border-bottom: 1px solid #f1f2f3;">
                <td>NFC</td>
                <td class="1st-NFC"></td>
                <td class="2st-NFC"></td>
                <td class="3st-NFC"></td>
            </tr>
        </tbody>
    </table>
</div>
@endif  
</div>
@endsection
@section('meta')
<meta name="description" content="Compare the latest mobile phone models, specs and prices with our easy-to-use mobile phone comparison tool. Find your perfect phone today!">
@endsection