<!-- partial:partials/_sidebar.html -->
@php
    $currenturl = Request::segment(2);
    $currentMethod = Request::segment(3);
@endphp
<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="mt-4"></li>
        <li class="nav-item @if (in_array($currenturl, ['dashboard', ''])) active @endif">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <span class="menu-title">Dashboard</span>
                <i class="fa fa-tachometer menu-icon" aria-hidden="true"></i>
            </a>
        </li>

        {{-- users --}}
        <li class="nav-item @if (in_array($currenturl, ['user'])) active @endif">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-user"
                @if (in_array($currenturl, ['user'])) aria-expanded="true" @else aria-expanded="false" @endif
                aria-controls="ui-user">
                <span class="menu-title">User / Sub Admin</span>
                <i class="menu-arrow"></i>
                <i class="fa fa-users menu-icon"></i>
            </a>
            <div class="collapse @if (in_array($currenturl, ['user'])) show @endif" id="ui-user">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link @if (in_array($currenturl, ['user']) && $currentMethod == 'add') active @endif"
                            href="{{ route('admin.user.add') }}">Add User / Sub Admin</a></li>

                    <li class="nav-item"> <a class="nav-link @if (in_array($currenturl, ['user']) && !in_array($currentMethod, ['add', 'edit'])) active @endif"
                            href="{{ route('admin.user.list') }}">Manage Users / Sub Admin</a></li>
                </ul>
            </div>
        </li>

        {{-- providers --}}
        <li class="nav-item @if (in_array($currenturl, ['provider'])) active @endif">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-provider"
                @if (in_array($currenturl, ['provider'])) aria-expanded="true" @else aria-expanded="false" @endif
                aria-controls="ui-provider">
                <span class="menu-title">Provider</span>
                <i class="menu-arrow"></i>
                <i class="fa fa-address-book menu-icon"></i>
            </a>
            <div class="collapse @if (in_array($currenturl, ['provider'])) show @endif" id="ui-provider">
                <ul class="nav flex-column sub-menu">
                    <li class="nav-item"> <a class="nav-link @if (in_array($currenturl, ['provider']) && $currentMethod == 'add') active @endif"
                            href="{{ route('admin.provider.add') }}">Add Provider</a></li>

                    <li class="nav-item"> <a class="nav-link @if (in_array($currenturl, ['provider']) && !in_array($currentMethod, ['add', 'edit'])) active @endif"
                            href="{{ route('admin.provider.list') }}">Manage Providers</a></li>
                </ul>
            </div>
        </li>

        {{-- <li class="nav-item @if (in_array($currenturl, ['transaction'])) active @endif">
            <a class="nav-link" href="{{ route('admin.transaction.list') }}">
                <span class="menu-title">Transactions</span>
                <i class="fa fa-exchange menu-icon" aria-hidden="true"></i>
            </a>
        </li> --}}

        {{-- setting --}}
        <li class="nav-item @if (in_array($currenturl, ['setting'])) active @endif">
            <a class="nav-link" href="{{ route('admin.setting') }}">
                <span class="menu-title">System Setting</span>
                <i class="fa fa-cogs menu-icon" aria-hidden="true"></i>
            </a>
        </li>

        {{-- email_template --}}
        <li class="nav-item @if (in_array($currenturl, ['email-template'])) active @endif">
            <a class="nav-link" data-bs-toggle="collapse" href="#ui-email_template"
                @if (in_array($currenturl, ['email-template'])) aria-expanded="true" @else aria-expanded="false" @endif
                aria-controls="ui-email_template">
                <span class="menu-title">Email Templates</span>
                <i class="menu-arrow"></i>
                <i class="fa fa-envelope menu-icon"></i>
            </a>
            <div class="collapse @if (in_array($currenturl, ['email-template'])) show @endif" id="ui-email_template">
                <ul class="nav flex-column sub-menu">

                    <li class="nav-item"> <a class="nav-link @if (in_array($currenturl, ['email-template']) && !in_array($currentMethod, ['edit'])) active @endif"
                            href="{{ route('admin.email-template.list') }}">Manage Email Template</a></li>
                </ul>
            </div>
        </li>

        {{-- static pages --}}
        <li class="nav-item @if (in_array($currenturl, ['page'])) active @endif">
            <a class="nav-link" href="{{ route('admin.page.list') }}">
                <span class="menu-title">Static Pages</span>
                <i class="fa fa-file-text-o menu-icon" aria-hidden="true"></i>
            </a>
        </li>

    </ul>
</nav>
