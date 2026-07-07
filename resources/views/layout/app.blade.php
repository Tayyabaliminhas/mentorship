<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CMH Medical College Lahore</title>
    <link rel="icon" href="{{ asset(config('constants.IMAGES_PATH') . '/fav.png') }}" type="image/x-icon">
    <link href="{{ asset(config('constants.ASSETS_PATH') . '/themecss.css') }}" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .brand-link .brand-image {
            transform: scale(1.4);
            margin-right: 0.8rem;
        }

        .nav-header {
            color: #ffcccc !important;
            font-weight: 600 !important;
            letter-spacing: 1px !important;
            padding: 1rem 1rem 0.5rem !important;
        }
    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper" id="app">
        <nav class="main-header navbar navbar-expand navbar-white navbar-light elegant-header">
            <ul class="navbar-nav">
                <li class="nav-item sidebar-toggle">
                    <a class="nav-link sidebar-toggle-btn" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item dropdown user-menu">
                    <a class="nav-link user-menu-toggle" data-toggle="dropdown" href="#">
                        <span class="user-name d-none d-md-inline">{{ Auth::user()->first_name ?? 'User' }}</span>
                        <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right user-dropdown">
                        <div class="user-dropdown-header">
                            <div class="user-details">
                                <div class="user-name-large" style="color: white !important;">
                                    {{ Auth::user()->first_name ?? '' }} {{ Auth::user()->last_name ?? '' }}
                                </div>
                                <div class="user-email" style="color: rgba(255,255,255,0.8) !important;">
                                    {{ Auth::user()->email ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="#" class="dropdown-item text-danger"
                            onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-power-off mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-color: #8b2621;">
            <router-link to="/mentorship-programs" class="nav-link comp-logo"
                style="width: 100%; border-bottom: 1px solid rgba(241, 241, 241, 0.2);">
                <img src="{{ asset(config('constants.IMAGES_PATH') . '/logo-sm.png') }}" alt="CMH Medical College Lahore"
                    class="pl-2 pr-2" style="display: block; width: 27%; margin: auto;">
            </router-link>

            <div class="sidebar">
                <nav class="mt-2 mb-5">
                    <ul class="mb-2 nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <li class="nav-header">MENTORSHIP</li>
                        <li class="nav-item">
                            <router-link to="/mentorship-programs" class="nav-link">
                                <i class="pi pi-users nav-icon"></i>
                                <p>Mentorship</p>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/consent-form" class="nav-link">
                                <i class="pi pi-file nav-icon"></i>
                                <p>Consent Forms</p>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/faculty-willingness" class="nav-link">
                                <i class="pi pi-user-plus nav-icon"></i>
                                <p>Faculty Willingness</p>
                            </router-link>
                        </li>
                        <li class="nav-item">
                            <router-link to="/agreement-form" class="nav-link">
                                <i class="pi pi-file-edit nav-icon"></i>
                                <p>Agreement Forms</p>
                            </router-link>
                        </li>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <router-view></router-view>
        </div>
    </div>

    <form id="logout-form" action="{{ url('/logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
</body>

</html>
