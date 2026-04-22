                        <nav class="pcoded-navbar">
                            <div class="sidebar_toggle">
                                <a href="#"><i class="icon-close icons"></i></a>
                            </div>
                            <div class="pcoded-inner-navbar main-menu">
                                <div class="">
                                    <div class="main-menu-header">
                                        {{-- <img class="rounded-circle mr-4" style="width: 80px; height: 80px; border: 3px;"
                                            src="{{ Auth::user()->profile_picture_url 
        ? asset('storage/' . ltrim(Auth::user()->profile_picture_url, '/')) 
        : 'https://placehold.co/80x80/EBF4FF/767676?text=SA' }}"
                                            alt="{{ Auth::user()->name }}" />  --}}
                                        <div class="user-details">
                                            <span id="more-details">{{ Auth::user()->name }}<i
                                                    class="fa fa-caret-down"></i></span>
                                        </div>
                                    </div>

                                    <div class="main-menu-content">
                                        <ul>
                                            <li class="more-details">
                                                <a href="{{ route('home') }}"><i class="ti-home"></i>Home</a>
                                                <a href="{{ route('user.profile.index') }}"><i class="ti-user"></i>
                                                    Profile</a>
                                                @if (Auth::user()->hasRole('instructor') && session('active_role') == 'student')
                                                    <a href="{{ route('role.switch', 'instructor') }}">
                                                        🧑‍🏫 Switch Role Instruktur
                                                    </a>
                                                @endif
                                                <a href="{{ route('student.cart.index') }}"><i class="ti-shopping-cart"></i>
                                                    Keranjang</a>
                                                <a href="{{ route('student.badges.index') }}"><i class="ti-medall"></i>Badgeku</a>
                                                <a href="{{ route('logout') }}"
                                                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                                        class="ti-layout-sidebar-left"></i>Logout</a>
                                                <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                    style="display: none;">
                                                    @csrf
                                                </form>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                               <div class="sidebar-modern">

    <!-- TITLE -->
    <div class="nav-section-title">
        <span>Menu Sidebar</span>
    </div>

    <!-- MENU LIST -->
    <ul class="sidebar-menu-modern">

        <li>
            <a href="{{ route('student.dashboard') }}" 
               class="nav-item-modern {{ Request::routeIs('student.dashboard') ? 'active' : '' }}">
                
                <div class="icon-box">
                    <i class="ti-home"></i>
                </div>

                <span>Dashboard</span>

                <div class="hover-glow"></div>
            </a>
        </li>

        <li>
            <a href="{{ route('student.my_courses') }}" 
               class="nav-item-modern {{ Request::routeIs('student.my_courses') ? 'active' : '' }}">
                
                <div class="icon-box">
                    <i class="ti-agenda"></i>
                </div>

                <span>Kursus Saya</span>

                <div class="hover-glow"></div>
            </a>
        </li>

        <li>
            <a href="{{ route('student.certificates.index') }}" 
               class="nav-item-modern {{ Request::routeIs('student.certificates.index') ? 'active' : '' }}">
                
                <div class="icon-box">
                    <i class="fa fa-graduation-cap"></i>
                </div>

                <span>Sertifikatku</span>

                <div class="hover-glow"></div>
            </a>
        </li>

        <li>
            <a href="{{ route('student.reviews.index') }}" 
               class="nav-item-modern {{ Request::routeIs('student.reviews.index') ? 'active' : '' }}">
                
                <div class="icon-box">
                    <i class="ti-comment"></i>
                </div>

                <span>Feedback</span>

                <div class="hover-glow"></div>
            </a>
        </li>

        <li>
            <a href="{{ route('student.transactions.index') }}" 
               class="nav-item-modern {{ Request::routeIs('student.transactions.index') ? 'active' : '' }}">
                
                <div class="icon-box">
                    <i class="ti-receipt"></i>
                </div>

                <span>Riwayat Kursus</span>

                <div class="hover-glow"></div>
            </a>
        </li>

    </ul>

</div>

</nav>

<style>
    .sidebar-modern {
    background: #ffffff;
    padding: 20px 15px;
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

/* TITLE */
.nav-section-title {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #94a3b8;
    margin-bottom: 15px;
    margin-left: 5px;
    font-weight: 600;
}

/* LIST RESET */
.sidebar-menu-modern {
    list-style: none;
    padding: 0;
    margin: 0;
}

/* ITEM */
.nav-item-modern {
    position: relative;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    margin-bottom: 6px;
    border-radius: 12px;
    color: #2b3c85;
    text-decoration: none;
    background: #f8fafc;
    transition: all 0.25s ease;
    overflow: hidden;
    font-weight: 600;
}

/* ICON */
.icon-box {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1a204b, #2d3a8c);
    color: #fff;
    font-size: 14px;
    flex-shrink: 0;
}

/* TEXT */
.nav-item-modern span {
    font-size: 12px;
}

/* HOVER */
.nav-item-modern:hover {
    transform: translateX(6px);
    background: #eef2ff;
    color: #1a204b;
}

/* GLOW EFFECT */
.hover-glow {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at left, rgba(59,130,246,0.2), transparent 70%);
    opacity: 0;
    transition: 0.3s;
}

.nav-item-modern:hover .hover-glow {
    opacity: 1;
}

/* ACTIVE */
.nav-item-modern.active {
    background: linear-gradient(135deg, #1a204b, #2d3a8c);
    color: #fff;
    box-shadow: 0 8px 20px rgba(26,32,75,0.3);
}

/* ACTIVE ICON */
.nav-item-modern.active .icon-box {
    background: #ffffff;
    color: #1a204b;
}
</style>
