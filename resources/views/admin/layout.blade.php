<html lang="en">
    <head>
    <title>GizBird - Admin</title>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portal - Bootstrap 5 Admin Dashboard Template For Developers">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="author" content="Xiaoying Riley at 3rd Wave Media">    
    {{-- <link rel="shortcut icon" href="{{ asset('images/gizbird-logo.png') }}" type="image/x-icon"> --}}
    <!-- FontAwesome JS-->
    <!-- App CSS -->  
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link id="theme-style" rel="stylesheet" href="{{ asset('admin/styles.min.css') }}">
    <link id="theme-style" rel="stylesheet" href="{{ asset('admin/app.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/dropzone.css') }}" type="text/css" />
</head> 
<body class="app">   
    <header class="app-header fixed-top">
        <div class="app-header-inner">
           <div class="container-fluid py-2">
              <div class="app-header-content">
                 <div class="row justify-content-between align-items-center">
                    <div class="col-auto">
                       <a id="sidepanel-toggler" class="sidepanel-toggler d-inline-block d-xl-none" href="#">
                          <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 30 30" role="img">
                             <title>Menu</title>
                             <path stroke="currentColor" stroke-linecap="round" stroke-miterlimit="10" stroke-width="2" d="M4 7h22M4 15h22M4 23h22"></path>
                          </svg>
                       </a>
                    </div>
                    <!--//col-->
                    <div class="search-mobile-trigger d-sm-none col">
                       <i class="search-mobile-trigger-icon fas fa-search"></i>
                    </div>
                    <!--//col-->
                    <div class="app-search-box col">
                       <form method="GET" class="app-search-form" action="{{route('device.search')}}">   
                          <input type="text" placeholder="Search..." name="q" class="form-control search-input">
                       </form>
                    </div>
                    <!--//app-search-box-->
                    <div class="app-utilities col-auto">
                       <div class="app-utility-item app-notifications-dropdown dropdown">
                          <a class="dropdown-toggle no-toggle-arrow" id="notifications-dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false" title="Notifications">
                             <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-bell icon" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path d="M8 16a2 2 0 0 0 2-2H6a2 2 0 0 0 2 2z"></path>
                                <path fill-rule="evenodd" d="M8 1.918l-.797.161A4.002 4.002 0 0 0 4 6c0 .628-.134 2.197-.459 3.742-.16.767-.376 1.566-.663 2.258h10.244c-.287-.692-.502-1.49-.663-2.258C12.134 8.197 12 6.628 12 6a4.002 4.002 0 0 0-3.203-3.92L8 1.917zM14.22 12c.223.447.481.801.78 1H1c.299-.199.557-.553.78-1C2.68 10.2 3 6.88 3 6c0-2.42 1.72-4.44 4.005-4.901a1 1 0 1 1 1.99 0A5.002 5.002 0 0 1 13 6c0 .88.32 4.2 1.22 6z"></path>
                             </svg>
                             <span class="icon-badge">3</span>
                          </a>
                          <!--//dropdown-toggle-->
                          <div class="dropdown-menu p-0" aria-labelledby="notifications-dropdown-toggle">
                             <div class="dropdown-menu-header p-3">
                                <h5 class="dropdown-menu-title mb-0">Notifications</h5>
                             </div>
                             <!--//dropdown-menu-title-->
                             <div class="dropdown-menu-content">
                                <div class="item p-3">
                                   <div class="row gx-2 justify-content-between align-items-center">
                                      <div class="col-auto">
                                      </div>
                                      <!--//col-->
                                      <div class="col">
                                         <div class="info">
                                            <div class="desc">Amy shared a file with you. Lorem ipsum dolor sit amet, consectetur adipiscing elit. </div>
                                            <div class="meta"> 2 hrs ago</div>
                                         </div>
                                      </div>
                                      <!--//col--> 
                                   </div>
                                   <!--//row-->
                                   <a class="link-mask" href="notifications.html"></a>
                                </div>
                                <!--//item-->
                                <div class="item p-3">
                                   <div class="row gx-2 justify-content-between align-items-center">
                                      <div class="col-auto">
                                         <div class="app-icon-holder">
                                            <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-receipt" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                               <path fill-rule="evenodd" d="M1.92.506a.5.5 0 0 1 .434.14L3 1.293l.646-.647a.5.5 0 0 1 .708 0L5 1.293l.646-.647a.5.5 0 0 1 .708 0L7 1.293l.646-.647a.5.5 0 0 1 .708 0L9 1.293l.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .708 0l.646.647.646-.647a.5.5 0 0 1 .801.13l.5 1A.5.5 0 0 1 15 2v12a.5.5 0 0 1-.053.224l-.5 1a.5.5 0 0 1-.8.13L13 14.707l-.646.647a.5.5 0 0 1-.708 0L11 14.707l-.646.647a.5.5 0 0 1-.708 0L9 14.707l-.646.647a.5.5 0 0 1-.708 0L7 14.707l-.646.647a.5.5 0 0 1-.708 0L5 14.707l-.646.647a.5.5 0 0 1-.708 0L3 14.707l-.646.647a.5.5 0 0 1-.801-.13l-.5-1A.5.5 0 0 1 1 14V2a.5.5 0 0 1 .053-.224l.5-1a.5.5 0 0 1 .367-.27zm.217 1.338L2 2.118v11.764l.137.274.51-.51a.5.5 0 0 1 .707 0l.646.647.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.646.646.646-.646a.5.5 0 0 1 .708 0l.509.509.137-.274V2.118l-.137-.274-.51.51a.5.5 0 0 1-.707 0L12 1.707l-.646.647a.5.5 0 0 1-.708 0L10 1.707l-.646.647a.5.5 0 0 1-.708 0L8 1.707l-.646.647a.5.5 0 0 1-.708 0L6 1.707l-.646.647a.5.5 0 0 1-.708 0L4 1.707l-.646.647a.5.5 0 0 1-.708 0l-.509-.51z"></path>
                                               <path fill-rule="evenodd" d="M3 4.5a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 1 1 0 1h-6a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h6a.5.5 0 0 1 0 1h-6a.5.5 0 0 1-.5-.5zm8-6a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5zm0 2a.5.5 0 0 1 .5-.5h1a.5.5 0 0 1 0 1h-1a.5.5 0 0 1-.5-.5z"></path>
                                            </svg>
                                         </div>
                                      </div>
                                      <!--//col-->
                                      <div class="col">
                                         <div class="info">
                                            <div class="desc">You have a new invoice. Proin venenatis interdum est.</div>
                                            <div class="meta"> 1 day ago</div>
                                         </div>
                                      </div>
                                      <!--//col-->
                                   </div>
                                   <!--//row-->
                                   <a class="link-mask" href="notifications.html"></a>
                                </div>
                                <!--//item-->
                                <div class="item p-3">
                                   <div class="row gx-2 justify-content-between align-items-center">
                                      <div class="col-auto">
                                         <div class="app-icon-holder icon-holder-mono">
                                            <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-bar-chart-line" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                               <path fill-rule="evenodd" d="M11 2a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v12h.5a.5.5 0 0 1 0 1H.5a.5.5 0 0 1 0-1H1v-3a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v3h1V7a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v7h1V2zm1 12h2V2h-2v12zm-3 0V7H7v7h2zm-5 0v-3H2v3h2z"></path>
                                            </svg>
                                         </div>
                                      </div>
                                      <!--//col-->
                                      <div class="col">
                                         <div class="info">
                                            <div class="desc">Your report is ready. Proin venenatis interdum est.</div>
                                            <div class="meta"> 3 days ago</div>
                                         </div>
                                      </div>
                                      <!--//col-->
                                   </div>
                                   <!--//row-->
                                   <a class="link-mask" href="notifications.html"></a>
                                </div>
                                <!--//item-->
                                <div class="item p-3">
                                   <div class="row gx-2 justify-content-between align-items-center">
                                      <div class="col-auto">
                                      </div>
                                      <!--//col-->
                                      <div class="col">
                                         <div class="info">
                                            <div class="desc">James sent you a new message.</div>
                                            <div class="meta"> 7 days ago</div>
                                         </div>
                                      </div>
                                      <!--//col--> 
                                   </div>
                                   <!--//row-->
                                   <a class="link-mask" href="notifications.html"></a>
                                </div>
                                <!--//item-->
                             </div>
                             <!--//dropdown-menu-content-->
                             <div class="dropdown-menu-footer p-2 text-center">
                                <a href="notifications.html">View all</a>
                             </div>
                          </div>
                          <!--//dropdown-menu-->					        
                       </div>
                       <!--//app-utility-item-->
                       <div class="app-utility-item">
                          <a href="settings.html" title="Settings">
                             <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-gear icon" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8.837 1.626c-.246-.835-1.428-.835-1.674 0l-.094.319A1.873 1.873 0 0 1 4.377 3.06l-.292-.16c-.764-.415-1.6.42-1.184 1.185l.159.292a1.873 1.873 0 0 1-1.115 2.692l-.319.094c-.835.246-.835 1.428 0 1.674l.319.094a1.873 1.873 0 0 1 1.115 2.693l-.16.291c-.415.764.42 1.6 1.185 1.184l.292-.159a1.873 1.873 0 0 1 2.692 1.116l.094.318c.246.835 1.428.835 1.674 0l.094-.319a1.873 1.873 0 0 1 2.693-1.115l.291.16c.764.415 1.6-.42 1.184-1.185l-.159-.291a1.873 1.873 0 0 1 1.116-2.693l.318-.094c.835-.246.835-1.428 0-1.674l-.319-.094a1.873 1.873 0 0 1-1.115-2.692l.16-.292c.415-.764-.42-1.6-1.185-1.184l-.291.159A1.873 1.873 0 0 1 8.93 1.945l-.094-.319zm-2.633-.283c.527-1.79 3.065-1.79 3.592 0l.094.319a.873.873 0 0 0 1.255.52l.292-.16c1.64-.892 3.434.901 2.54 2.541l-.159.292a.873.873 0 0 0 .52 1.255l.319.094c1.79.527 1.79 3.065 0 3.592l-.319.094a.873.873 0 0 0-.52 1.255l.16.292c.893 1.64-.902 3.434-2.541 2.54l-.292-.159a.873.873 0 0 0-1.255.52l-.094.319c-.527 1.79-3.065 1.79-3.592 0l-.094-.319a.873.873 0 0 0-1.255-.52l-.292.16c-1.64.893-3.433-.902-2.54-2.541l.159-.292a.873.873 0 0 0-.52-1.255l-.319-.094c-1.79-.527-1.79-3.065 0-3.592l.319-.094a.873.873 0 0 0 .52-1.255l-.16-.292c-.892-1.64.902-3.433 2.541-2.54l.292.159a.873.873 0 0 0 1.255-.52l.094-.319z"></path>
                                <path fill-rule="evenodd" d="M8 5.754a2.246 2.246 0 1 0 0 4.492 2.246 2.246 0 0 0 0-4.492zM4.754 8a3.246 3.246 0 1 1 6.492 0 3.246 3.246 0 0 1-6.492 0z"></path>
                             </svg>
                          </a>
                       </div>
                       <!--//app-utility-item-->
                       <div class="app-utility-item app-user-dropdown dropdown">
                          <a class="dropdown-toggle" id="user-dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button" aria-expanded="false">
                             <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="currentColor" class="bi bi-person-circle" viewBox="0 0 16 16">
                                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                             </svg>
                          </a>
                          <ul class="dropdown-menu" aria-labelledby="user-dropdown-toggle">
                             <li><a class="dropdown-item" href="account.html">Account</a></li>
                             <li><a class="dropdown-item" href="settings.html">Settings</a></li>
                             <li>
                                <hr class="dropdown-divider">
                             </li>
                             <li><a class="dropdown-item" href="logout">Log Out</a></li>
                          </ul>
                       </div>
                       <!--//app-user-dropdown--> 
                    </div>
                    <!--//app-utilities-->
                 </div>
                 <!--//row-->
              </div>
              <!--//app-header-content-->
           </div>
           <!--//container-fluid-->
        </div>
        <!--//app-header-inner-->
        <div id="app-sidepanel" class="app-sidepanel sidepanel-visible">
           <div id="sidepanel-drop" class="sidepanel-drop"></div>
           <div class="sidepanel-inner d-flex flex-column">
              <a href="#" id="sidepanel-close" class="sidepanel-close d-xl-none">×</a>
              <div class="app-branding">
                 <a class="app-logo" href="{{ url('/exe/dashboard') }}"></a><a href='{{ url('/') }}' target="_blank"><img class="logo-icon me-2" src="{{ asset('images/gizbird-logo.png') }}" alt="logo"></a><span class="logo-text">GizBird</span>
              </div>
              <!--//app-branding-->  
              <nav id="app-nav-main" class="app-nav app-nav-main flex-grow-1">
                 <ul class="app-menu list-unstyled accordion" id="menu-accordion">
                    <li class="nav-item">
                       <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                       <a class="nav-link" href="{{ url('/exe/dashboard') }}">
                       <span style="font-size: 19px" class="nav-icon">
                       <i class="fas fa-tachometer-alt"></i>
                       </span>
                       <span class="nav-link-text">Overview</span>
                       </a><!--//nav-link-->
                    </li>
                    <!--//nav-item--><!--//nav-item-->
                    <li class="nav-item has-submenu">
                       <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                       <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#post-1" aria-expanded="false" aria-controls="submenu-1">
                          <span style="font-size: 22px" class="nav-icon">
                             <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                             <i class="fa-solid fa-mobile-button"></i>
                          </span>
                          <span class="nav-link-text">Device</span>
                          <span class="submenu-arrow">
                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                             </svg>
                          </span>
                          <!--//submenu-arrow-->
                       </a>
                       <!--//nav-link-->
                       <div id="post-1" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                          <ul class="submenu-list list-unstyled">
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('exe/add-device') }}">Add Device</a></li>
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/manage-device') }}">Manage Device</a></li>
                          </ul>
                       </div>
                    </li>
                    <!--//nav-item-->
                    <li class="nav-item has-submenu">
                       <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                       <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#brand-1" aria-expanded="false" aria-controls="submenu-1">
                          <span class="nav-icon">
                             <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                             <i style="font-size: 19px" class="fas fa-building"></i>
                          </span>
                          <span class="nav-link-text">Brands</span>
                          <span class="submenu-arrow">
                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                             </svg>
                          </span>
                          <!--//submenu-arrow-->
                       </a>
                       <!--//nav-link-->
                       <div id="brand-1" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                          <ul class="submenu-list list-unstyled">
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('exe/add-brands') }}">Add Brands</a>
                             </li>
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/manage-brands') }}">Manage Brands</a></li>
                          </ul>
                       </div>
                    </li>
                    <!--//nav-item-->
                    <li class="nav-item has-submenu">
                       <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                       <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#cat-1" aria-expanded="false" aria-controls="submenu-1">
                          <span style="font-size: 19px" class="nav-icon">
                             <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                             <i class="fa fa-list-alt" aria-hidden="true"></i>
                          </span>
                          <span class="nav-link-text">Category</span>
                          <span class="submenu-arrow">
                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                             </svg>
                          </span>
                          <!--//submenu-arrow-->
                       </a>
                       <!--//nav-link-->
                       <div id="cat-1" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                          <ul class="submenu-list list-unstyled">
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/add-cat') }}">Add Category</a>
                             </li>
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/manage-cat') }}">Manage Category</a></li>
                          </ul>
                       </div>
                    </li>
                    <!--//nav-item-->
                    <li class="nav-item has-submenu">
                       <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                       <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#compare" aria-expanded="false" aria-controls="submenu-1">
                          <span style="font-size: 19px" class="nav-icon">
                             <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                             <i class="fa-solid fa-code-compare"></i>
                          </span>
                          <span class="nav-link-text">Compare</span>
                          <span class="submenu-arrow">
                             <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                             </svg>
                          </span>
                          <!--//submenu-arrow-->
                       </a>
                       <!--//nav-link-->
                       <div id="compare" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                          <ul class="submenu-list list-unstyled">
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/add-compare')}}">Add Compare</a>
                             </li>
                             <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/manage-compare') }}">Manage Compare</a></li>
                          </ul>
                       </div>
                    </li>
                    <li class="nav-item has-submenu">
                     <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                     <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#Country" aria-expanded="false" aria-controls="submenu-1">
                        <span style="font-size: 19px" class="nav-icon">
                           <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                           <i class="fas fa-globe"></i>
                        </span>
                        <span class="nav-link-text">Country</span>
                        <span class="submenu-arrow">
                           <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                           </svg>
                        </span>
                        <!--//submenu-arrow-->
                     </a>
                     <!--//nav-link-->
                     <div id="Country" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                        <ul class="submenu-list list-unstyled">
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/add-country')}}">Add Country</a>
                           </li>
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/manage-country') }}">Manage Country</a></li>
                        </ul>
                     </div>
                  </li>
                  <li class="nav-item has-submenu">
                     <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                     <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#Comments" aria-expanded="false" aria-controls="submenu-1">
                        <span style="font-size: 19px" class="nav-icon">
                           <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                           <i class="fas fa-comment"></i>
                        </span>
                        <span class="nav-link-text">Comments</span>
                        <span class="submenu-arrow">
                           <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                           </svg>
                        </span>
                        <!--//submenu-arrow-->
                     </a>
                     <!--//nav-link-->
                     <div id="Comments" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                        <ul class="submenu-list list-unstyled">
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/comments') }}">Pending Comments</a></li>
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/comments/approved') }}">Approved Comments</a></li>
                        </ul>
                     </div>
                  </li>
                  <li class="nav-item has-submenu">
                     <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                     <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#Aff-manage" aria-expanded="false" aria-controls="submenu-1">
                        <span style="font-size: 19px" class="nav-icon">
                           <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                           <i class="fas fa-store"></i>
                        </span>
                        <span class="nav-link-text">Affiliate</span>
                        <span class="submenu-arrow">
                           <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                           </svg>
                        </span>
                        <!--//submenu-arrow-->
                     </a>
                     <!--//nav-link-->
                     <div id="Aff-manage" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                        <ul class="submenu-list list-unstyled">
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/affiliates/manage') }}">Affiliates</a></li>
                        </ul>
                     </div>
                  </li>
                    <!--//nav-item-->
                    <li class="nav-item has-submenu">
                     <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                     <a class="nav-link submenu-toggle" href="#" data-bs-toggle="collapse" data-bs-target="#article" aria-expanded="false" aria-controls="submenu-1">
                        <span style="font-size: 19px" class="nav-icon">
                           <!--//Bootstrap Icons: https://icons.getbootstrap.com/ -->
                           <i class="fas fa-pen"></i>
                        </span>
                        <span class="nav-link-text">Article</span>
                        <span class="submenu-arrow">
                           <svg width="1em" height="1em" viewBox="0 0 16 16" class="bi bi-chevron-down" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" d="M1.646 4.646a.5.5 0 0 1 .708 0L8 10.293l5.646-5.647a.5.5 0 0 1 .708.708l-6 6a.5.5 0 0 1-.708 0l-6-6a.5.5 0 0 1 0-.708z"></path>
                           </svg>
                        </span>
                        <!--//submenu-arrow-->
                     </a>
                     <!--//nav-link-->
                     <div id="article" class="collapse submenu submenu-1" data-bs-parent="#menu-accordion">
                        <ul class="submenu-list list-unstyled">
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/add/article') }}">Add Article</a></li>
                           <li class="submenu-item"><a class="submenu-link" href="{{ url('/exe/manage/article') }}">Manage Article</a></li>
                        </ul>
                     </div>
                  </li>
                    <!--//nav-item-->
                 </ul>
                 <!--//app-menu-->
              </nav>
              <!--//app-nav-->
           </div>
           <!--//sidepanel-inner-->
        </div>
        <!--//app-sidepanel-->
     </header>
     <!--//app-header-->
<div class="app-wrapper">	    
    <!--//app-content-->
    @yield('content')
    
</div><!--//app-wrapper-->  
    <!-- Javascript -->  
    <script>
      IMAGE_SEARCH = "{{ route('img.search') }}";
      AFFILIATE_DELETE = "{{ route('affiliate.delete') }}";
    </script>
    <script type="text/javascript" src="//code.jquery.com/jquery-3.6.0.min.js"></script>
    {{-- <script src="https://cdn.ckeditor.com/ckeditor5/36.0.0/classic/ckeditor.js"></script> --}}
    <script src="//cdn.ckeditor.com/4.20.1/standard/ckeditor.js"></script>
    <script src="{{ asset('admin/proper.js') }}"></script>
    <script src="{{ asset('admin/bootstrap.min.js') }}"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
    <script src="{{ asset('admin/dropzone.js') }}"></script>
    <script src="{{ asset('admin/app.js') }}"></script>
 @yield('script')
 </body>
 </html>