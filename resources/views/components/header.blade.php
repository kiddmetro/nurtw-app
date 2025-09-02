<nav class="navbar navbar-expand px-4 py-3">
    @guest
        <div class="sidebar-logo">
        <a href="#" class="text-decoration-none">NURTW</a>
        </div>
    @endguest
    @auth
    <form action="#" class="d-none d-sm-inline-block">
        <div class="input-group input-group-navbar">
            <input type="text" class="form-control border-0 rounded-0" placeholder="Search">
            <button class="btn border-0 rounded-0" type="button">
                Search
            </button>
        </div>
    </form>
    <div class="navbar-collapse collapse">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item dropdown">
                <a href="#" data-bs-toggle="dropdown" class="nav-icon pe-md-0">
                    <img src="{{ asset('images/account.png') }}" class="avatar img-fluid" alt="">
                </a>
                <div class="dropdown-menu dropdown-menu-end rounded">
                    <a href="{{route('profile.show')}}" class="dropdown-item">
                        <i class="bi bi-stopwatch"></i>
                        <span>View Profile</span>
                    </a>
                    <a href="{{ route('change-password') }}" class="dropdown-item">
                        <i class="bi bi-gear"></i>
                        <span>Change Password</span>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="#" class="dropdown-item">
                        <i class="bi bi-stopwatch"></i>
                        <span>Settings</span>
                    </a>
                </div>
            </li>
        </ul>
    </div>
    @endauth


</nav>
