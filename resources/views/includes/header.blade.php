<header class="site_header header_layout_1">
    <div class="xb-header stricky">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-lg-2 col-5">
                    <div class="site_logo">
                        <a class="site_link" href="{{ route('/') }}">
                            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}" class="logo_tint"
                                alt="Site Logo White">
                            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.jpg') }}" alt="Site Logo White">
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 col-2">
                    <nav class="main_menu navbar navbar-expand-lg">
                        <div class="main_menu_inner collapse navbar-collapse justify-content-lg-center"
                            id="main_menu_dropdown">
                            <ul class="main_menu_list unordered_list justify-content-center">
                                <li><a href="">About us</a></li>
                                <li><a href="">Terms and Conditions</a></li>
                                <li><a href="">Services</a></li>
                                <li class="dropdown">
                                    <a class="nav-link" href="#" id="projects_submenu" role="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                        Policies
                                    </a>
                                    <ul class="dropdown-menu" aria-labelledby="projects_submenu">
                                        <li><a href="projects.html">Privacy Policy</a></li>
                                        <li><a href="project_details.html">Refund Policy</a></li>
                                        <li><a href="project_details.html">Cancellation Policy</a></li>
                                    </ul>
                                </li>
                                <li><a href="{{ route('front.contact') }}">Contact Us</a></li>
                            </ul>
                        </div>
                    </nav>
                </div>
                <div class="col-lg-4 col-5">
                    <ul class="btns_group p-0 unordered_list justify-content-end">
                        <li>
                            <button class="mobile_menu_btn" type="button" data-bs-toggle="collapse"
                                data-bs-target="#main_menu_dropdown" aria-expanded="false"
                                aria-label="Toggle navigation">
                                <i class="far fa-bars"></i>
                            </button>
                        </li>

                        @php
                            $currenturl = Request::segment(1);
                        @endphp

                        @if (!in_array($currenturl, ['dashboard', 'transactions', 'complaint', 'fetch-bill']))
                            @if($currenturl != 'login')
                            <li>
                                <a class="btn bg-dark rounded-pill" href="{{ route('front.login') }}">
                                    <span class="btn_icon">
                                        <i class="fa fa-user"></i>
                                    </span>
                                    <span class="btn_label">Login</span>
                                </a>
                            </li>
                            @endif
                        @else
                            <li class="nav-item dropdown">
                                <a class="btn bg-dark rounded-pill dropdown-toggle" href="#" id="projects_submenu"
                                    role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="btn_icon">
                                        <i class="fa fa-user"></i>
                                    </span>
                                    <span class="btn_label">Vidit</span>
                                </a>
                                <ul class="dropdown-menu" aria-labelledby="projects_submenu">
                                    <li>
                                        <a class="dropdown-item" href="{{ route('front.dashboard') }}">
                                            <i class="fa fa-dashboard"></i> Dashboard
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('front.dashboard') }}">
                                            <i class="fa fa-id-card"></i> Profile
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('front.notifications') }}">
                                            <i class="fa fa-bell"></i> Notifications
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="">
                                            <i class="fa fa-wallet"></i> ₹ 10000000.00 </a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href=""
                                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="fa fa-sign-out-alt"></i> Logout
                                        </a>
                                    </li>
                                </ul>

                            </li>

                            <li>
                                <div class="site_logo">
                                    <a class="site_link" href="{{ route('/') }}">
                                        <img src="{{ assets_url('front/images/logo/my', 'bharat-connect.png') }}"
                                            class="logo_tint" alt="Site Logo White">
                                        <img src="{{ assets_url('front/images/logo/my', 'bharat-connect.jpg') }}"
                                            alt="Site Logo White">
                                    </a>
                                </div>
                            </li>
                        @endif
                    </ul>
                </div>
            </div>
        </div>
    </div>
</header>
