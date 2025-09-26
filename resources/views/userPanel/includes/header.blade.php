<header class="app-topbar">
    <div class="container-fluid">
        <div class="navbar-header">
            <div class="d-flex align-items-center gap-2">
                <!-- Menu Toggle Button -->
                <div class="topbar-item">
                    <button type="button" class="button-toggle-menu topbar-button">
                        <iconify-icon icon="solar:hamburger-menu-outline" class="fs-24 align-middle"></iconify-icon>
                    </button>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <!-- Theme Color (Light/Dark) -->
                <div class="topbar-item">
                    <img src="{{ assets_url('front/images/logo/my', 'bharat-connect.png') }}" class="logo_tint"
                        width="100" alt="avatar-3" />
                </div>

                <!-- Notification -->
                <div class="dropdown topbar-item">
                    <button type="button" class="topbar-button position-relative"
                        id="page-header-notifications-dropdown" data-bs-toggle="dropdown" aria-haspopup="true"
                        aria-expanded="false">
                        <iconify-icon icon="solar:bell-bing-outline" class="fs-22 align-middle"></iconify-icon>
                    </button>
                    <div class="dropdown-menu py-0 dropdown-lg dropdown-menu-end"
                        aria-labelledby="page-header-notifications-dropdown">
                        <div class="p-2 border-bottom bg-light bg-opacity-50">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h6 class="m-0 fs-16 fw-semibold"> Notifications</h6>
                                </div>
                            </div>
                        </div>
                        <div data-simplebar style="max-height: 250px;">
                            <!-- Item -->
                            <a href="javascript:void(0);" class="dropdown-item p-2 border-bottom text-wrap">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="mb-0"><span class="fw-medium">Sally Bieber </span>started
                                            following you. Check out their profile!"</span></p>
                                    </div>
                                </div>
                            </a>
                            <!-- Item -->
                            <a href="javascript:void(0);" class="dropdown-item p-2 border-bottom">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <p class="mb-0 text-wrap">
                                            mentioned you in a comment: '@admin, check this out!
                                        </p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        <div class="text-center p-2">
                            <a href="javascript:void(0);" class="btn btn-primary btn-sm">View All Notification <i
                                    class="bx bx-right-arrow-alt ms-1"></i></a>
                        </div>
                    </div>
                </div>

              
                <!-- User -->
                <div class="dropdown topbar-item">
                    <a type="button" class="topbar-button" id="page-header-user-dropdown" data-bs-toggle="dropdown"
                        aria-haspopup="true" aria-expanded="false">
                        <span class="d-flex align-items-center">
                            <img src="{{ assets_url('userPanel/images/users', 'avatar-1.jpg') }}" class="rounded-circle"
                                width="32" alt="avatar-3" />
                        </span>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <!-- item-->

                        <a class="dropdown-item" href="#">
                            <iconify-icon icon="solar:user-outline" class="align-middle me-2 fs-18"></iconify-icon><span
                                class="align-middle">My
                                Account</span>
                        </a>

                        <div class="dropdown-divider my-1"></div>

                        <a class="dropdown-item text-danger" href="{{ route('front.login') }}">
                            <iconify-icon icon="solar:logout-3-outline"
                                class="align-middle me-2 fs-18"></iconify-icon><span class="align-middle">Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
