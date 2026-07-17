<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Assigned Issues | Branch Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/allInOne.css') }}">
</head>
<body class="assigned-issues">
    @include('partials.sidebar')
    
    <div class="main-content">
        <div class="page-header"  style="background-color: #991b1b; color: white; padding: 10px; border-radius: 5px;  ">
            <div class="header-content" >
                <div class="header-icon" >
                    <i class="bi bi-ticket-detailed"></i>
                </div>
                <div >
                    <h1 style="color:white">Assigned Issues</h1>
                    <p>Issues sent to: <strong id="userBranchName">Loading...</strong></p>
                </div>
            </div>
            <button class="mobile-toggle" id="menuToggle">
                <i class="bi bi-list"></i>
            </button>
        </div>
        
        <div id="loadingState" class="text-center py-5">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;"></div>
            <p class="mt-3">Loading assigned issues...</p>
        </div>
        
        <div id="errorState" class="error-state" style="display: none;">
            <div class="error-icon">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <h3>Failed to Load Issues</h3>
            <p id="errorMessage">Unable to load assigned issues. Please check your connection and try again.</p>
            <button class="btn btn-primary mt-3" onclick="loadAssignedIssues()">
                <i class="bi bi-arrow-repeat"></i> Retry
            </button>
        </div>
        
        <div id="emptyState" class="empty-state" style="display: none;">
            <i class="bi bi-inbox" style="font-size: 64px; color: #cbd5e0;"></i>
            <h3 class="mt-3">No Assigned Issues</h3>
            <p>There are no issues assigned to your branch at the moment.</p>
            <small class="text-muted">When someone sends a complaint to your branch, it will appear here.</small>
        </div>
        
        <div id="assignedIssuesGrid" class="report-grid"></div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Display user branch name
        const userBranch = '{{ Auth::user()->location ? Auth::user()->location->name : "Your Branch" }}';
        document.getElementById('userBranchName').textContent = userBranch;
        
        function sanitize(value) {
            if (value === null || value === undefined) return '';
            return String(value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }
        
        // Mobile sidebar toggle
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Load assigned issues on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadAssignedIssues();
        });
       function loadAssignedIssues() {
    // Show loading, hide others
    document.getElementById('loadingState').style.display = 'block';
    document.getElementById('errorState').style.display = 'none';
    document.getElementById('emptyState').style.display = 'none';
    document.getElementById('assignedIssuesGrid').innerHTML = '';
    
    console.log('=== FETCHING ASSIGNED ISSUES ===');
    console.log('User branch:', userBranch);
    
    fetch('/complaints/branch', {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            return response.text().then(text => {
                console.error('Error response:', text);
                throw new Error(`HTTP ${response.status}: ${text}`);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        document.getElementById('loadingState').style.display = 'none';
        
        if (!data || data.length === 0) {
            console.log('No complaints found');
            document.getElementById('emptyState').style.display = 'block';
        } else {
            console.log(`Found ${data.length} complaints`);
            renderIssues(data);
        }
    })
    .catch(error => {
        console.error('Error loading issues:', error);
        document.getElementById('loadingState').style.display = 'none';
        document.getElementById('errorState').style.display = 'block';
        document.getElementById('errorMessage').innerHTML = error.message || 'Unable to load assigned issues. Please try again.<br><br>Check the console for details.';
    });
}
        function renderIssues(issues) {
            const grid = document.getElementById('assignedIssuesGrid');
            grid.innerHTML = '';
            
            issues.forEach(issue => {
                const statusClass = issue.status === 'in_progress' ? 'in_progress' : 
                                  (issue.status === 'resolved' ? 'resolved' : 'submitted');
                
                const priorityClass = issue.priority === 'High' ? 'priority-high' : 
                                     (issue.priority === 'Medium' ? 'priority-medium' : 'priority-low');
                
                const card = document.createElement('div');
                card.className = 'report-card';
                
                card.innerHTML = `
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="report-id">${issue.ticket_id || issue.complaint_id || 'N/A'}</div>
                            <div class="mt-2">
                                <span class="badge-${statusClass}">${issue.status?.replace('_', ' ') || 'Pending'}</span>
                                <span class="${priorityClass} ms-2">● ${issue.priority || 'Medium'} Priority</span>
                            </div>
                        </div>
                        <small class="text-muted">${timeAgo(issue.submitted_at || issue.created_at)}</small>
                    </div>
                    
                    <div class="sender-info">
                        <i class="bi bi-send"></i> <strong>From:</strong> ${issue.sender || 'Unknown'}
                        ${issue.sender_division ? `<br><i class="bi bi-diagram-3"></i> <strong>Division:</strong> ${issue.sender_division}` : ''}
                    </div>
                    
                    <div class="mt-3">
                        <p class="mb-1"><strong>Service:</strong> ${issue.service ? String(issue.service).trim() : 'N/A'}</p>
                        <p class="mb-1"><strong>Category:</strong> ${issue.category ? String(issue.category).trim() : 'N/A'}</p>
                        <p class="mb-0 text-muted small">${(issue.description || '').substring(0, 120)}${(issue.description || '').length > 120 ? '...' : ''}</p>
                    </div>
                    ${renderEscalationHistory(issue.escalation_history, issue.escalated_to)}
                    <div class="mt-3 pt-2 border-top">
                        <button class="btn btn-sm btn-primary w-100" onclick="viewIssueDetails('${issue.ticket_id || issue.complaint_id || issue.id}')">
                            <i class="bi bi-eye"></i> View Details
                        </button>
                    </div>
                `;
                
                grid.appendChild(card);
            });
        }
        
        function viewIssueDetails(identifier) {
            if (!identifier) {
                alert('Unable to load complaint details.');
                return;
            }

            fetch('/complaints/' + encodeURIComponent(identifier) + '/mark-read', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .catch(error => {
                console.error('Mark read failed:', error);
            })
            .finally(() => {
                if (window.updateSidebarCounts) {
                    window.updateSidebarCounts();
                }
                window.location.href = '/complaints/' + encodeURIComponent(identifier);
            });
        }

        function renderEscalationHistory(escalationHistory, escalatedTo) {
            let history = [];
            if (Array.isArray(escalationHistory)) {
                history = escalationHistory;
            } else if (typeof escalationHistory === 'string' && escalationHistory.length > 0) {
                try {
                    history = JSON.parse(escalationHistory);
                } catch (err) {
                    console.warn('Failed to parse escalation history JSON', err, escalationHistory);
                    history = [];
                }
            }

            if (!history || history.length === 0) {
                return escalatedTo ? `<div class="escalation-box"><strong>Escalation</strong> Currently escalated to <strong>${sanitize(escalatedTo)}</strong>.</div>` : '';
            }

            const historyItems = history.map(entry => {
                const when = entry.date || entry.escalated_at || entry.created_at || 'Unknown time';
                const from = entry.from || entry.escalated_from || 'Branch';
                const to = entry.to || entry.escalated_to || 'Unknown';
                const note = entry.note || entry.reason || '';
                const actor = entry.by || entry.user || 'System';

                return `<li><strong>${sanitize(when)}</strong> — ${sanitize(from)} → ${sanitize(to)}${note ? ` <br><small>${sanitize(note)}</small>` : ''}${actor ? ` <br><small class="text-muted">by ${sanitize(actor)}</small>` : ''}</li>`;
            }).join('');

            return `
                <div class="escalation-box">
                    <strong>Escalation History</strong>
                    <ul>${historyItems}</ul>
                </div>
            `;
        }
        
        function timeAgo(dateString) {
            if (!dateString) return 'Recently';
            const date = new Date(dateString);
            const now = new Date();
            const seconds = Math.floor((now - date) / 1000);
            
            if (seconds < 60) return 'just now';
            const minutes = Math.floor(seconds / 60);
            if (minutes < 60) return minutes + ' min ago';
            const hours = Math.floor(minutes / 60);
            if (hours < 24) return hours + ' hour' + (hours > 1 ? 's' : '') + ' ago';
            const days = Math.floor(hours / 24);
            if (days < 30) return days + ' day' + (days > 1 ? 's' : '') + ' ago';
            const months = Math.floor(days / 30);
            return months + ' month' + (months > 1 ? 's' : '') + ' ago';
        }
    </script>
</body>
</html>