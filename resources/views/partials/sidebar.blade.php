
<style>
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
    padding: 0 20px 25px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 20px;
}

.sidebar-header h3 {
    font-weight: 700;
    font-size: 22px;
    color: white;
    text-align: center;
    line-height: 1.4;
}

.logo {
    height: 50px;
    width: auto;
    border-radius: 10px;
    border: 2px solid rgba(255,255,255,0.2);
    display: block;
    margin: 0 auto 15px;
    max-width: 120px;
}

.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px 20px;
    margin: 0 15px 20px;
    background: rgba(255,255,255,0.1);
    border-radius: 12px;
    backdrop-filter: blur(10px);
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


.container-main {
    max-width: 1200px;
    margin-left: 500px !important; 
    transition: margin-left 0.3s ease;
    padding: 20px;
}

@media (min-width: 1200px) {
    .container-main {
        max-width: 950px;
        margin-left: 340px !important; /* Even more left */
    }
}

@media (min-width: 1400px) {
    .container-main {
        max-width: 1000px;
        margin-left: 360px !important; /* Keep pushing left */
    }
}


@media (min-width: 1600px) {
    .container-main {
        max-width: 1100px;
        margin-left: 380px !important;
    }
}


@media (min-width: 1900px) {
    .container-main {
        max-width: 1200px;
        margin-left: 400px !important;
    }
}


@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
    
    .mobile-toggle {
        display: block;
    }
    
    .container-main {
        margin-left: 0 !important;
        margin-right: 0;
        padding: 15px;
        max-width: 100%;
    }
    
    .page-header {
        padding: 25px;
        margin-top: 60px; 
    }
}


@media (min-width: 769px) {
    .sidebar {
        transform: translateX(0) !important;
    }
}

.progress-steps {
    margin: 30px 0;
}


.form-container {
    width: 100%;
    padding: 30px; 
}

.category-cards {
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 15px;
}

.header {
    background: linear-gradient(#7f1d1d, #991b1b,#dc2626);
    border-radius: 10px;
    padding: 30px 40px;
    margin-bottom: 30px;
    color: white;
    box-shadow: var(--shadow-lg);
    position: relative;
    overflow: hidden;
}

.page-header h1 {
    font-size: 26px;
}

.page-header p {
    font-size: 14px;
    color:white;
}

.text-center.text-muted.mt-4 {
    margin-top: 20px !important;
    font-size: 12px;
    text-align: left !important;
    padding-left: 5px;
}


.helper-text {
    padding: 12px 15px;
}

.helper-text p {
    font-size: 13px;
}

/* Modal adjustments for new layout */
.modal-dialog {
    margin-left: auto;
    margin-right: auto;
}

@media (min-width: 992px) {
    .modal-lg {
        max-width: 800px;
        margin-left: 350px; /* Align with container */
    }
}
</style>
<div class="sidebar d-flex flex-column" id="sidebar">
<div class="sidebar-header">
    <h3 class="mb-0 sidebar-header h3">
        <img class="logo" src="{{ asset('sl_postal_logo.jpg') }}" alt="SL Postal Logo">
        Post Office Dashboard        
        <br>       
    </h3>
</div>

@php
    $sidebarUser = auth()->user();
@endphp

<div class="user-info">
    <div>
        <h6 class="mb-0">{{ optional($sidebarUser)->name ?? 'John Smith' }}</h6>
        <small class="text-light">Staff ID: {{ optional($sidebarUser)->nic ?? sprintf('IT-%03d', optional($sidebarUser)->id ?? 1) }}</small>
        <br>
        <b>
        <h5 class="text-light">Branch: {{ optional($sidebarUser->location)->name ?? 'Main Branch' }}</>
        </b>
        <br>
        <small class="text-light">DPMG: {{ optional($sidebarUser->dpmg)->name ?? 'N/A' }}</small>
        <br>
        <small class="text-light">Division: {{ optional($sidebarUser->division)->name ?? 'N/A' }}</small>
        <br>
        <small class="text-light">Location: {{ optional($sidebarUser->location)->name ?? 'N/A' }}</small>
    </div>
</div>

<div class="nav-links flex-grow-1">
    {{-- Dashboard--}}
    <a href="/branch-dashboard" class="nav-item {{ request()->is('branch-dashboard') ? 'active' : '' }}">
        <i class="bi bi-speedometer2"></i>
        <span>Dashboard</span>
    </a>
    
    {{-- Report New Issue --}}
    <a href="{{ route('branch.report.issue') }}" class="nav-item {{ request()->routeIs('branch.report.issue') ? 'active' : '' }}">
        <i class="bi bi-plus-circle"></i>
        <span>Report New Issue</span>
    </a>
    
    {{-- My Reports--}}
    <a href="/myReport" class="nav-item {{ request()->is('myReport') ? 'active' : '' }}">
        <i class="bi bi-list-task"></i>
        <span>My Reports</span>
        <span class="badge bg-primary" id="myReportsCount" style="display: none;"></span>
    </a>
    {{-- Add this in your nav-links section --}}
<a href="{{ route('assigned.issues') }}" class="nav-item {{ request()->routeIs('assigned.issues') ? 'active' : '' }}">
    <i class="bi bi-ticket-detailed"></i>
    <span>Assigned Issues</span>
    <span class="badge bg-danger" id="assignedCount" style="display: none;"></span>
</a>
    
    {{-- Recent Activity
    <a href="/recent-activity" class="nav-item {{ request()->is('recent-activity') ? 'active' : '' }}">
        <i class="bi bi-clock-history"></i>
        <span>Recent Activity</span>
    </a>
     --}}
    {{-- Reports
    <a href="/reports" class="nav-item {{ request()->is('reports') ? 'active' : '' }}">
        <i class="bi bi-file-earmark-text"></i>
        <span>Reports</span>
    </a> --}}
    
    {{-- Settings
    <a href="/settings" class="nav-item {{ request()->is('settings') ? 'active' : '' }}">
        <i class="bi bi-gear"></i>
        <span>Settings</span>
    </a>
     --}}
    {{-- Logout--}}
    <a href="/logout" class="nav-item" style="color: #fca5a5;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
    
    {{-- Hidden logout form --}}
    <form id="logout-form" action="/logout" method="POST" style="display: none;">
        @csrf
    </form>
</div>


<div class="mt-auto px-3 pt-3 border-top" style="border-color: rgba(255,255,255,0.1);">
    {{-- <small class="text-light d-block mb-2">
        Branch Code: {{ $branchCode ?? 'COL-001' }}
    </small> --}}
    <small class="text-light d-block">
        Last Login: {{ $lastLogin ?? now()->format('M d, Y h:i A') }}
    </small>
</div>
</div>

<script>
// Function to update sidebar counts
function updateSidebarCounts() {
    // Fetch and update My Reports count
    fetch('/api/my-reports-count')
        .then(response => response.json())
        .then(data => {
            console.log('My Reports count:', data.count);
            const badge = document.getElementById('myReportsCount');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            }
        })
        .catch(error => console.error('Error fetching my reports count:', error));

    // Fetch and update Assigned Issues count and escalation details
    fetch('/api/assigned-count')
        .then(response => response.json())
        .then(data => {
            console.log('Assigned Issues count:', data.count, 'Escalated to:', data.escalated_to);
            const badge = document.getElementById('assignedCount');
            const escalationLabel = document.getElementById('assignedEscalationLabel');
            if (badge) {
                if (data.count > 0) {
                    badge.textContent = data.count;
                    badge.style.display = 'inline';
                } else {
                    badge.style.display = 'none';
                }
            }
            if (escalationLabel) {
                if (data.escalated_to) {
                    escalationLabel.textContent = 'Escalated to: ' + data.escalated_to;
                    escalationLabel.style.display = 'block';
                } else {
                    escalationLabel.style.display = 'none';
                }
            }
        })
        .catch(error => console.error('Error fetching assigned issues count:', error));
}

document.addEventListener('DOMContentLoaded', function() {
    updateSidebarCounts();
    
    // Refresh counts every 30 seconds
    setInterval(updateSidebarCounts, 30000);
});

// Make the function globally available
window.updateSidebarCounts = updateSidebarCounts;
</script>
