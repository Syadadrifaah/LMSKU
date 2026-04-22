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
                                            alt="{{ Auth::user()->name }}" /> --}}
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
                                                @if (Auth::user()->hasRole('student') && session('active_role') == 'instructor')
                                                    <a href="{{ route('role.switch', 'student') }}">
                                                        👨‍🎓 Switch Role Siswa
                                                    </a>
                                                @endif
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

                                <div class="nav-section-title">
                                    <span>Menu Sidebar</span>
                                </div>

                                <ul class="sidebar-menu-modern">

                                    {{-- Dashboard --}}
                                    <li>
                                        <a href="{{ route('instructor.dashboard') }}"
                                        class="nav-item-modern {{ Request::routeIs('instructor.dashboard') ? 'active' : '' }}">
                                            
                                            <div class="icon-box">
                                                <i class="fa fa-tachometer-alt"></i>
                                            </div>

                                            <span>Dashboard</span>
                                            <div class="hover-glow"></div>
                                        </a>
                                    </li>

                                    {{-- Manajemen Course --}}
                                    <li>
                                        <a href="{{ route('instructor.courses.index') }}"
                                        class="nav-item-modern {{ Request::routeIs('instructor.courses.index') ? 'active' : '' }}">
                                            
                                            <div class="icon-box">
                                                <i class="ti-desktop"></i>
                                            </div>

                                            <span>Manajemen Course</span>
                                            <div class="hover-glow"></div>
                                        </a>
                                    </li>

                                    {{-- Bank Soal --}}
                                    <li>
                                        <a href="{{ route('instructor.question-bank.topics.index') }}"
                                        class="nav-item-modern {{ Request::routeIs('instructor.question-bank.topics.index') ? 'active' : '' }}">
                                            
                                            <div class="icon-box">
                                                <i class="fa fa-university"></i>
                                            </div>

                                            <span>Bank Soal</span>
                                            <div class="hover-glow"></div>
                                        </a>
                                    </li>

                                </ul>

                            </div>

                                </ul>
                                </li>
                                </ul>
                                {{-- end menu levels question bank --}}

                            </div>
                        </nav>

<style>
    /* CONTAINER */
.sidebar-modern {
    background: #ffffff;
    padding: 15px 12px;
    border-radius: 16px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.05);
}

/* TITLE */
.nav-section-title {
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #94a3b8;
    margin-bottom: 10px;
    margin-left: 6px;
    font-weight: 700;
}

/* RESET */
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
    border-radius: 10px;
    color: #1e293b;
    text-decoration: none;
    background: #f8fafc;
    transition: all 0.25s ease;
    font-weight: 600;
    overflow: hidden;
}

/* ICON */
.icon-box {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #1a204b, #2d3a8c);
    color: #fff;
    font-size: 13px;
    flex-shrink: 0;
}

/* TEXT */
.nav-item-modern span {
    font-size: 13.5px;
}

/* HOVER */
.nav-item-modern:hover {
    transform: translateX(5px);
    background: #eef2ff;
    color: #1a204b;
}

/* GLOW */
.hover-glow {
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at left, rgba(59,130,246,0.25), transparent 70%);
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
    box-shadow: 0 6px 15px rgba(26,32,75,0.3);
}

/* ACTIVE ICON */
.nav-item-modern.active .icon-box {
    background: #ffffff;
    color: #1a204b;
}

/* GARIS AKTIF (BIAR MAKIN WOW) */
.nav-item-modern.active::before {
    content: "";
    position: absolute;
    left: 0;
    top: 20%;
    height: 60%;
    width: 3px;
    background: #ffffff;
    border-radius: 0 5px 5px 0;
}
</style>