<style>
.sidebar {
    background: var(--sidebar);
    color: white;
    height: 100vh;
    position: fixed;
    width: 260px;
    padding: 20px 0;
    transition: all 0.3s;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar-header {
    padding: 0 20px 30px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    margin-bottom: 20px;
}
.logo {
    height: 45px;
    width: auto;
    border-radius: var(--radius-sm);
    border: 2px solid rgba(255,255,255,0.2);
  display: block;
  margin: 0 auto;
  width: 50%; 
}


.user-info {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 20px;
    margin-bottom: 20px;
    background: rgba(255,255,255,0.1);
    border-radius: 10px;
    margin: 0 15px 20px;
}

.avatar {
    width: 45px;
    height: 45px;
    background: linear-gradient(135deg, var(--secondary), var(--primary));
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 18px;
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
    border-radius: 8px;
    margin-bottom: 5px;
    transition: all 0.3s;
    gap: 12px;
}

.nav-item:hover, .nav-item.active {
    background: rgba(255,255,255,0.1);
    color: white;
}
/* adjusting the content  */
.main-content {
    margin-left: 260px;
    padding: 20px;
    min-height: 100vh;
    transition: margin-left 0.3s;
}
 </style>
<div class="sidebar" id="sidebar">
         <div class="sidebar-header">
            <h4> <img class="logo" src="sl_postal_logo.jpg" alt="SL Postal Logo">
              Admin Dashboard
            </h4>
          
       
            <small class="text-light">Q Mas - SL Postal Service</small>
         </div>
         
         @php
             $sidebarUser = auth()->user();
             $sidebarName = optional($sidebarUser)->name ?? 'Admin User';
             $avatarLetters = strtoupper(substr($sidebarName, 0, 2));
         @endphp
         
        <div class="user-info">
            <div class="avatar">
                <span>{{ $avatarLetters }}</span>
            </div>
            <div>
                <h6>{{ $sidebarName }}</h6>
                <small class="text-light">Staff ID: {{ optional($sidebarUser)->nic ?? sprintf('IT-%03d', optional($sidebarUser)->id ?? 1) }}</small>
                <small class="text-light">Branch: {{ optional($sidebarUser->location)->name ?? 'Main Branch' }}</small>
                <small class="text-light">DPMG: {{ optional($sidebarUser->dpmg)->name ?? 'N/A' }}</small>
                <small class="text-light">Division: {{ optional($sidebarUser->division)->name ?? 'N/A' }}</small>
                <small class="text-light">Location: {{ optional($sidebarUser->location)->name ?? 'N/A' }}</small>
            </div>
        </div>
        
        <div class="nav-links">
            <a href="/adminDashboard" class="nav-item active">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
            <a href="/addSubPo" class="nav-item ">
                <i class="bi bi-grid"></i>
                <span>Add Branch</span>
            </a>
            <a href="/addCategory" class="nav-item ">
                <i class="bi bi-tags"></i>
                <span>Add Services
                </span>
            </a>
            <a href="/addCategory" class="nav-item ">
                <i class="bi bi-tags"></i>
                <span>Add Categories</span>
            </a>
            
            <a href="/viewComplaints" class="nav-item">
                <i class="bi bi-exclamation-triangle"></i>
                <span>View Complaints</span>
            </a>
            <a href="/addUserForm" class="nav-item">
                <i class="bi bi-people"></i>
                <span>Add Users</span>
            </a>
            <a href="" class="nav-item">
                <i class="bi bi-bar-chart"></i>
                <span>View Reports</span>
            </a>
            <a href="" class="nav-item">
                <i class="bi bi-gear"></i>
                <span>Settings</span>
            </a>
            <a href="/logout" class="nav-item" style="color: #fca5a5;">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </a>
        </div>
</div>
