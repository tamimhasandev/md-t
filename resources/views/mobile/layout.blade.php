<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#fff" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=2">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @yield('meta')
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('mobile/styles.css') }}">
    @yield('head')
    <link rel="canonical" href="{{ Request::url() }}"/>
    {{-- Favicons --}}
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('favicon') }}/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon') }}/favicon-32x32.png">
    {{-- Favicons --}}
    {{-- Rocket Loader --}}
    <script>
  class RocketLoader{constructor(){this.triggerEvents=["keydown","mousedown","mousemove","touchmove","touchstart","touchend","wheel"],this.userEventHandler=this._triggerListener.bind(this),this.touchStartHandler=this._onTouchStart.bind(this),this.touchMoveHandler=this._onTouchMove.bind(this),this.touchEndHandler=this._onTouchEnd.bind(this),this.clickHandler=this._onClick.bind(this),this.interceptedClicks=[],window.addEventListener("pageshow",(e=>{this.persisted=e.persisted})),window.addEventListener("DOMContentLoaded",(()=>{this._preconnect3rdParties()})),this.delayedScripts={normal:[],async:[],defer:[]},this.allJQueries=[]}_addUserInteractionListener(e){document.hidden?e._triggerListener():(this.triggerEvents.forEach((t=>window.addEventListener(t,e.userEventHandler,{passive:!0}))),window.addEventListener("touchstart",e.touchStartHandler,{passive:!0}),window.addEventListener("mousedown",e.touchStartHandler),document.addEventListener("visibilitychange",e.userEventHandler))}_removeUserInteractionListener(){this.triggerEvents.forEach((e=>window.removeEventListener(e,this.userEventHandler,{passive:!0}))),document.removeEventListener("visibilitychange",this.userEventHandler)}_onTouchStart(e){"HTML"!==e.target.tagName&&(window.addEventListener("touchend",this.touchEndHandler),window.addEventListener("mouseup",this.touchEndHandler),window.addEventListener("touchmove",this.touchMoveHandler,{passive:!0}),window.addEventListener("mousemove",this.touchMoveHandler),e.target.addEventListener("click",this.clickHandler),this._renameDOMAttribute(e.target,"onclick","rocket-onclick"))}_onTouchMove(e){window.removeEventListener("touchend",this.touchEndHandler),window.removeEventListener("mouseup",this.touchEndHandler),window.removeEventListener("touchmove",this.touchMoveHandler,{passive:!0}),window.removeEventListener("mousemove",this.touchMoveHandler),e.target.removeEventListener("click",this.clickHandler),this._renameDOMAttribute(e.target,"rocket-onclick","onclick")}_onTouchEnd(e){window.removeEventListener("touchend",this.touchEndHandler),window.removeEventListener("mouseup",this.touchEndHandler),window.removeEventListener("touchmove",this.touchMoveHandler,{passive:!0}),window.removeEventListener("mousemove",this.touchMoveHandler)}_onClick(e){e.target.removeEventListener("click",this.clickHandler),this._renameDOMAttribute(e.target,"rocket-onclick","onclick"),this.interceptedClicks.push(e),e.preventDefault(),e.stopPropagation(),e.stopImmediatePropagation()}_replayClicks(){window.removeEventListener("touchstart",this.touchStartHandler,{passive:!0}),window.removeEventListener("mousedown",this.touchStartHandler),this.interceptedClicks.forEach((e=>{e.target.dispatchEvent(new MouseEvent("click",{view:e.view,bubbles:!0,cancelable:!0}))}))}_renameDOMAttribute(e,t,n){e.hasAttribute&&e.hasAttribute(t)&&(event.target.setAttribute(n,event.target.getAttribute(t)),event.target.removeAttribute(t))}_triggerListener(){this._removeUserInteractionListener(this),"loading"===document.readyState?document.addEventListener("DOMContentLoaded",this._loadEverythingNow.bind(this)):this._loadEverythingNow()}_preconnect3rdParties(){let e=[];document.querySelectorAll("script[type=rocketload]").forEach((t=>{if(t.hasAttribute("src")){const n=new URL(t.src).origin;n!==location.origin&&e.push({src:n,crossOrigin:t.crossOrigin||"module"===t.getAttribute("data-rocket-type")})}})),e=[...new Map(e.map((e=>[JSON.stringify(e),e]))).values()],this._batchInjectResourceHints(e,"preconnect")}async _loadEverythingNow(){this.lastBreath=Date.now(),this._delayEventListeners(),this._delayJQueryReady(this),this._handleDocumentWrite(),this._registerAllDelayedScripts(),this._preloadAllScripts(),await this._loadScriptsFromList(this.delayedScripts.normal),await this._loadScriptsFromList(this.delayedScripts.defer),await this._loadScriptsFromList(this.delayedScripts.async);try{await this._triggerDOMContentLoaded(),await this._triggerWindowLoad()}catch(e){}window.dispatchEvent(new Event("rocket-allScriptsLoaded")),this._replayClicks()}_registerAllDelayedScripts(){document.querySelectorAll("script[type=rocketload]").forEach((e=>{e.hasAttribute("src")?e.hasAttribute("async")&&!1!==e.async?this.delayedScripts.async.push(e):e.hasAttribute("defer")&&!1!==e.defer||"module"===e.getAttribute("data-rocket-type")?this.delayedScripts.defer.push(e):this.delayedScripts.normal.push(e):this.delayedScripts.normal.push(e)}))}async _transformScript(e){return await this._littleBreath(),new Promise((t=>{const n=document.createElement("script");[...e.attributes].forEach((e=>{let t=e.nodeName;"type"!==t&&("data-rocket-type"===t&&(t="type"),n.setAttribute(t,e.nodeValue))})),e.hasAttribute("src")?(n.addEventListener("load",t),n.addEventListener("error",t)):(n.text=e.text,t());try{e.parentNode.replaceChild(n,e)}catch(e){t()}}))}async _loadScriptsFromList(e){const t=e.shift();return t?(await this._transformScript(t),this._loadScriptsFromList(e)):Promise.resolve()}_preloadAllScripts(){this._batchInjectResourceHints([...this.delayedScripts.normal,...this.delayedScripts.defer,...this.delayedScripts.async],"preload")}_batchInjectResourceHints(e,t){var n=document.createDocumentFragment();e.forEach((e=>{if(e.src){const i=document.createElement("link");i.href=e.src,i.rel=t,"preconnect"!==t&&(i.as="script"),e.getAttribute&&"module"===e.getAttribute("data-rocket-type")&&(i.crossOrigin=!0),e.crossOrigin&&(i.crossOrigin=e.crossOrigin),n.appendChild(i)}})),document.head.appendChild(n)}_delayEventListeners(){let e={};function t(t,n){!function(t){function n(n){return e[t].eventsToRewrite.indexOf(n)>=0?"rocket-"+n:n}e[t]||(e[t]={originalFunctions:{add:t.addEventListener,remove:t.removeEventListener},eventsToRewrite:[]},t.addEventListener=function(){arguments[0]=n(arguments[0]),e[t].originalFunctions.add.apply(t,arguments)},t.removeEventListener=function(){arguments[0]=n(arguments[0]),e[t].originalFunctions.remove.apply(t,arguments)})}(t),e[t].eventsToRewrite.push(n)}function n(e,t){let n=e[t];Object.defineProperty(e,t,{get:()=>n||function(){},set(i){e["rocket"+t]=n=i}})}t(document,"DOMContentLoaded"),t(window,"DOMContentLoaded"),t(window,"load"),t(window,"pageshow"),t(document,"readystatechange"),n(document,"onreadystatechange"),n(window,"onload"),n(window,"onpageshow")}_delayJQueryReady(e){let t=window.jQuery;Object.defineProperty(window,"jQuery",{get:()=>t,set(n){if(n&&n.fn&&!e.allJQueries.includes(n)){n.fn.ready=n.fn.init.prototype.ready=function(t){e.domReadyFired?t.bind(document)(n):document.addEventListener("rocket-DOMContentLoaded",(()=>t.bind(document)(n)))};const t=n.fn.on;n.fn.on=n.fn.init.prototype.on=function(){if(this[0]===window){function e(e){return e.split(" ").map((e=>"load"===e||0===e.indexOf("load.")?"rocket-jquery-load":e)).join(" ")}"string"==typeof arguments[0]||arguments[0]instanceof String?arguments[0]=e(arguments[0]):"object"==typeof arguments[0]&&Object.keys(arguments[0]).forEach((t=>{delete Object.assign(arguments[0],{[e(t)]:arguments[0][t]})[t]}))}return t.apply(this,arguments),this},e.allJQueries.push(n)}t=n}})}async _triggerDOMContentLoaded(){this.domReadyFired=!0,await this._littleBreath(),document.dispatchEvent(new Event("rocket-DOMContentLoaded")),await this._littleBreath(),window.dispatchEvent(new Event("rocket-DOMContentLoaded")),await this._littleBreath(),document.dispatchEvent(new Event("rocket-readystatechange")),await this._littleBreath(),document.rocketonreadystatechange&&document.rocketonreadystatechange()}async _triggerWindowLoad(){await this._littleBreath(),window.dispatchEvent(new Event("rocket-load")),await this._littleBreath(),window.rocketonload&&window.rocketonload(),await this._littleBreath(),this.allJQueries.forEach((e=>e(window).trigger("rocket-jquery-load"))),await this._littleBreath();const e=new Event("rocket-pageshow");e.persisted=this.persisted,window.dispatchEvent(e),await this._littleBreath(),window.rocketonpageshow&&window.rocketonpageshow({persisted:this.persisted})}_handleDocumentWrite(){const e=new Map;document.write=document.writeln=function(t){const n=document.currentScript,i=document.createRange(),r=n.parentElement;let o=e.get(n);void 0===o&&(o=n.nextSibling,e.set(n,o));const s=document.createDocumentFragment();i.setStart(s,0),s.appendChild(i.createContextualFragment(t)),r.insertBefore(s,o)}}async _littleBreath(){Date.now()-this.lastBreath>45&&(await this._requestAnimFrame(),this.lastBreath=Date.now())}async _requestAnimFrame(){return document.hidden?new Promise((e=>setTimeout(e))):new Promise((e=>requestAnimationFrame(e)))}static run(){const e=new RocketLoader;e._addUserInteractionListener(e)}}RocketLoader.run();
  </script>
  <script type="rocketload">
        dataLayer = [];
    </script>
 <!-- Google Tag Manager -->
 <script type="rocketload">(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-WLXS2R7');</script>
<!-- End Google Tag Manager -->
<script type="rocketload" src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7012235217192030"
     crossorigin="anonymous"></script>
</head>
<body>
   <div class="header-app">
    <header class="header">
        <button title="bar" class="menu-bar-x open-mobile-menu lines-button-x"><span id="lines" class="lines-x"></span></button>
        <div class="head">
            <a title="gizbird" style="display: block;" href="{{ config('app.url'); }}" class="header-logo"><img width="141px" height="35.25px" src="{{ asset('images/gizbird.webp') }}" alt=""></a>
        </div>
        @if (Session::has('USER_LOGIN'))
        <button title="profile" class="menu-bar sing-option"><a title="profile" href="{{ url('/user/profile') }}"><i class="icon-user"></i></a></button>
        @else
        <button title="login" class="menu-bar sing-option"><a title="login" href="{{ url('/user/login') }}"><i class="icon-login"></i></a></button>
        @endif
        <div class="hidden-mobile-menu">
         <div class="brand-list-wrapper">
            <ul class="m-social">
               <li><a title="compare" href="{{ url('/compare') }}"><i class="icon-compare"></i></a></li>
               <li><a title="evarena" href="{{ 'https://www.evarena.org' }}"><i class="icon-car"></i></a></li>
               <li><a title="store" href="#"><i class="icon-store"></i></a></li>
               <li><a target="_blank" title="twitter" href="https://twitter.com/gizbirdofficial"><i class="icon-twitter"></i></a></li>
               <li><a target="_blank" title="facebook" href="https://www.facebook.com/gizbird/"><i class="icon-facebook-f"></i></a></li>
            </ul>
           <hr class="spacer">
           <ul class="links left">
            @foreach ($all_brand->slice(0, 3) as $item)
               <li><a title="{{ $item->brand_name }}" href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
               @endforeach
            </ul>
            <ul class="links center">
               @foreach ($all_brand->slice(3, 3) as $item)
               <li><a title="{{ $item->brand_name }}" href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
               @endforeach
            </ul>
            <ul class="links right">
               @foreach ($all_brand->slice(6, 3) as $item)
               <li><a title="{{ $item->brand_name }}" href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
               @endforeach
            </ul>
            <hr class="spacer">
            <ul class="links left">
               @foreach ($all_brand->slice(9, 3) as $item)
               <li><a title="{{ $item->brand_name }}" href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
               @endforeach
            </ul>
            <ul class="links center">
               @foreach ($all_brand->slice(12, 3) as $item)
               <li><a title="{{ $item->brand_name }}" href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
               @endforeach
            </ul>
            <ul class="links right">
               @foreach ($all_brand->slice(15, 2) as $item)
               <li><a title="{{ $item->brand_name }}" href="{{ url('/') }}/brand/{{ strtolower($item->brand_name) }}">{{ $item->brand_name }}</a></li>
               @endforeach
               <li><a title="{{ $item->brand_name }}" href="{{ url('/brands') }}">[...]</a></li>
            </ul>
            <hr class="spacer">
         </div>
            <div class="phone-search">
               <form action="{{ route('search') }}" class="search-item">
                  <input @if (isset($search_Query))
                  value="{{ $search_Query }}"
              @endif name="q" class="search-trem" name="search" type="text" placeholder="Search" autocomplete="off">
                  <div class="search-wrap">
                     <svg style="position: relative;" width="100%" height="100%" viewBox="0 0 24 24"fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M18.319 14.4326C20.7628 11.2941 20.542 6.75347 17.6569 3.86829C14.5327 0.744098 9.46734 0.744098 6.34315 3.86829C3.21895 6.99249 3.21895 12.0578 6.34315 15.182C9.22833 18.0672 13.769 18.2879 16.9075 15.8442C16.921 15.8595 16.9351 15.8745 16.9497 15.8891L21.1924 20.1317C21.5829 20.5223 22.2161 20.5223 22.6066 20.1317C22.9971 19.7412 22.9971 19.1081 22.6066 18.7175L18.364 14.4749C18.3493 14.4603 18.3343 14.4462 18.319 14.4326ZM16.2426 5.28251C18.5858 7.62565 18.5858 11.4246 16.2426 13.7678C13.8995 16.1109 10.1005 16.1109 7.75736 13.7678C5.41421 11.4246 5.41421 7.62565 7.75736 5.28251C10.1005 2.93936 13.8995 2.93936 16.2426 5.28251Z" fill="currentColor"/></svg>
                        <button title="search" class="search-sub"></button>
                  </div>
               </form>
            </div>
           </div>
     </header>
   </div>
     <div class="wrapper-content">
      @yield('content')
      </div>
      <footer>
            <div class="footer">
               <div class="social">
                  <a title="gizbird facebook" target="_blank" href="https://www.facebook.com/gizbird/"><i class="icon-facebook-f"></i></a>
                  <a title="gizbird twitter" target="_blank" href="https://twitter.com/gizbirdofficial"><i class="icon-twitter"></i></a>
                  <a title="gizbird pinterest" target="_blank" href="#"><i class="icon-pinterest-p"></i></a>
                  <a title="gizbird instagram" target="_blank" href="#"><i class="icon-instagram"></i></a>
               </div>
               <ul class="footer-menu-list">
                  <li><a title="gizbird" href="{{ config('app.url') }}">Home</a></li>
                  <li><a title="about" href="{{ url('/about') }}">About</a></li>
                  <li><a title="contact" href="{{ url('/contact') }}">Contact</a></li>
                  <li><a title="privacy policy" href="{{ url('/privacy') }}">Privacy Policy</a></li>
                  <li><a title="Trems and Condition" href="{{ url('/ads') }}">Advertise With Us</a></li>
               </ul>
               <p class="copyright">© 2022 {{ config('app.name') }}. All rights reserved</p>
            </div>
         </footer>
         <script type="rocketload" src="{{ asset('mobile/app.js') }}"></script>
         @yield('script')
</body>
</html>