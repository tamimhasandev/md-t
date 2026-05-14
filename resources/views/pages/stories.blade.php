@foreach ($device as $item)
<!DOCTYPE html>
<html amp lang="en">
    <head>
        <meta charset="utf-8"/>
        <script async src="https://cdn.ampproject.org/v0.js"></script>
        <script async custom-element="amp-story" src="https://cdn.ampproject.org/v0/amp-story-1.0.js"></script>
        <script src="https://cdn.ampproject.org/v0/amp-story-auto-ads-0.1.js" async="" custom-element="amp-story-auto-ads"></script>
        <script async custom-element="amp-analytics" src="https://cdn.ampproject.org/v0/amp-analytics-0.1.js"></script>
        <title>{{ $item->title }} Specs - {{ config('app.name') }}</title>
        <link rel="canonical" href="{{ Request::url() }}"/>
        <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1"/>
        <style amp-boilerplate>
            body {
                -webkit-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
                -moz-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
                -ms-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
                animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            }

            @-webkit-keyframes -amp-start {
                from {
                    visibility: hidden;
                }

                to {
                    visibility: visible;
                }
            }

            @-moz-keyframes -amp-start {
                from {
                    visibility: hidden;
                }

                to {
                    visibility: visible;
                }
            }

            @-ms-keyframes -amp-start {
                from {
                    visibility: hidden;
                }

                to {
                    visibility: visible;
                }
            }

            @-o-keyframes -amp-start {
                from {
                    visibility: hidden;
                }

                to {
                    visibility: visible;
                }
            }

            @keyframes -amp-start {
                from {
                    visibility: hidden;
                }

                to {
                    visibility: visible;
                }
            }
        </style>
        <style amp-custom>
           

            @font-face {
                font-family: "icon";
                src: url("{{ asset('/') }}fonts/webfonts.woff");
            }
            i, #icon {
                font-family: "icon";
            }

            li#icon:before {
                position: unset;
                top: unset;
                left: unset;
                -ms-transform: unset;
                transform: unset;
                float: left;
                position: relative;
                top: 0;
                padding-right: 8px;
                display: -ms-flexbox;
                display: flex;
                -ms-flex-align: center;
                align-items: center;
                font-size: 20px;
                height: 100%;
                display: block;
            }

            .icon-square:before {
                content: "\e915";
            }

            .icon-camera:before {
                content: "\e903";
            }

            .icon-cpu:before {
                content: "\e909";
            }

            .icon-car-battery:before {
                content: "\e904";
            }

            .icon-heart:before {
                content: "\e90b";
            }

            body {
                font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen, Ubuntu, Cantarell, "Open Sans", "Helvetica Neue", sans-serif;
            }

            .main-image {
                position: relative;
                width: 60%;
                margin: auto;
                margin-bottom: 10px;
            }

            .main-image > img {
                display: block;
                width: 48vw;
                width: calc(50vw - 20px);
                padding: 0 10px;
                opacity: 0.953;
            }

            .quick-specs {
                position: relative;
                z-index: 1;
                padding: 0;
                overflow: hidden;
                white-space: nowrap;
                border-radius: 10px;
                box-shadow: rgb(0 0 0 / 5%) 0 0 0 1px;
            }

            .specs-swiper {
                position: relative;
                width: 100%;
                height: 100%;
                z-index: 1;
                display: -ms-flexbox;
                transition-property: transform;
                box-sizing: content-box;
                white-space: nowrap;
                transition-duration: 0ms;
                background: #f7f9fa;
            }

            ul.quick-first {
                padding: 10px;
                vertical-align: top;
                white-space: normal;
                display: grid;
                justify-content: space-between;
                position: relative;
                background-color: #fff;
                border: 1px solid transparent;
                grid-template-columns: 50% 50%;
            }

            ul.quick-first > li {
                position: relative;
                /* padding: 0; */
                list-style: none;
                color: #7c7c7c;
                display: grid;
                text-align: center;
                margin-bottom: 10px;
            }

            .quick-last {
                display: none;
            }

            span.bold-ext {
                display: inline-block;
                max-width: 70%;
                max-width: calc(100% - 50px);
                max-height: 1em;
                overflow: hidden;
                text-overflow: ellipsis;
                vertical-align: -webkit-baseline-middle;
                vertical-align: -moz-middle-with-baseline;
                font-weight: 500;
                font-size: 15px;
            }

            span.ext-desc {
                overflow: hidden;
                text-overflow: ellipsis;
                vertical-align: bottom;
                font-size: 11px;
                font-family: system-ui;
                display: block;
                text-align: center;
                width: 100%;
                color: #3d3d3d;
                max-width: 100%;
            }

            #icon > strong {
                vertical-align: top;
                display: block;
                font-family: system-ui;
            }

            h1, h2 {
                text-align: center;
                clear: both;
                margin: 0;
                position: relative;
                font-size: 1.5em;
                line-height: 1.5em;
                font-weight: 700;
                color: #2e2e2e;
                text-transform: uppercase;
                text-shadow: 1px 1px 2px rgb(0 0 0 / 40%);
            }

            .display > div {
                font-size: 120px;
                text-align: center;
                color: #fff;
                text-shadow: rgba(17, 17, 26, 0.05) 0px 1px 0px, rgba(17, 17, 26, 0.1) 0px 0px 8px;
            }

            span.bold-ext.specs {
                width: auto;
                max-width: initial;
                margin-bottom: 7px;
                max-height: initial;
                font-weight: 600;
                display:block;
            }

            span.ext-desc.specs-des {
                font-size: 15px;
            }

            .specs-list:nth-child(odd) {
                margin-right: 10px;
            }

            li.specs-list {
                background: #ffffdfb8;
                border-radius: 5px;
                padding: 10px;
            }

            .last-logo-wrap {
                text-align: center;
            }

            .main-image.top {
                margin-top: 15px;
            }
        </style>
        <noscript>
            <style amp-boilerplate>
                body {
                    -webkit-animation: none;
                    -moz-animation: none;
                    -ms-animation: none;
                    animation: none;
                }
            </style>
        </noscript>
    </head>
    <body>

            @php
                if (!preg_match('/(\d+(\.\d+)*)/', $item->Size, $matches)) {
                } else {$d_size = ($matches[1]);}
                $pixels =  str_replace(' ', '',strstr($item->Resolution,'p',true));
                $cam =  str_replace(' ', '',strstr($item->BackCamera,'MP',true));
                 $vid =  str_replace(' ', '',strstr($item->Video,'fps',true));
                 $bat =  str_replace(' ', '',strstr($item->Capacity,'m',true));
                 $ram =  strspn($item->RAM, "0123456789");
              @endphp
        <amp-story standalone title="{{ $item->title }}" publisher="Gizbird" publisher-logo-src="{{ asset('favicon') }}/apple-touch-icon.png" poster-portrait-src="{{ asset('/uploads') }}/{{ $item->product_image }}">
            <amp-story-page id="my-first-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="Background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <h1>{{ $item->title }}</h1>
                    <div class="wrapper">
                        <div class="main-image">
                            <div class="image-vue">
                                <amp-img src="{{ asset('/uploads') }}/{{ $item->product_image }}" width="168" height="222" layout="responsive" alt="{{ $item->title }}"></amp-img>
                            </div>
                        </div>
                        <div class="quick-specs">
                            <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px)">
                                <ul class="quick-first">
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
                                        <span style="height: 14px" class="ext-desc">{{ $item->Chipset }}</span>
                                    </li>
                                    <li id="icon" class="iconic icon-car-battery">
                                        <strong>
                                            <span class="bold-ext">{{ $bat }}mAh</span>
                                        </strong>
                                        <span class="ext-desc">{{ $item->BatteryType }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
            </amp-story-page>
            
            <amp-story-page id="my-second-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <div class="display">
                        
                        <h2>Display</h2>
                    </div>
                    <div class="wrapper">
                        <div class="quick-specs">
                            <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px)">
                                <ul class="quick-first">
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Size</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Size }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Display Type </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->DisplayType }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Resolution</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Resolution }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Pixel Density </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->PixelDensity }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Multitouch</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Multitouch }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Display Protection </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->DisplayProtection }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
            </amp-story-page>
            <amp-story-page id="my-third-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <div class="display">
                      
                        <h2>DESIGN</h2>
                    </div>
                    <div class="wrapper">
                        <div class="quick-specs">
                            <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px)">
                                <ul class="quick-first">
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Dimensions</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Dimensions }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Weight</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Weight }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Colors</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Colors }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Body Material </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->BodyMaterial }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">SIMs</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->SIMs }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Water &amp; Dust</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->WaterDust }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
            </amp-story-page>
            <amp-story-page id="my-fourth-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <div class="display">
                       
                        <h2>PERFORMANCE</h2>
                    </div>
                    <div class="wrapper">
                        <div class="quick-specs">
                            <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px)">
                                <ul class="quick-first">
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">OS</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->OperatingSystem }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Chipset</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Chipset }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">CPU</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->CPU }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">GPU </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->GPU }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">RAM </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->RAM }} </span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Storage</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Storage }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Card Slot </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->CardSlot }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
            </amp-story-page>
            <amp-story-page id="my-fifth-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <div class="display">
                        <h2>CAMERA</h2>
                    </div>
                    <div class="wrapper">
                        <div class="quick-specs">
                            <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px)">
                                <ul class="quick-first">
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Back Camera </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->BackCamera }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Features </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Features }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Video</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Video }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Front</span>
                                        </strong>
                                        <span class="ext-desc specs-des">16 MP, f/2.5, 25mm (wide), 1/3.09 </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
            </amp-story-page>
            <amp-story-page id="my-sixth-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <div class="display">
                        <h2>BATTERY</h2>
                    </div>
                    <div class="wrapper">
                        <div class="quick-specs">
                            <div class="specs-swiper" style="transform: translate3d(0px, 0px, 0px)">
                                <ul class="quick-first">
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Battery Type </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->BatteryType }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Capacity </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Capacity }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Placement </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->Placement }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Talk Time </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->TalkTime }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Stand By </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->StandBy }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Fast Charging </span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->FastCharging }}</span>
                                    </li>
                                    <li class="specs-list">
                                        <strong>
                                            <span class="bold-ext specs">Wireless Charging</span>
                                        </strong>
                                        <span class="ext-desc specs-des">{{ $item->WirelessCharging }}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
            </amp-story-page>
            <amp-story-page id="my-last-page">
                <amp-story-grid-layer template="fill">
                    <amp-img src="{{ asset('uploads') }}/{{ 'white-bg.webp' }}" width="900" height="1600" alt="background"></amp-img>
                </amp-story-grid-layer>
                <amp-story-grid-layer template="vertical">
                    <div class="wrapper">
                        <div class="last-logo-wrap">
                            <amp-img src="https://www.gizbird.com/favicon/apple-touch-icon.png" width="100" height="100" alt="background"></amp-img>
                            <h2>Thanks</h2>
                        </div>
                        <div class="main-image top">
                            <div class="image-vue">
                                <amp-img src="{{ asset('/uploads') }}/{{ $item->product_image }}" width="168" height="222" layout="responsive" alt="{{ $item->title }}"></amp-img>
                            </div>
                        </div>
                    </div>
                </amp-story-grid-layer>
                <amp-story-page-outlink
                    layout="nodisplay"
                    cta-image="none">
                        <a href="{{ url('/') }}/mobiles/{{ $item->slug }}">Full Specs</a>
                    </amp-story-page-outlink>
            </amp-story-page>
            <amp-story-auto-ads>
			<script type="application/json">
				{
					"ad-attributes": {
						"type": "adsense",
						"data-ad-client": "pub-7012235217192030",
						"data-ad-slot": "7841310891"
					}
				}
			</script>
		</amp-story-auto-ads>
        <amp-analytics type="gtag" data-credentials="include">
        <script type="application/json">
        {
        "vars" : {
            "gtag_id": "UA-255946212-1",
            "config" : {
            "UA-255946212-1": { "groups": "default" }
            }
        }
        }
        </script>
        </amp-analytics>
        </amp-story>
        
    </body>
</html>
@endforeach
