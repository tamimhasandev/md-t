@extends('desktop.layout')
@if (isset($country))
@foreach ($country as $Countryitem)
@php
   $Countryid = $Countryitem->id;
   $CountryName = $Countryitem->CountryName;
   $CountrySlug = $Countryitem->CountrySlug;
   $CurrencyIcon = $Countryitem->CurrencyIcon;
   $USD_RATE = $Countryitem->USD_RATE
@endphp
@endforeach
@endif
{{--? Counrty --}}
@foreach ($device as $item)
@section('title'){{ $item->title }} @if (isset($CountryName)) Price in {{ $CountryName }} @endif - {{ config('app.name') }}@endsection
@section('review-box-header')
<h1 class="phone-model-name">{{ $item->title }}</h1>
{{-- <ul class="post-social-shear">
    <li><i class="shear-icon"></i></li>
</ul> --}}
@endsection

@section('other-page-title')
    <div class="review-image">
       <a href="{{ url('/mobiles') }}/{{ $item->slug.'/images' }}"><img src="{{ asset('/uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}"></a>
    </div>
    <ul class="right-specs">
       <li class="pattern small-specs">
          <span class="pkg-normal"><i class="icon-calendar"></i>{{ $item->Released }}</span>
          <br>
          <span class="pkg-normal"><i class="icon-dimensions"></i>{{ $item->Dimensions }}</span>
          <br>
          <span class="pkg-normal"><i class="icon-operating-system"></i>{{ $item->OperatingSystem }}</span>
          <br>
          <span class="pkg-normal"><i class="icon-cpu"></i>{{ $item->RAM }}</span>
       </li>
       <li class="light pattern help help-popularity">
          <strong class="accent">
          <i class="icon-rank"></i>{{ floor($item->Views/1250) }}%</strong>
          <span>{{ number_format($item->Views) }} hits</span>
       </li>
       <li style="cursor: pointer;" class="light pattern">
          <div class="specs-fans">
            @if ($Like > 0)
             <strong class="accent">
             <i style="color: #e50202;" class="icon-heart"></i>
             <small class="like-count">{{ $LikeCount }}</small>
             </strong>
             <span class="like-inf">Liked Device</span>
             @else
             <strong class="accent">
               <i class="icon-heart"></i>
               <small class="like-count">{{ $LikeCount }}</small>
               </strong>
               <span class="like-inf">Like Device</span>
             @endif
          </div>
       </li>
       <li title="Display size and resolution" class="info border-none">
          <i class="icon-square"></i>
          <strong class="accent">
            @php
                if (!preg_match('/(\d+(\.\d+)*)/', $item->Size, $matches)) {
                } else {$d_size = ($matches[1]);}
                $pixels =  str_replace(' ', '',strstr($item->Resolution,'p',true));
                $cam =  str_replace(' ', '',strstr($item->BackCamera,'MP',true));
                 $vid =  str_replace(' ', '',strstr($item->Video,'fps',true));
                 $bat =  str_replace(' ', '',strstr($item->Capacity,'m',true));
                 $ram =  strspn($item->RAM, "0123456789");
             @endphp
             <span>{{ $d_size }}"</span>
             <div>{{  $pixels }} pixels</div>
          </strong>
       </li>
       <li title="Camera Information" class="info">
          <i class="icon-camera"></i>
          <strong class="accent">
             <span>{{ $cam }}<span class="ext-specs">MP</span></span>
             <div>{{ $vid }}fps</div>
          </strong>
       </li>
       <li title="RAM Information" class="info">
          <i class="icon-cpu"></i>
          <strong class="accent">
          <span>{{ substr($item->RAM, 0, $ram) }}<span class="ext-specs">GB RAM</span></span>
          </strong>
          <div style="font-size: 16px;">{{ $item->Chipset }}</div>
       </li>
       <li title="Battery Information" class="info">
          <i class="icon-car-battery"></i>
          <strong class="accent">
             <span>{{ $bat }}<span class="ext-specs">mAh</span></span>
             <div>{{ $item->BatteryType }}</div>
          </strong>
       </li>
       <span class="login-alert"></span>
    </ul>
@endsection
@section('specs-option')
<ul class="specs-list-main">
    <li class="specs-option-list">
       <a href="{{ url('/mobiles') }}/{{ $item->slug }}/images"><i class="icon-image"></i>Images</a>
    </li>
    <li class="specs-option-list">
       <a href="{{ url('/compare?device1=') }}{{ $item->slug }}"><i class="icon-compare"></i>Compare</a>
    </li>
    <li class="specs-option-list">
       <a href="#comments"><i class="icon-comment"></i>Comments</a>
    </li>
 </ul>
@endsection
@section('content')
<!-- Desktop Specs AD -->
<div class="suggest">
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-7012235217192030"
     data-ad-slot="7183200308"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
</div>
<div class="price-table">
    <div class="affiliate">
        <ul class="affiliate-wrapper">
         @foreach ($affiliate as $affitem)
         @if (isset($country) && unserialize($affitem->AllowdCountry) !== NULL)
         @if (in_array($Countryid,unserialize($affitem->AllowdCountry)))
         <li><a href="{{ url('/buy') }}/{{ $affitem->link }}">
            <div class="aff-name">
                <img src="{{ asset('/uploads') }}/{{ $affitem->store_icon}}">
                <span>{{ $affitem->store_name }}</span>
            </div>
            <div class="price">{{ $CurrencyIcon.$affitem->price }}</div>
            </a>
        </li> 
         @endif
         @else
         <li><a href="{{ url('/buy') }}/{{ $affitem->link }}">
            <div class="aff-name">
                <img src="{{ asset('/uploads') }}/{{ $affitem->store_icon}}">
                <span>{{ $affitem->store_name }}</span>
            </div>
            <div class="price">{{ '$'.$affitem->price }}</div>
            </a>
        </li>
         @endif
            @endforeach
        </ul>
    </div>
    <div class="price-wrap">
        <ul>
            <li class="price-og">@if ($item->USD > 0)
                {{ '$'.number_format($item->USD) }}
                @else
                {{ "Coming Soon" }}
            @endif</li>
            @if (isset($country))
            <li class="price-og">
                @if ($item->USD > 0)
              {{ $Countryitem->CurrencyIcon }}{{ number_format($item->USD* $USD_RATE) }}
              <i class="info-icon"><span class="info-price">This may not be the actual price, we set the price based on the dollar rate so it may be lower or higher</span></i>
                @else
                {{ "Coming Soon" }}
                @endif
            </li>
            @endif
        </ul>
    </div>
</div>
@if (!$item->description == NULL)
<div class="summary">
   <h2>{{ $item->title }}</h2>
   <div class="summary-content">
      {!! $item->description !!}
   </div>
   <div class="summary-hidden">
       <span class="read-more-sum">
           read more
       </span>
   </div>
   </div>
   @elseif ($item->cat_id == 3)
        <div class="summary">
        <h2>{{ $item->title }}</h2>
        <div class="summary-content">
        <p>The {{ $item->title }} is one of the highly anticipated smartphones set to launch in the near future. Here are the approximate specifications that have been rumored so far:</p>
        <p><strong>Display:</strong> The {{ $item->title }} is expected to feature a {{ $item->DisplayType }} display with a high resolution. The screen is expected to be more durable and resistant to scratches and cracks.</p>
        <p><strong>Camera:</strong> The {{ $item->title }} is expected to feature an improved camera system, with multiple lenses for better low-light performance and a more versatile shooting experience. The front-facing camera is expected to be improved for better-quality selfies and video calls.</p>
        <p><strong>Processor:</strong> The {{ $item->title }} is likely to be powered by {{ $item->Chipset }} Chipset latest and most powerful processor, offering smooth and seamless performance.</p>
        <p><strong>Memory:</strong> It is expected to come with more RAM and internal storage, providing ample space for apps, photos, and videos.</p>
        <p><strong>Battery:</strong> This {{ strtolower($item->DeviceType) }} is expected to come with a longer-lasting battery, providing extended use between charges. The phone is expected to support fast charging, allowing you to quickly top up the battery when it runs low.</p>
        <p><strong>Software:</strong> The {{ $item->title }} is expected to run on the latest version of {{ $item->OperatingSystem }} operating system, providing access to a wide range of apps and features.</p>
        <p>Overall, the {{ $item->title }} is expected to be a premium smartphone with impressive specifications. It is likely to be a popular choice for those looking for a high-quality, user-friendly smartphone.</p>
        <p><span class="marker">Note: The above specifications are based on rumors and leaks and are subject to change until the official launch of the {{ $item->title }}.</span></p>
        </div>
        <div class="summary-hidden">
            <span class="read-more-sum">
                read more
            </span>
        </div>
        </div>
        <script>
        document.querySelector('.read-more-sum').addEventListener('click',function (){
        document.querySelector('.summary').style.height = 'auto';
        document.querySelector('.summary-hidden').style.display = 'none';});
        </script>
@endif
<div id="specs" class="tgroup_43_aw mt-2 xpq_yt_xs">
    <h4 class="m-0">GENERAL</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Device Type </strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->DeviceType }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Model</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->DeviceModel }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Availability</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Availability }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Released</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Released }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">NETWORK</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">2G Bands</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->towGNetwork }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">3G Bands</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->threeGNetwork }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">4G Bands</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->fourGNetwork }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">5G Bands </strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->fiveNetwork }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Speed</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Speed }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">GPRS</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->GPRS }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">EDGE</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->EDGE }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">PERFORMANCE</h4>
   <!-- Desktop Specs AD -->
<ins class="adsbygoogle"
     style="display:block"
     data-ad-client="ca-pub-7012235217192030"
     data-ad-slot="7183200308"
     data-ad-format="auto"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Operating System</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->OperatingSystem }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Chipset</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Chipset }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">CPU</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->CPU }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">GPU</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->GPU }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">RAM</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->RAM }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Storage</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Storage }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Card Slot</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->CardSlot }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">DESIGN</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Dimensions</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Dimensions }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Weight</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Weight }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Colors</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Colors }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Body Material</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->BodyMaterial }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">SIMs</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->SIMs }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Water &amp; Dust</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->WaterDust }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">DISPLAY</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Size</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Size }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Display Type</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->DisplayType }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Resolution</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Resolution }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Pixel Density</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->PixelDensity }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Multitouch</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Multitouch }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Display Protection</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->DisplayProtection }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">CAMERA</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Back Camera</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->BackCamera }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Features</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Features }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Video</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Video }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Front</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Front }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">BATTERY</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Battery Type</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->BatteryType }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Capacity</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Capacity }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Placement</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Placement }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Talk Time</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->TalkTime }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Stand By</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->StandBy }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Fast Charging</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->FastCharging }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Wireless Charging</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->WirelessCharging }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 class="m-0">COMMONS</h4>
    <table class="gfd_specs">
       <tbody>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Sound</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Sound }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Sensors</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Sensors }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Bluetooth</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->Bluetooth }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">GPS</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->GPS }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">USB</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->USB }}</span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">Wi Fi</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->WiFi }}</span></span>
             </td>
          </tr>
          <tr>
             <td class="xpm_tr_4">
                <span class="xr_tya_4">
                <strong class="hg_ar_65">NFC</strong>
                </span>
             </td>
             <td class="mu_n0_aw">
                <span class="gt_xtr">{{ $item->NFC }}</span>
             </td>
          </tr>
       </tbody>
    </table>
    <h4 style="border-bottom: 1px solid #f1f2f3;" class="m-0 warning">Disclaimer: We do not guarantee that the information of this page is 100% accurate and up to date.</h4>
 </div>
 <div id="comments" class="comments">
   <h2>Comments</h2>
   <div class="comments-item">
      @if (Session::has('USER_LOGIN'))
      <div class="input-comment">
         <input class="comment-box" type="text" placeholder="Write a comment...">
         <div class="comment-sub"><i class="icon-arrow-up"></i> </div>
      </div>
      @else
      <div class="comment-alert">Please <a href="{{ url('/user/login') }}">login</a> to like and comment</div>
      @endif
      <div class="comment-alert"></div>
      <ul>
         @foreach ($comments as $comment)
         <li>
            <div class="cmnt-user">
               <div class="cmnt-profile">{{  substr($comment->user_name, 0, 1); }}</div>
            </div>
            <div class="cmnt-text">
               <div class="user-name"><h3>{{ $comment->user_name }}</h3>{{ $comment->created_at->diffForHumans() }}</div>{{ $comment->user_comment }}</div>
         </li>
         @endforeach
      </ul>
   </div>
 </div>
 <script>
   LIKE = "{{ route('like.store') }}";
   deviceId = "{{ $item->id }}";
   COMMENT = "{{ route('comment.store') }}";
   LIKE_ID = "{{ $item->id }}";
 </script>
@endsection
@endforeach
@section('aside')
<div class="more-device">
    <h4 class="sec-title">Similar Devices</h4>
    <ul style="background-color: #f2f2f2;display: grid;grid-template-columns: 33fr 33fr 33fr;align-items: center;">
        @foreach ($similar as $item_simi)
        <li><a title="{{ $item_simi->title }}" href="{{ url('/mobiles') }}/{{ $item_simi->slug }}@if (isset($country))/price-in-{{ $CountrySlug }} @endif" class="phone-link"><img src="{{ url('/uploads') }}/{{ $item_simi->product_image }}" alt="{{ $item_simi->title }}">{{ $item_simi->title }}</a>  
        @endforeach
       </li>
    </ul>
 </div>
 <div class="more-device">
    <h4 class="sec-title">More Device From {{ $item->brand_name }}</h4>
    <ul style="background-color: #f2f2f2;display: grid;grid-template-columns: 33fr 33fr 33fr;align-items: center;">
        @foreach ($more_from_brand as $item_simi)
        <li><a title="{{ $item_simi->title }}" href="{{ url('/mobiles') }}/{{ $item_simi->slug }}@if (isset($country))/price-in-{{ $CountrySlug }} @endif" class="phone-link"><img src="{{ url('/uploads') }}/{{ $item_simi->product_image }}" alt="{{ $item_simi->title }}">{{ $item_simi->title }}</a>
            @endforeach
        </li>
    </ul>
 </div>

@endsection

@section('deskbg')
@php if($item->Color == NULL){
   $bg = "#43a9ee";}else {$bg = $item->Color; 
   }@endphp
<style type="text/css">
    .review-box::after { background:{{ $bg }};}
</style>
@endsection

@section('meta')
<meta name="robots" content="index, follow">
<meta name="csrf-token" content="{{ csrf_token() }}">

@if (isset($country))
<meta name="description" content="{{ $item->title }} price in {{ $CountryName }} {{ date("Y") }} including unofficial & official {{ $CountryName }} price, full specifications, reviews, features, rating, news, compare, RAM">
@else
<meta name="description" content="Discover the latest specification of {{ $item->title }} including unofficial and official price, full specifications, reviews, features, rating, news, compare, RAM">
@endif
{{-- Social Share --}}
<meta property="og:title" content="{{ $item->title }}">
<meta property="og:description" content="Discover the latest specification of {{ $item->title }} including unofficial and official price, full specifications, reviews, features, rating, news, compare, RAM">
<meta property="og:image" content="{{ asset('uploads') }}/{{ $item->product_image }}">
<meta name="twitter:card" content="Upgrade to the {{ $item->title }} with advanced chip, high-res display, enhanced protection & multi-camera system. Experience the best in mobile tech.">
{{-- Twitter --}}
<meta name="twitter:title" content="{{ $item->title }}">
<meta name="twitter:description" content="Discover the latest specification of {{ $item->title }} including unofficial and official price, full specifications, reviews, features, rating, news, compare, RAM">
<meta name="twitter:image" content="{{ asset('uploads') }}/{{ $item->product_image }}">
@endsection
@section('head')
   <style>
   .high-light-features {
    overflow: hidden;
}
.summary-content > p > strong {
    font-weight: 500;
}

span.marker {
    color: #8a6d3a;
    font-size: 14px;
    line-height: 0;
}
   </style>
@endsection