<div class="app-sidebar">
    <!-- Sidebar Logo -->
    <div class="logo-box">
        <a href="index.html" class="logo-dark">
            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}" class="logo-sm" alt="logo sm">
            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}" class="rounded-circle" alt="logo-sm">
            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.jpg') }}" class="logo-lg" alt="Site Logo White">
        </a>

        <a href="{{ route('front.dashboard') }}" class="logo-light">
            <img src="{{ assets_url('images', 'logo.png') }}" class="logo_tint logo-sm" height="100">
            <img src="{{ assets_url('front/images/logo/my', 'KF-logo.png') }}" class="logo_tint logo-lg">
        </a>
    </div>

    <div class="scrollbar" data-simplebar>

        <ul class="navbar-nav" id="navbar-nav">

            <li class="menu-title">Menu...</li>

            <li class="nav-item">
                <a class="nav-link" href="{{ route('front.dashboard') }}">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:home-3-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> Dashboard </span>
                </a>
            </li>

            {{-- bbps --}}
            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarBbps" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarBbps">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:menu-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> BBPS </span>
                </a>
                <div class="collapse" id="sidebarBbps">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('front.electricity-bill-payment') }}">Electricity
                                Bill Payments</a>
                        </li>
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('front.creditCard-bill-payment') }}">Credit Card
                                Bill Payments</a>
                        </li>
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('front.gas-bill-payment') }}">Gas</a>
                        </li>
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('front.broadband-bill-payment') }}">Broadband
                                Payments</a>
                        </li>
                    </ul>
                </div>
            </li>

            {{-- rent payment --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('front.rent-payment') }}">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:menu-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> Rent Payment </span>
                </a>
            </li>

            {{-- transaction master --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('front.transaction') }}">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:menu-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> Transaction Master </span>
                </a>
            </li>

            {{-- refund master --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('front.refund') }}">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:menu-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> Refund Master </span>
                </a>
            </li>

            {{-- complaint list --}}

            <li class="nav-item">
                <a class="nav-link menu-arrow" href="#sidebarComplaints" data-bs-toggle="collapse" role="button"
                    aria-expanded="false" aria-controls="sidebarComplaints">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:menu-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> Complaints </span>
                </a>
                <div class="collapse" id="sidebarComplaints">
                    <ul class="nav sub-navbar-nav">
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('front.raise-complaint') }}">Raise Complaints</a>
                        </li>
                        <li class="sub-nav-item">
                            <a class="sub-nav-link" href="{{ route('front.complaint-list') }}">Complaint List</a>
                        </li>
                    </ul>
                </div>
            </li>


            {{-- support --}}
            <li class="nav-item">
                <a class="nav-link" href="#">
                    <span class="nav-icon">
                        <iconify-icon icon="mingcute:menu-line"></iconify-icon>
                    </span>
                    <span class="nav-text"> Support </span>
                </a>
            </li>

            {{-- logout --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('front.login') }}">
                    <span class="nav-icon">
                        <iconify-icon icon="solar:logout-3-outline"></iconify-icon>
                    </span>
                    <span class="nav-text">Logout</span>
                </a>
            </li>
        </ul>
    </div>
</div>