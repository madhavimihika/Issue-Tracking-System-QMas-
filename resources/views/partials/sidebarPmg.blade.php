<style>
html,
body {
    margin: 0;
    padding: 0;
}
.sidebar {
    background: #991b1b;
    color: white;
    height: 100vh;
    position: fixed;
    width: 280px;
    padding: 20px 0;
    transition: transform 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    overflow-y: auto;
    z-index: 1000;
    left: 0;
    top: 0;
}

.sidebar-header {
    padding: 10px 15px 16px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 14px;
    text-align: center;
}

.sidebar-header h3 {
    font-weight: 700;
    font-size: 20px;
    color: white;
    line-height: 1.2;
    margin: 0;
}

.logo {
    height: 46px;
    width: auto;
    border-radius: 10px;
    border: 2px solid rgba(255,255,255,0.2);
    display: block !important;
    position: static !important;
    margin: 0 auto 10px !important;
    max-width: 120px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    margin: 0 12px 16px;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    backdrop-filter: blur(10px);
    position: relative;
    z-index: 1;
}

.user-info h6 {
    font-size: 16px;
    font-weight: 600;
    color: white;
    margin-bottom: 4px;
}

.user-info small {
    color: rgba(255,255,255,0.8);
    font-size: 13px;
}

.avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, #fff, #ffd4d4);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
    color: #991b1b;
}

.nav-links {
    padding: 0 15px;
}

.nav-item {
    display: flex;
    align-items: center;
    padding: 12px 15px;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    border-radius: 10px;
    margin-bottom: 5px;
    transition: all 0.3s ease;
    gap: 12px;
}

.nav-item i {
    font-size: 20px;
    width: 24px;
}

.nav-item span {
    font-size: 15px;
    font-weight: 500;
}

.nav-item:hover {
    background: rgba(255,255,255,0.15);
    color: white;
    transform: translateX(5px);
}

.nav-item.active {
    background: rgba(255,255,255,0.2);
    color: white;
    border-left: 4px solid white;
}

.nav-item.logout {
    margin-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.1);
    border-radius: 0;
}

.nav-item.logout:hover {
    background: rgba(252, 165, 165, 0.2);
    color: #fca5a5;
}

.badge-count {
    background: #dc2626;
    color: white;
    border-radius: 20px;
    padding: 2px 8px;
    font-size: 11px;
    margin-left: auto;
}

.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-track {
    background: rgba(255,255,255,0.05);
}

.sidebar::-webkit-scrollbar-thumb {
    background: rgba(255,255,255,0.2);
    border-radius: 3px;
}

.mobile-toggle {
    display: none;
    background: #991b1b;
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 15px;
    font-size: 20px;
    position: fixed;
    top: 20px;
    right: 20px;
    cursor: pointer;
    z-index: 1100;
}

.main-content {
    margin-left: 280px;
    padding: 20px;
    transition: all 0.3s;
    min-height: 100vh;
}

@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    .sidebar.active {
        transform: translateX(0);
    }
    .main-content {
        margin-left: 0;
        padding: 15px;
    }
    .mobile-toggle {
        display: block;
    }
}
</style>

@php
    $sidebarUser = auth()->user();
    $sidebarName = optional($sidebarUser)->name ?? 'Admin User';
    $avatarLetters = strtoupper(substr($sidebarName, 0, 2));

    $sidebarRole = 'PMG';
    $sidebarDivision = 'PMG Office';
    $sidebarStaffId = optional($sidebarUser)->nic ?? 'N/A';
    $sidebarLastLogin = optional($sidebarUser)->last_login ?? now()->format('g:i A');
@endphp

<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <img class="logo" src="{{ asset('sl_postal_logo.jpg') }}" alt="SL Postal Logo">
        <h3>{{ $sidebarRole }}<br><small>Issue Tracking System</small></h3>
    </div>

    <div class="user-info">
        <div class="avatar">{{ $avatarLetters }}</div>
        <div>
            <h6>{{ $sidebarName }}</h6>
            <small>{{ $sidebarRole }} · {{ $sidebarStaffId }}</small><br>
            <small>Office: {{ $sidebarDivision }}</small><br>
            <small>Last Login: {{ $sidebarLastLogin }}</small>
        </div>
    </div>

    <div class="nav-links">
        <!-- Dashboard -->
        <a href="{{ url('/pmg/dashboard') }}" class="nav-item {{ request()->is('pmg/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        <!-- Report New Issue -->
        <a href="{{ url('/pmg/report-issue') }}" class="nav-item {{ request()->is('pmg/report-issue') ? 'active' : '' }}">
            <i class="bi bi-plus-circle"></i>
            <span>Report New Issue</span>
        </a>

        <!-- My Reports (Issues created by PMG) -->
        <a href="{{ url('/pmg/my-reports') }}" class="nav-item {{ request()->is('pmg/my-reports') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>My Reports</span>
        </a>

        <!-- All Complaints (System-wide) -->
        <a href="{{ url('/pmg/all-complaints') }}" class="nav-item {{ request()->is('pmg/all-complaints') ? 'active' : '' }}">
            <i class="bi bi-ticket-detailed"></i>
            <span>All Complaints</span>
        </a>

        <!-- Escalated Issues -->
        <a href="{{ url('/pmg/escalated') }}" class="nav-item {{ request()->is('pmg/escalated') ? 'active' : '' }}">
            <i class="bi bi-arrow-up-circle"></i>
            <span>Escalated Issues</span>
        </a>

        <!-- Reports & Analytics -->
        <a href="{{ url('/pmg/reports') }}" class="nav-item {{ request()->is('pmg/reports') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i>
            <span>Reports</span>
        </a>

        <!-- Logout -->
        <a href="/logout" class="nav-item logout">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </a>
    </div>
</div>

<button class="mobile-toggle" id="menuToggle">
    <i class="bi bi-list"></i>
</button>

<script>
    document.getElementById('menuToggle')?.addEventListener('click', function() {
        document.getElementById('sidebar')?.classList.toggle('active');
    });
</script>