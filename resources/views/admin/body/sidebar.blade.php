<div class="app-sidebar-menu">
    <div class="h-100" data-simplebar>

        <!--- Sidemenu -->
        <div id="sidebar-menu">

            <div class="logo-box" style="margin-left: -20px;">
                <a class='logo logo-light' href='{{ route('dashboard') }}'>
                    <span class="logo-sm">
                        <img src="{{ asset('admin/assets/images/logo1.png') }}" alt="" height="70">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('admin/assets/images/logo1.png') }}" alt="" height="70">
                    </span>
                </a>
                <a class='logo logo-dark' href='{{ route('dashboard') }}'>
                    <span class="logo-sm">
                        <img src="{{ asset('admin/assets/images/logo1.png') }}" alt="" height="70">
                    </span>
                    <span class="logo-lg">
                        <img src="{{ asset('admin/assets/images/logo1.png') }}" alt="" height="70">
                    </span>
                </a>
            </div>

            <ul id="side-menu">

                <li class="menu-title">Menu</li>

                <li>
                    <a href="{{ route('dashboard') }}">
                        <i data-feather="home"></i>
                        <span> Dashboard </span>
                    </a>
                </li>

                <li>
                    <a href="{{ route('jenis-angkutan.index') }}">
                        <i data-feather="file-text"></i>
                        <span> Informasi Angkutan </span>
                    </a>
                </li>

                <li>
                    <a href="#sidebarIcons" data-bs-toggle="collapse">
                        <i data-feather="layers"></i>
                        <span> Jenis Layanan </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarIcons">
                        <ul class="nav-second-level">
                            <li>
                                <a class='tp-link' href='{{ route('akap.index') }}'>AKAP</a>
                            </li>
                            <li>
                                <a class='tp-link' href='{{ route('akdp.index') }}'>AKDP</a>
                            </li>
                            <li>
                                <a class='tp-link' href='{{ route('angkot.index') }}'>ANGKOT</a>
                            </li>
                            <li>
                                <a class='tp-link' href='{{ route('brt.index') }}'>BRT</a>
                            </li>
                            <li>
                                <a class='tp-link' href='{{ route('shuttle.index') }}'>SHUTTLE</a>
                            </li>
                        </ul>
                    </div>
                </li>

                <li class="menu-title mt-2">Berita</li>


                <li>
                    <a href="#sidebarForms" data-bs-toggle="collapse">
                        <i data-feather="aperture"></i>
                        <span>Kelola Berita </span>
                        <span class="menu-arrow"></span>
                    </a>
                    <div class="collapse" id="sidebarForms">
                        <ul class="nav-second-level">
                            <li>
                                <a class='tp-link' href='{{ route('blog.articles.index') }}'>Artikel Berita</a>
                            </li>
                            <li>
                                <a class='tp-link' href='{{ route('blog.categories.index') }}'>Kategori</a>
                            </li>
                            <li>
                                <a class='tp-link' href='{{ route('blog.tags.index') }}'>Tags</a>
                            </li>
                        </ul>
                    </div>
                </li>

            </ul>


        </div>
        <!-- End Sidebar -->

        <div class="clearfix"></div>

    </div>
</div>
