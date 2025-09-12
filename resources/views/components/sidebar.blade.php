@auth
<aside id="sidebar">
    <div class="d-flex">
        <button id="toggle-btn" type="button">
            <i class="bi bi-grid"></i>
        </button>
        <div class="sidebar-logo">
            <a href="#">ROAD-T</a>
        </div>
    </div>

    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="{{ route('dashboard') }}" class="sidebar-link">
                <i class="bi bi-person"></i>
                <span>Dashboard</span>
            </a>
        </li>

        @if(auth()->user()->role === 'superadmin')
            <li class="sidebar-item">
                <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                    data-bs-target="#superadminMenu" aria-expanded="false" aria-controls="superadminMenu">
                    <i class="bi bi-person"></i>
                    <span>Super Admin</span>
                </a>
                <ul id="superadminMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                    <li class="sidebar-item">
                        <a href="{{ route('users.manage-user') }}" class="sidebar-link">All Users</a>
                    </li>
                    <li class="sidebar-item">
                        <a href="{{ route('users.create-user') }}" class="sidebar-link">Create Users</a>
                    </li>
                </ul>
            </li>
        @endif

        @if(auth()->user()->role === 'admin')
        <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                data-bs-target="#superadminMenu" aria-expanded="false" aria-controls="superadminMenu">
                <i class="bi bi-person"></i>
                <span>Admin</span>
            </a>
            <ul id="superadminMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="{{ route('users.manage-user') }}" class="sidebar-link">All Users</a>
                </li>
            </ul>
        </li>
        @endif

        @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
        <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                data-bs-target="#excosMenu" aria-expanded="false" aria-controls="excosMenu">
                <i class="bi bi-building"></i>
                <span>Excos</span>
            </a>
            <ul id="excosMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="{{ route('excos.manage-excos') }}" class="sidebar-link">All Excos</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('excos.create-excos') }}" class="sidebar-link">Create Excos</a>
                </li>
            </ul>
        </li>
        @endif

        @if(auth()->user()->role === 'excos')
         <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                data-bs-target="#excosMenu" aria-expanded="false" aria-controls="excosMenu">
                <i class="bi bi-building"></i>
                <span>Excos</span>
            </a>
            <ul id="excosMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="{{ route('excos.manage-excos') }}" class="sidebar-link">All Excos</a>
                </li>
            </ul>
        </li>
        @endif

        @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
        <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                data-bs-target="#agentMenu" aria-expanded="false" aria-controls="agentMenu">
                <i class="bi bi-person-rolodex"></i>
                <span>Agents</span>
            </a>
            <ul id="agentMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="{{ route('agents.manage-agents') }}" class="sidebar-link">All Agents</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('agents.create-agent') }}" class="sidebar-link">Create Agent</a>
                </li>
            </ul>
        </li>
        @endif

        @if( auth()->user()->role === 'agent')
        <li class="sidebar-item">
            <a href="{{route('drivers.create-driver')}}" class="sidebar-link">
                <i class="bi bi-car-front"></i>
                <span>Register Driver</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="{{route('drivers.my-drivers')}}" class="sidebar-link">
                <i class="bi bi-card-list"></i>
                <span>My Drivers list</span>
            </a>
        </li>
            {{-- <li class="sidebar-item">
            <a href="#" class="sidebar-link">
                <i class="bi bi-clipboard-data"></i>
                <span>Analytics & Reports</span>
            </a>
        </li>
            <li class="sidebar-item">
            <a href="#" class="sidebar-link">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </li> --}}
        @endif

        @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin')
        <li class="sidebar-item">
            <a href="#" class="sidebar-link collapsed has-dropdown" data-bs-toggle="collapse"
                data-bs-target="#driverMenu" aria-expanded="false" aria-controls="driverMenu">
                <i class="bi bi-car-front"></i>
                <span>Drivers</span>
            </a>
            <ul id="driverMenu" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="{{ route('drivers.manage-drivers') }}" class="sidebar-link">All Drivers</a>
                </li>
                <li class="sidebar-item">
                    <a href="{{ route('drivers.create-driver') }}" class="sidebar-link">Create Driver</a>
                </li>
            </ul>
        </li>
        @endif


        @if(auth()->user()->role === 'superadmin' || auth()->user()->role === 'admin'|| auth()->user()->role === 'agent' || auth()->user()->role === 'excos')
        <li class="sidebar-item">
            <a href="{{ route('search-driver') }}" class="sidebar-link">
                <i class="bi bi-person"></i>
                <span>Search Driver</span>
            </a>
        </li>
        @endif


        {{-- <li class="sidebar-item">
            <a href="{{ route('driver.management') }}" class="sidebar-link">
                <i class="bi bi-car-front"></i>
                <span>Driver Management</span>
            </a>
        </li> --}}

        {{-- <li class="sidebar-item">
            <a href="{{ route('analytics') }}" class="sidebar-link">
                <i class="bi bi-clipboard-data"></i>
                <span>Analytics & Reports</span>
            </a>
        </li> --}}

        {{-- <li class="sidebar-item">
            <a href="{{ route('settings') }}" class="sidebar-link">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
        </li> --}}
    </ul>

    <div class="sidebar-footer">
        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
            @csrf
        </form>
        <a href="#" class="sidebar-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="bi bi-box-arrow-left"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>
@endauth
