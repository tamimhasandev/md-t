<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8" />
      <meta http-equiv="X-UA-Compatible" content="IE=edge" />
      @yield('meta')
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>@yield('title')</title>
      <link rel="stylesheet" href="{{ asset('desktop/styles.css') }}">
      @yield('head')
      <link rel="canonical" href="{{ Request::url() }}"/>
    {{-- Favicons --}}
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon') }}/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon') }}/favicon-32x32.png">
    {{-- Favicons --}}
    <script>
        dataLayer = [];
    </script>
 <!-- Google Tag Manager -->
 <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-WLXS2R7');</script>
<!-- End Google Tag Manager -->
<script src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7012235217192030"
     crossorigin="anonymous"></script>
   </head>
   <body>
      {{-- Header --}}
      <header id="header" class="row slide-x slide-reset-x">
        <div class="wrapper clearfix">
           <div class="top-bar clearfix">
              <button type="button" role="button" class="lines-button-x">
              <span class="lines-x"></span>
              </button>
              <div id="logo" class="gizbird-x">
                 <a href="{{ config('app.url'); }}"><svg width="130" viewBox="2 -34.29999923706055 187.83999633789062 34.70000076293945" height="40.2" data-palette-color="#2b2b2b"><path d="M32.3-20.1L32.3-3.1Q27.5 0.4 20.2 0.4L20.2 0.4Q12.1 0.4 7.05-4.25 2-8.9 2-16.9L2-16.9Q2-24.8 7.28-29.55 12.55-34.3 20.65-34.3L20.65-34.3Q26.35-34.3 30.5-32.2L30.5-32.2 30.5-24.5Q25.7-27.25 20.65-27.25L20.65-27.25Q15.9-27.25 13.1-24.43 10.3-21.6 10.3-16.9L10.3-16.9Q10.3-12.15 13.05-9.35 15.8-6.55 20.55-6.55L20.55-6.55Q22.7-6.55 24.8-7.2L24.8-7.2 24.8-13.55 19.35-13.55 19.35-20.1 32.3-20.1ZM46.75-33.7L46.75 0 39.05 0 39.05-33.7 46.75-33.7ZM78.55-6.2L78.55 0 53.5 0 53.5-5.65 68.6-27.5 53.8-27.5 53.8-33.7 77.95-33.7 77.95-28.25 62.75-6.2 78.55-6.2ZM99.34 0L99.34 0 84.79 0 84.79-33.7 97.89-33.7Q103.44-33.7 106.34-31.08 109.24-28.45 109.24-24.4L109.24-24.4Q109.24-21.75 107.84-19.75 106.44-17.75 104.19-17.05L104.19-17.05Q110.04-15.3 110.04-9.15L110.04-9.15Q110.04-5.15 107.17-2.58 104.29 0 99.34 0ZM96.59-27.55L96.59-27.55 92.49-27.55 92.49-20 95.34-20Q98.34-20 99.87-21.1 101.39-22.2 101.39-24L101.39-24Q101.39-27.55 96.59-27.55ZM96.59-13.95L96.59-13.95 92.49-13.95 92.49-6.15 96.54-6.15Q102.24-6.15 102.24-10.05 102.24-13.95 96.59-13.95ZM123.24-33.7L123.24 0 115.54 0 115.54-33.7 123.24-33.7ZM141.74-27.45L141.74-27.45 137.94-27.45 137.94-17.95 141.59-17.95Q146.59-17.95 146.59-22.85L146.59-22.85Q146.59-25 145.29-26.23 143.99-27.45 141.74-27.45ZM137.94-11.7L137.94 0 130.24 0 130.24-33.7 141.89-33.7Q147.54-33.7 150.96-30.7 154.39-27.7 154.39-22.9L154.39-22.9Q154.39-15.7 148.24-12.95L148.24-12.95 156.79 0 147.59 0 140.29-11.7 137.94-11.7ZM172.44 0L172.44 0 160.94 0 160.94-33.7 172.54-33.7Q180.14-33.7 184.99-29.03 189.84-24.35 189.84-17.4L189.84-17.4Q189.84-9.3 185.06-4.65 180.29 0 172.44 0ZM172.29-27.35L172.29-27.35 168.84-27.35 168.84-6.3 172.34-6.3Q176.99-6.3 179.51-9.2 182.04-12.1 182.04-17.4L182.04-17.4Q182.04-21.9 179.49-24.63 176.94-27.35 172.29-27.35Z" opacity="1" transform="matrix(1,0,0,1,0,0)" fill="#fff" class="undefined-text-0" data-fill-palette-color="primary" id="text-0"></path></svg>
                 </a>
              </div>
              <div id="nav">
                 <form action="{{ route('search') }}" id="top-search" method="GET">
                    <input @if (isset($search_Query))
                        value="{{ $search_Query }}"
                    @endif name="q" type="text" placeholder="Search" id="live-text-x"autocomplete="off"/>
                    <span class="quick-search">
                    <input type="submit" value="Go" />
                    <svg width="100%" height="100%" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                     <path fill="#eee" fill-rule="evenodd" clip-rule="evenodd" d="M18.319 14.4326C20.7628 11.2941 20.542 6.75347 17.6569 3.86829C14.5327 0.744098 9.46734 0.744098 6.34315 3.86829C3.21895 6.99249 3.21895 12.0578 6.34315 15.182C9.22833 18.0672 13.769 18.2879 16.9075 15.8442C16.921 15.8595 16.9351 15.8745 16.9497 15.8891L21.1924 20.1317C21.5829 20.5223 22.2161 20.5223 22.6066 20.1317C22.9971 19.7412 22.9971 19.1081 22.6066 18.7175L18.364 14.4749C18.3493 14.4603 18.3343 14.4462 18.319 14.4326ZM16.2426 5.28251C18.5858 7.62565 18.5858 11.4246 16.2426 13.7678C13.8995 16.1109 10.1005 16.1109 7.75736 13.7678C5.41421 11.4246 5.41421 7.62565 7.75736 5.28251C10.1005 2.93936 13.8995 2.93936 16.2426 5.28251Z" fill="currentColor"></path></svg>
                    <i class="icon-search">
                     </i>
                    </span>
                    <div id="clicked" class="search-x-auto none">
                       <div class="results-x-live">
                          <span class="auto-comp-decs">DEVICES</span>
                          <ul class="list-phone-res">
                           @foreach ($recent as $item)
                             <li>
                                <a href="{{ url("/mobiles/$item->slug") }}">
                                <img
                                   src="{{ asset('uploads') }}/{{ $item->product_image }}"
                                   alt=""
                                   />
                                <span>{{ $item->title }}</span>
                                </a>
                             </li>
                             @endforeach
                             {{-- <a class="more-device-search" href="">More Results</a>  --}}
                          </ul>
                       </div>
                    </div>
                    <div class="search-x-btn">
                    </div>
                 </form>
              </div>
              <div class="social-icons">
                 <a href="#"><i class="icon-bell"></i></a>
                 <span class="bar"></span>
                 <a href="#"><i class="icon-store"></i></a>
                 <a href="{{ url('/compare') }}"><i class="icon-compare"></i></a>
                 <a target="_blank" href="https://evarena.org"><i class="icon-car"></i></a>
                 <a target="_blank" href="https://twitter.com/gizbirdofficial"><i class="icon-twitter"></i></a>
                 <a target="_blank" href="https://www.facebook.com/gizbird/"><i class="icon-facebook-f"></i></a>
                 <span class="bar"></span>
                 @if(session()->has('USER_LOGIN'))
                 <a href="{{ url('/user/profile') }}"><i class="icon-user"></i></a>
                 <a href="{{ url('user/logout') }}"><i class="icon-logout"></i></a>
              @else 
                 <a href="{{ url('user/login') }}"><i style="font-size: 30px;" class="icon-login"></i></a>
              @endif
              </div>
           </div>
           <ul id="menu-x" class="menu-x-list"></ul>
        </div>
     </header>
     {{-- Header --}}
      <div id="wrapper" class="long-container">
         <div id="outer" class="row">
            <!-- Ads -->
            <!-- Desktop Header AD -->
            <ins class="adsbygoogle"
               style="display:inline-block;width:1051px;height:90px"
               data-ad-client="ca-pub-7012235217192030"
               data-ad-slot="7437671589"></ins>
            <script>
               (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
            <!-- Ads -->
            <div id="body">
               <div class="review main-body col">
                  <div class="review-box">
                     <div class="review-wrap">
                        @yield('deskbg')
                        <div class="review-header-title-box">
                           <div class="blur review-bg"></div>
                           @yield('review-box-header')
                        </div>
                        <div class="high-light-features">
                           @yield('other-page-title')
                        </div>
                     </div>
                     <div class="scpecs-option">
                        @yield('specs-option')
                     </div>
                  </div>
                  {{-- Main Content --}}
                  @yield('content')
                {{-- Main  Body  --}}
               </div>
               <aside class="left-area col left" style="padding-bottom: 0;">
                  <div class="brand-menu">
                     <p class="finder"><a href="{{ url('/finder') }}">Phone Finder</a></p>
                     <ul>
                        @foreach ($all_brand as $item)
                        <li><a href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>                          
                        @endforeach
                     </ul>
                     <p class="finder"><a href="{{ url('/brands') }}">MORE BRANDS</a></p>
                  </div>
                  <!-- Desktop Aside AD -->
                  <ins class="adsbygoogle"
                     style="display:block"
                     data-ad-client="ca-pub-7012235217192030"
                     data-ad-slot="5575609786"
                     data-ad-format="auto"
                     data-full-width-responsive="true"></ins>
                  <script>
                     (adsbygoogle = window.adsbygoogle || []).push({});
                  </script>
                  @yield('aside')
               </aside>
            </div>
         </div>
      </div>
      @yield('upper-footer')
      <footer>
            <div class="footer">
               <div class="social">
                  <a rel="nofollow" target="_blank" href="https://twitter.com/gizbirdofficial"><i class="icon-twitter"></i></a>
                  <a rel="nofollow" target="_blank" href="https://facebook.com/gizbird"><i class="icon-facebook-f"></i></a>
                  <a rel="nofollow" target="_blank" href="#"><i class="icon-telegram"></i></a>
                  <a rel="nofollow" target="_blank" href="#"><i class="icon-instagram"></i></a>
               </div>
               <ul class="footer-menu-list">
                  <li><a href="{{ config('app.url') }}">Home</a></li>
                  <li><a href="{{ url('/about') }}">About</a></li>
                  <li><a href="{{ url('/contact') }}">Contact</a></li>
                  <li><a href="{{ url('/privacy') }}">Privacy Policy</a></li>
                  <li><a href="{{ url('/ads') }}">Advertise With Us</a></li>
               </ul>
               <p class="copyright">
                  © 2022 Evarena. All rights reserved
               </p>
            </div>
         </footer>
         <script>
            var LIVE_SEARCH = "{{ route('live_search') }}";
         </script>
         <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
      <script src="{{ asset('desktop/app.js') }}"></script>
      @yield('script')
   </body>
</html>