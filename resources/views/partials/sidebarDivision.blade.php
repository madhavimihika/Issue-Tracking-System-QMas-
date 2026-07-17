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
    overflow-y: scroll;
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

.nav-item[style*="color: #fca5a5"]:hover {
    background: rgba(252, 165, 165, 0.2);
    color: #fca5a5 !important;
}
/* sidebar footer */
.sidebar .mt-auto {
    padding: 20px 15px;
    margin-top: auto;
    border-top: 1px solid rgba(255,255,255,0.1);
}

.sidebar .mt-auto small {
    color: rgba(255,255,255,0.6);
    font-size: 12px;
    margin-bottom: 5px;
    display: block;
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

.sidebar::-webkit-scrollbar-thumb:hover {
    background: rgba(255,255,255,0.3);
}

.mobile-toggle {
    display: none;
    background: rgba(255,255,255,0.2);
    color: white;
    border: none;
    border-radius: 8px;
    padding: 10px 15px;
    font-size: 20px;
    position: absolute;
    top: 20px;
    right: 20px;
    cursor: pointer;
    backdrop-filter: blur(10px);
    z-index: 1100;
}

.mobile-toggle:hover {
    background: rgba(255,255,255,0.3);
}

.main-content {
    position: relative;
    left: 280px !important;
    margin-left: 0 !important;
    width: calc(100% - 280px) !important;
    padding: 12px 14px 14px 0 !important;
    transition: left 0.3s ease;
}

.main-content > * {
    margin-left: 0 !important;
}

.container-main {
    max-width: 1200px;
        margin-left: 0 !important;
        transition: margin-left 0.3s ease;
        padding: 14px;
    }

    @media (min-width: 1200px) {
        .container-main {
            max-width: 950px;
            margin-left: 0 !important;
        }
    }

    @media (min-width: 1400px) {
        .container-main {
            max-width: 1000px;
            margin-left: 0 !important;
        }
    }

    @media (min-width: 1600px) {
        .container-main {
            max-width: 1100px;
            margin-left: 0 !important;
        }
    }

    @media (min-width: 1900px) {
        .container-main {
            max-width: 1200px;
            margin-left: 0 !important;
        margin-left: 0 !important;
    }
}
</style>
@php
    $sidebarUser = auth()->user();
    $sidebarName = optional($sidebarUser)->name ?? 'John Smith';
    $avatarLetters = strtoupper(substr($sidebarName, 0, 2));

    $roleNames = [
        'branch_staff' => 'Branch Staff',
        'division_it' => 'IT Division',
        'division_helpdesk' => 'Division Help Desk',
        'dpmg' => 'DPMG',
        'pmg' => 'PMG',
        'admin' => 'Administrator',
    ];

    $sidebarRole = $roleNames[$sidebarUser->role] ?? ucfirst(str_replace('_', ' ', $sidebarUser->role));
    $sidebarDivision = optional($sidebarUser->division)->name ?? 'Main Division';

    if ($sidebarUser->role === 'dpmg') {
        $sidebarDivision = 'DPMG Office';
    } elseif ($sidebarUser->role === 'pmg') {
        $sidebarDivision = 'PMG Office';
    } elseif ($sidebarUser->role === 'branch_staff') {
        $sidebarDivision = optional($sidebarUser->location)->name ?? 'Main Branch';
    }

    $sidebarStaffId = optional($sidebarUser)->nic ?? 'N/A';
    $sidebarBranch = optional($sidebarUser->location)->name ?? 'Main Branch';
    $sidebarDpmg = optional($sidebarUser->dpmg)->name ?? 'N/A';
    $sidebarLocation = optional($sidebarUser->location)->name ?? 'N/A';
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
            <a href="{{ route('division.dashboard') ?? '/divisionDashboard' }}" class="nav-item {{ request()->routeIs('division.dashboard') || request()->is('divisionDashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </a>
            <a href="{{ route('complaints.division.index') }}" class="nav-item {{ request()->routeIs('complaints.division.index') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-text"></i>
                <span>My Reported Issues</span>
            </a>
            <a href="{{ route('myTicketDivision') }}" class="nav-item {{ request()->routeIs('myTicketDivision') ? 'active' : '' }}">
                <i class="bi bi-ticket-detailed"></i>
                <span>My assigned Tickets</span>
            </a>
            <a href="{{ route('division.report.issue') }}" class="nav-item {{ request()->routeIs('division.report.issue') ? 'active' : '' }}">
                <i class="bi bi-grid"></i>
                <span>Report New Issue</span>
            </a>
            <a href="{{ route('escalated.issues') }}" class="nav-item {{ request()->routeIs('escalated.issues') ? 'active' : '' }}">
                <i class="bi bi-arrow-up-circle"></i>
                <span>Escalated Issues</span>
            </a>

            <div class="mt-auto">
                <a href="/logout" class="nav-item">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </div>
