<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav">
        <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
                <div class="nav-profile-image">
                    <img src="{{ asset('backend/assets/images/faces/face1.jpg') }}" alt="profile" />
                    <span class="login-status online"></span>
                    <!--change to offline or busy as needed-->
                </div>
                <div class="nav-profile-text d-flex flex-column">
                    <span class="font-weight-bold mb-2">{{ Auth::user()->name ?? 'User' }}</span>
                    <span class="text-secondary text-small">Administrator</span>
                </div>
                <i class="mdi mdi-bookmark-check text-success nav-profile-badge"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('dashboard') }}">
                <span class="menu-title">Dashboard</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('users.index') }}">
                <span class="menu-title">User Management</span>
                <i class="mdi mdi-account-multiple menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('meals.index') }}">
                <span class="menu-title">Meal Tracker</span>
                <i class="mdi mdi-food menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('deposits.index') }}">
                <span class="menu-title">Deposit Tracker</span>
                <i class="mdi mdi-cash-multiple menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('bazars.index') }}">
                <span class="menu-title">Bazar Tracker</span>
                <i class="mdi mdi-cart menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('menus.index') }}">
                <span class="menu-title">Daily Menu</span>
                <i class="mdi mdi-silverware-variant menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('bills.index') }}">
                <span class="menu-title">Bills Tracker</span>
                <i class="mdi mdi-receipt menu-icon"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('summary.index') }}">
                <span class="menu-title">Month Summary</span>
                <i class="mdi mdi-calculator menu-icon"></i>
            </a>
        </li>
        @if(Auth::user()->role === 'Admin')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('permissions.index') }}">
                <span class="menu-title">Role Permissions</span>
                <i class="mdi mdi-shield-account menu-icon"></i>
            </a>
        </li>
        @endif
    </ul>
</nav>
