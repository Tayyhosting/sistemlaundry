<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title & Logo
    |--------------------------------------------------------------------------
    */

    'title' => 'Admin Laundry',
    'title_prefix' => '',
    'title_postfix' => '',

    'use_ico_only' => false,
    'use_full_favicon' => false,

    'logo' => '<b>Sistem</b>Laundry',
    'logo_img' => 'vendor/adminlte/dist/img/AdminLTELogo.png',
    'logo_img_class' => 'brand-image img-circle elevation-3',
    'logo_img_xl' => null,
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Layout & UI
    |--------------------------------------------------------------------------
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    'classes_auth_card' => 'card-outline card-primary',
    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav_nav' => 'navbar-expand',

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_nav_accordion' => true,

    /*
    |--------------------------------------------------------------------------
    | Menu Sidebar (Ini Bagian Utama yang Anda Minta)
    |--------------------------------------------------------------------------
    */

    'menu' => [
        // Search bar di sidebar
        [
            'type' => 'sidebar-menu-search',
            'text' => 'Cari Menu...',
        ],

        // Menu Dashboard
        [
            'text' => 'Dashboard',
            'url'  => 'home',
            'icon' => 'fas fa-fw fa-tachometer-alt',
        ],

        // Header Pengelolaan
        ['header' => 'PENGELOLAAN DATA'],

        // Menu Transaksi (Hanya Transaksi Saja)
        [
            'text' => 'Data Transaksi',
            'url'  => 'transaksi',
            'icon' => 'fas fa-fw fa-cash-register',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | URL Settings
    |--------------------------------------------------------------------------
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Plugins Settings
    |--------------------------------------------------------------------------
    | Anda bisa mengaktifkan Datatables jika ingin tabel transaksi lebih canggih.
    */

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire & IFrame
    |--------------------------------------------------------------------------
    */

    'livewire' => false,
    'iframe' => [
        'enabled' => false,
    ],
];