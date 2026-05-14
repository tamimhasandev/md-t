@extends('mobile.layout')
@section('content')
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
@foreach ($device as $item)
{{--? Meta Tags --}}
@section('meta')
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
{{--? Meta Tags --}}
<div class="wrapper">
    <div class="review-conent" style="width: 100%;">
      <h1 class="heading">{{ $item->title }}</h1>
      <div class="highlight">
        <div class="specs-short">
          <div class="wrapper">
            <div class="main-image">
              <a title="{{ $item->title }}" href="{{ url('/mobiles') }}/{{ $item->slug }}/images">
                <img src="{{ asset('uploads') }}/{{ $item->product_image }}" alt="{{ $item->title }}">
              </a>
            </div>
            <div class="quick-specs">
                @php
                if (!preg_match('/(\d+(\.\d+)*)/', $item->Size, $matches)) {
                } else {$d_size = ($matches[1]);}
                $pixels =  str_replace(' ', '',strstr($item->Resolution,'p',true));
                $cam =  str_replace(' ', '',strstr($item->BackCamera,'MP',true));
                 $vid =  str_replace(' ', '',strstr($item->Video,'fps',true));
                 $bat =  str_replace(' ', '',strstr($item->Capacity,'m',true));
                 $ram =  strspn($item->RAM, "0123456789");
             @endphp
              <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px);">
                <ul class="quick-first" draggable="false">
                  <li id="icon" class="iconic icon-square">
                    <strong>
                      <span class="bold-ext">{{ $d_size }}"</span>
                    </strong>
                    <span class="ext-desc">{{  $pixels }} pixels</span>
                  </li>
                  <li id="icon" class="iconic icon-camera">
                    <strong>
                      <span class="bold-ext">{{ $cam }}MP</span>
                    </strong>
                    <span class="ext-desc">{{ $vid }}fps</span>
                  </li>
                  <li id="icon" class="iconic icon-cpu">
                    <strong>
                      <span class="bold-ext">{{ substr($item->RAM, 0, $ram) }}GB RAM</span>
                    </strong> 
                    <span style="height: 14px;" class="ext-desc">{{ $item->Chipset }}</span>
                  </li>
                  <li id="icon" class="iconic icon-car-battery">
                    <strong>
                      <span class="bold-ext">{{ $bat }}mAh</span>
                    </strong>
                    <span class="ext-desc">{{ $item->BatteryType }}</span>
                  </li>
                </ul>
                <div class="quick-last">
                  <span class="normal">
                    <i class="calander-icon"></i>
                    <span class="g-data">---------</span>
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div style='margin:10px;'>
          <!-- Mobile Header Ad -->
          <ins class="adsbygoogle"
              style="display:block"
              data-ad-client="ca-pub-7012235217192030"
              data-ad-slot="5141603709"
              data-ad-format="auto"
              data-full-width-responsive="true"></ins>
          <script type="rocketload">
              (adsbygoogle = window.adsbygoogle || []).push({});
          </script>
        </div>
        <div class="options">
          <span class="compare-btn">
            <a title="compare" href="{{ url('/compare?device1=') }}{{ $item->slug }}">
            <i style="font-size: 27px;" class="icon-compare">
              <strong class="hits"></strong>
            </i><span class="options-title">Compare</span></a></span>
          <span class="image-btn">
            <a title="{{ $item->title }} images" href="{{ url('/mobiles') }}/{{ $item->slug }}/images">
            <i class="icon-image">
              <strong class="hits"></strong>
            </i><span class="options-title">Images</span></a></span>
            <small class="login_alert"></small>
          <span id="Like" class="hits-rate">
            @if ($Like > 0)
            <i style="color: red;" class="icon-heart"></i> <span class="options-title liked">Liked</span>
            @else
            <i class="icon-heart"></i> <span class="options-title liked">Like</span>
            @endif
            </span>
          <span class="specs-fans">
            <i style="font-size: 27px;" class="icon-share-nodes"></i>
            <span class="options-title">Share</span>
          </span>
          <div class="social-share">
            <ul>
              <li><a title="fackebook share" target="_blank" class="facebook" href="https://www.facebook.com/sharer.php?u={{ url('/mobiles') }}/{{ $item->slug }}" rel="nofollow"><i class="icon-facebook-f"></i></a></li>
              <li><a title="twitter share" target="_blank" class="twitter" href="https://twitter.com/intent/tweet?text{{ $item->title }}=&url={{ url('/mobiles') }}/{{ $item->slug }}" rel="nofollow"><i class="icon-twitter"></i></a></li>
              <li><a title="telegram share" target="_blank" class="telegram" href="https://telegram.me/share/url?url={{ url('/mobiles') }}/{{ $item->slug }}&text={{ $item->title }}" rel="nofollow"><i class="icon-telegram"></i></a></li>
              <li><a title="whatsapp share" target="_blank" class="whatsapp" href="https://api.whatsapp.com/send?text={{ url('/mobiles') }}/{{ $item->slug }}"><i class="icon-whatsapp"></i></a></li>
              <li><a title="pinterest share" target="_blank" class="pinterest" href="#"><i class="icon-pinterest-p"></i></a></li>
              <li>
                <input value="{{ url('/mobiles') }}/{{ $item->slug }}" type="hidden" class="copy"><a class="clipboard" href="#"><i class="icon-clipboard"></i></a></li>
            </ul>
          </div>
        </div>
        <div class="price-table">
          @foreach ($affiliate as $affitem)
          <div class="affiliate">
          <ul class="affiliate-wrapper">
            @if (isset($country) && unserialize($affitem->AllowdCountry) !== NULL)
            @if (in_array($Countryid,unserialize($affitem->AllowdCountry)))
               <li><a href="{{ url('/buy') }}/{{ $affitem->link }}">
                   <div class="aff-name">
                       <img loading="lazy" src="{{ asset('/uploads') }}/{{ $affitem->store_icon}}">
                       <span>{{ $affitem->store_name }}</span>
                   </div>
                   <div class="price">{{ $CurrencyIcon.number_format($affitem->price) }}</div>
                   </a>
               </li>
               @endif
               @else
               <li><a href="{{ url('/buy') }}/{{ $affitem->link }}">
                <div class="aff-name">
                    <img loading="lazy" src="{{ asset('/uploads') }}/{{ $affitem->store_icon}}">
                    <span>{{ $affitem->store_name }}</span>
                </div>
                <div class="price">{{ '$'.number_format($affitem->price) }}</div>
                </a>
            </li>
               @endif
               
          </ul>
        </div>
        @endforeach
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
            <span style="line-height: 1;">{{ $Countryitem->CurrencyIcon }}</span>{{ number_format($item->USD* $USD_RATE) }}
            <i class="info-icon"><span class="info-price">This may not be the actual price, we set the price based on the dollar rate so it may be lower or higher</span></i>
              @else
              {{ "Coming Soon" }}
              @endif
          </li>
          @endif
          </ul>
        </div>
      </div>
      <div style="margin-top: 10px;" class="similar-device">
        <h2 style="border-left: 10px solid #d9d9d9;" class="similar-device-title">Similar Device</h2>
        <div class="similar-wrapper">
          <ul class="clearfix">
            @foreach ($similar as $item_simi)
            <li>
              <a title="{{ $item_simi->title }}" class="similar-link" href="{{ url('/mobiles') }}/{{ $item_simi->slug }}@if (isset($country))/price-in-{{ $CountrySlug }} @endif">
                <span>
                  <img loading="lazy" src="{{ url('/uploads') }}/{{ $item_simi->product_image }}" alt="{{ $item_simi->title }}">
                </span>
                <strong>{{ $item_simi->title }}</strong>
              </a>
            </li>
            @endforeach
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
        <script>
        document.querySelector('.read-more-sum').addEventListener('click',function (){
        document.querySelector('.summary').style.height = 'auto';
        document.querySelector('.summary-hidden').style.display = 'none';});
        </script>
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
      <!-- Specifications -->
      <div id="specs" class="tgroup_43_aw mt-2 xpq_yt_xs">
        <h4 class="m-0">GENERAL</h4>
        <table class="gfd_specs">
          <tbody>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Device Type </p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->DeviceType }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Model</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->DeviceModel }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Availability</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Availability }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Released</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Released }}</p>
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
                  <p class="hg_ar_65">2G Bands</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->towGNetwork }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">3G Bands</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->threeGNetwork }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">4G Bands</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->fourGNetwork }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">5G Bands </p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->fiveNetwork }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Speed</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Speed }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">GPRS</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->GPRS }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">EDGE</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->EDGE }}</p>
              </td>
            </tr>
          </tbody>
        </table>
        <h4 class="m-0">PERFORMANCE</h4>
        <table class="gfd_specs">
        <!-- Mobile Specs Ad -->
        <ins class="adsbygoogle"
            style="display:block"
            data-ad-client="ca-pub-7012235217192030"
            data-ad-slot="1685626693"
            data-ad-format="auto"
            data-full-width-responsive="true"></ins>
        <script type="rocketload">
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
          <tbody>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Operating System</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->OperatingSystem }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Chipset</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Chipset }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">CPU</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->CPU }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">GPU</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->GPU }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">RAM</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->RAM }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Storage</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Storage }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Card Slot</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->CardSlot }}</p>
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
                  <p class="hg_ar_65">Dimensions</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Dimensions }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Weight</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Weight }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Colors</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Colors }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Body Material</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->BodyMaterial }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">SIMs</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->SIMs }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Water &amp; Dust</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->WaterDust }}</p>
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
                  <p class="hg_ar_65">Size</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Size }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Display Type</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->DisplayType }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Resolution</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Resolution }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Pixel Density</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->PixelDensity }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Multitouch</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Multitouch }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Display Protection</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->DisplayProtection }}</p>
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
                  <p class="hg_ar_65">Back Camera</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->BackCamera }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Features</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Features }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Video</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Video }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Front</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Front }}</p>
              </td>
            </tr>
          </tbody>
        </table>
        <h4 class="m-0">BATTERY</h4>
        <table class="gfd_specs">
        <!-- Mobile Specs Ad -->
        <ins class="adsbygoogle"
            style="display:block"
            data-ad-client="ca-pub-7012235217192030"
            data-ad-slot="1685626693"
            data-ad-format="auto"
            data-full-width-responsive="true"></ins>
        <script type="rocketload">
            (adsbygoogle = window.adsbygoogle || []).push({});
        </script>
          <tbody>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Battery Type</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->BatteryType }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Capacity</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Capacity }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Placement</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Placement }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Talk Time</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->TalkTime }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Stand By</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->StandBy }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Fast Charging</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->FastCharging }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Wireless Charging</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->WirelessCharging }}</p>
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
                  <p class="hg_ar_65">Sound</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Sound }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Sensors</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Sensors }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Bluetooth</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->Bluetooth }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">GPS</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->GPS }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">USB</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->USB }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">Wi Fi</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->WiFi }}</p>
              </td>
            </tr>
            <tr>
              <td class="xpm_tr_4">
                <span class="xr_tya_4">
                  <p class="hg_ar_65">NFC</p>
                </span>
              </td>
              <td class="mu_n0_aw">
                <p class="gt_xtr">{{ $item->NFC }}</p>
              </td>
            </tr>
          </tbody>
        </table>
        <h4 style="border: none;" class="m-0 warning"><span>We do not guarantee that the information of this page is 100% accurate and up to date.</span></h4>
      </div>
      <!-- Specifications -->
      {{--! Comments --}}
      <div id='comments' class="comments">
        <div class="comments-header">
          <span>Comments</span>
          <hr style="border: 0.5px solid #f3f4f6;">
        </div>
        <div class="commnents-body">
          <ul>
            @foreach ($comments as $comment)
            <li>
              <div class="usr-meta">
                <div class="usr-img">
                   {{  substr($comment->user_name, 0, 1); }}
                </div>
                <div class="usr-name">{{ $comment->user_name }}</div>
                <div class="comment-time">{{ $comment->created_at->diffForHumans() }}</div>
              </div>
              <div class="comment-text">
                <p>{{ $comment->user_comment }}</p>
              </div>
            </li>
            @endforeach
            @if (Session::has('USER_LOGIN'))
            <li class="new-commnet">
              <div class="usr-meta">
                <div class="usr-img">U</div>
              </div>
              <input id="new-cmnt" type="text" placeholder="Add a comment...">
              <i class="icon-up icon-arrow-up"></i>
            </li>
            <script type="rocketload">
              COMMENT = "{{ route('comment.store') }}";
            </script>
            @else
            <span style="display: block;" class="m-0 warning comment-noti">Please <a href="{{ url('/user/login') }}">login</a> to like and comment</span>
            @endif
            <span style="display: block;" class="m-0 warning comment-noti"></span>
          </ul>
        </div>
      </div>

      <div class="similar-device">
        <h2 style="border-left: 10px solid #d9d9d9;" class="similar-device-title">More From {{ $item->brand_name }}</h2>
        <div class="similar-wrapper">
          <ul class="clearfix">
            @foreach ($more_from_brand as $item_simi)
            <li>
              <a title="{{ $item_simi->title }}" class="similar-link" href="{{ url('/mobiles') }}/{{ $item_simi->slug }}@if (isset($country))/price-in-{{ $CountrySlug }} @endif">
                <span>
                  <img loading="lazy" src="{{ url('/uploads') }}/{{ $item_simi->product_image }}" alt="{{ $item_simi->title }}">
                </span>
                <strong>{{ $item_simi->title }}</strong>
              </a>
            </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </div>
  <script type="rocketload">
    LIKE = "{{ route('like.store') }}";
    LIKE_ID = "{{ $item->id }}";
  </script>
@endforeach
@endsection
@section('title')
{{ $item->title }} @if (isset($CountryName)) Price in {{ $CountryName }} @endif - {{ config('app.name') }}
@endsection
@section('script')
<script type="rocketload">likedevice()</script>
@endsection
