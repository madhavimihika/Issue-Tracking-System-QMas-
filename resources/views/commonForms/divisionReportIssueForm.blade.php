<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Complaint Reporting System | Easy Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('css/reportNewIssueForm.css') }}">
    <style>
       
    </style>
</head>
<body>
    @include('partials.sidebarDivision')

    @php
    use Illuminate\Support\Facades\DB;
    use App\Models\Dpmg;
    use App\Models\Divsuprtnd;
    use App\Models\Location;

    $user = Auth::user();
    
    // Get user location data
    $userOffice = null;
    $userDivision = null;
    $userDpmg = null;
    $userOfficeId = null;
    $userDivisionId = null;
    $userDpmgId = null;
    
    if ($user) {
        $userOfficeId = $user->location_id ?? null;
        $userDivisionId = $user->division_id ?? null;
        $userDpmgId = $user->dpmg_id ?? null;
        
        if ($userOfficeId) {
            try {
                $userOffice = Location::find($userOfficeId);
            } catch (\Exception $e) {
                $userOffice = null;
            }
        }
        
        if ($userDivisionId) {
            try {
                $userDivision = Divsuprtnd::find($userDivisionId);
            } catch (\Exception $e) {
                $userDivision = null;
            }
        }
        
        if ($userDpmgId) {
            try {
                $userDpmg = Dpmg::find($userDpmgId);
            } catch (\Exception $e) {
                $userDpmg = null;
            }
        }
    }
    
    // Set display values
    $displayOffice = $userOffice ? $userOffice->name : ($user->branch_name ?? 'Main Branch');
    $displayDivision = $userDivision ? $userDivision->name : ($user->division_name ?? 'Colombo North');
    $displayDpmg = $userDpmg ? $userDpmg->name : ($user->dpmg_name ?? 'Western Province');
    
    // Fetch only tables that exist
    $dpmgs = Dpmg::orderBy('name')->get();
    $divsuprtnds = Divsuprtnd::with('dpmg')->orderBy('name')->get();
    $locations = Location::orderBy('name')->get();
    @endphp
    
    <div class="main-content">
        <div class="container-main">
            <div class="page-header">
                <div class="header-content">
                    <div class="header-icon"> 
                        <i class="bi bi-headset"></i> 
                    </div>
                    <h1>Report a Complaint - DIVISION FORM</h1>
                    <p>Tell us about your issue and we'll help you resolve it quickly. Simple steps, easy process.</p>
                    <div class="alert alert-info mt-2">
                        <strong>Your Location (Sender):</strong>
                        {{ $displayDpmg }} / {{ $displayDivision }} / {{ $displayOffice }}
                    </div>
                </div>
                <button class="mobile-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            
            <!-- Progress Steps -->
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar"></div>
                <div class="step active" id="step1">
                    <div class="step-circle">
                        <span>1</span>
                        <i class="bi bi-check-lg" style="display: none;"></i>
                    </div>
                    <div class="step-label">Select Service</div>
                </div>
                <div class="step" id="step2">
                    <div class="step-circle">
                        <span>2</span>
                        <i class="bi bi-check-lg" style="display: none;"></i>
                    </div>
                    <div class="step-label">Enter Details</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-circle">
                        <span>3</span>
                        <i class="bi bi-check-lg" style="display: none;"></i>
                    </div>
                    <div class="step-label">Review & Submit</div>
                </div>
                <div class="step" id="step4">
                    <div class="step-circle">
                        <span>4</span>
                        <i class="bi bi-check-lg" style="display: none;"></i>
                    </div>
                    <div class="step-label">Confirmed</div>
                </div>
            </div>
            
            <!-- Form Container -->
            <div class="form-container">
                <!-- Step 1: Select Service -->
                <div class="form-section active" id="section1">
                    <h3 class="mb-4">What service is this about?</h3>
                    <p class="text-muted mb-4">Please select the service you need help with:</p>
                    
                    <div class="custom-dropdown">
                        <label class="dropdown-label" for="categoryFilter"><b>Select Category</b></label>
                        <select name="Category" id="categoryFilter" onchange="filterCards()">
                            <option value="">Choose a service..</option>
                            <option value="Receipt">Receipt</option>
                            <option value="Payment">Payments</option>
                            <option value="Mail Managements(Local and Foreign)">Mail Management</option>
                            <option value="Stamps">Stamps</option>
                            <option value="User Management">User Management</option>
                            <option value="Report">Report</option>
                            <option value="Form Stores">Form Stores</option>        
                            <option value="Statistics">Statistics</option>
                            <option value="Cash Sheet">Cash Sheet</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    
                    <div class="helper-text">
                        <i class="bi bi-lightbulb"></i>
                        <p><strong>Tip:</strong> Click on the service card that matches your complaint. You'll only see relevant options next.</p>
                    </div>
                    
                    <div class="service-cards" id="serviceCards"></div>
                </div>
                
                <!-- Step 2: Enter Details -->
                <div class="form-section" id="section2">
                    <h3 class="mb-4">Tell us more about the issue</h3>
                    <p class="text-muted mb-4">Please provide the required details for your complaint:</p>
                    
                    <div class="sender-receiver-section">
                        <h4 class="mb-3"><i class="bi bi-arrow-left-right"></i> Complaint Routing Information</h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="receiver-card">
                                    <h5 class="mb-3"><i class="bi bi-send"></i> From (Sender)</h5>
                                    <div class="sender-info">
                                        <p class="mb-2"><i class="bi bi-building"></i> <strong>Your Office:</strong> <span id="senderOfficeDisplay">{{ $displayOffice }}</span></p>
                                        <p class="mb-2"><i class="bi bi-diagram-3"></i> <strong>Division:</strong> <span id="senderDivisionDisplay">{{ $displayDivision }}</span></p>
                                        <p class="mb-0"><i class="bi bi-globe2"></i> <strong>Province:</strong> <span id="senderProvinceDisplay">{{ $displayDpmg }}</span></p>
                                    </div>
                                    <input type="hidden" id="sender_dpmg_id" value="{{ $userDpmgId ?? '' }}">
                                    <input type="hidden" id="sender_division_id" value="{{ $userDivisionId ?? '' }}">
                                    <input type="hidden" id="sender_location_id" value="{{ $userOfficeId ?? '' }}">
                                    <input type="hidden" id="sender_dpmg_name" value="{{ $displayDpmg }}">
                                    <input type="hidden" id="sender_division_name" value="{{ $displayDivision }}">
                                    <input type="hidden" id="sender_location_name" value="{{ $displayOffice }}">
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="receiver-card">
                                    <h5 class="mb-3"><i class="bi bi-inbox"></i> To (Receiver)</h5>
                                    <p class="text-muted small mb-3">Select who this complaint is about:</p>
                                    
                                    <div class="office-radio-group">
    <div class="office-radio-item">
        <input type="radio" name="officeType" id="radio_dpmg" value="dpmg" onchange="loadOfficeDropdown('dpmg')">
        <label for="radio_dpmg">
            <i class="bi bi-globe2"></i>
            <span>DPMG</span>
            <small>Provincial Office</small>
        </label>
    </div>
    <div class="office-radio-item">
        <input type="radio" name="officeType" id="radio_ds" value="ds" onchange="loadOfficeDropdown('ds')">
        <label for="radio_ds">
            <i class="bi bi-diagram-3"></i>
            <span>DS Division</span>
            <small>Divisional Office</small>
        </label>
    </div>
    <div class="office-radio-item">
        <input type="radio" name="officeType" id="radio_post_office" value="post_office" onchange="loadOfficeDropdown('post_office')">
        <label for="radio_post_office">
            <i class="bi bi-envelope"></i>
            <span>Post Office</span>
            <small>Main Post Office</small>
        </label>
    </div>
    <div class="office-radio-item">
        <input type="radio" name="officeType" id="radio_sub_post" value="sub_post" onchange="loadOfficeDropdown('sub_post')">
        <label for="radio_sub_post">
            <i class="bi bi-mailbox"></i>
            <span>Sub Post Office</span>
            <small>Branch Office</small>
        </label>
    </div>
    
    <!-- ADD IT DIVISION BUTTON HERE -->
    <div class="office-radio-item" id="itDivisionRadioItem">
        <input type="radio" name="officeType" id="radio_it_division" value="it_division" onchange="selectITDivision()">
        <label for="radio_it_division">
            <i class="bi bi-cpu"></i>
            <span>IT Division</span>
            <small>Technical Support</small>
        </label>
    </div>
</div>
                                    
                                    <div class="dynamic-dropdown-container" id="dynamicDropdownContainer" style="display: none;">
                                        <div class="search-box">
                                            <input type="text" id="officeSearch" placeholder="Search offices..." onkeyup="filterOfficeTable()">
                                            <i class="bi bi-search"></i>
                                        </div>
                                        <div class="table-responsive" id="officeTableContainer"></div>
                                    </div>
                                    
                                    <div class="receiver-preview" id="receiverPreview">
                                        <h6><i class="bi bi-send"></i> Complaint will be sent to:</h6>
                                        <p class="mb-1"><strong id="previewReceiverType">-</strong></p>
                                        <p class="mb-0" id="previewReceiverName">-</p>
                                        <small class="text-muted" id="previewReceiverPath">-</small>
                                    </div>
                                    
                                    <input type="hidden" id="receiver_office_id" value="">
                                    <input type="hidden" id="receiver_office_type" value="">
                                    <input type="hidden" id="receiver_office_name" value="">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="helper-text">
                        <i class="bi bi-info-circle"></i>
                        <p><strong>Important:</strong> Please fill in all required fields marked with * to proceed.</p>
                    </div>
                    
                    <div id="mandatoryFieldsContainer"></div>
                    
                    <div class="mb-4">
                        <h4 class="mb-3">More Details</h4>
                        <div class="field-group">
                            <label>Describe your issue in your own words</label>
                            <textarea class="field-input" id="description" rows="4" placeholder="Please describe what happened and how we can help..."></textarea>
                        </div>
                        
                        <div class="field-group">
                            <label for="severity">Severity Level <span class="text-danger">*</span></label>
                            <select class="field-input" id="severity" required>
                                <option value="">Select severity level...</option>
                                <option value="low">Low - Minor issue, no immediate impact</option>
                                <option value="medium">Medium - Affects some operations</option>
                                <option value="high">High - Major impact, needs attention</option>
                                <option value="critical">Critical - System down/urgent</option>
                            </select>
                            <small class="text-muted">This helps us prioritize your complaint</small>
                        </div>
                        
                        <div class="field-group">
                            <label>Upload supporting documents (optional)</label>
                            <div class="file-upload">
                                <input type="file" class="field-input" id="attachments" multiple accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                            </div>
                            <small class="text-muted">You can upload screenshots, photos, or documents that help explain the issue (max 5 files, 5MB each)</small>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn btn-prev" onclick="goBack()">
                                <i class="bi bi-chevron-left"></i>
                                Previous
                            </button>
                            <button type="button" class="btn btn-next" onclick="nextStep();">
                                Next: Review
                                <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Step 3: Review & Submit -->
                <div class="form-section" id="section3">
                    <div class="review-page">
                        <div class="review-header">
                            <div class="review-icon">
                                <i class="bi bi-clipboard-check"></i>
                            </div>
                            <h2 class="review-title">Review Your Complaint</h2>
                            <p class="review-subtitle">Please carefully review all the information below before submitting.</p>
                        </div>
                        
                        <div class="review-container">
                            <div class="review-card-section">
                                <div class="card-header">
                                    <i class="bi bi-arrow-left-right"></i>
                                    <h3>Routing Information</h3>
                                </div>
                                <div class="card-body">
                                    <div class="review-row">
                                        <div class="review-label">
                                            <i class="bi bi-send"></i>
                                            <span>From (Sender)</span>
                                        </div>
                                        <div class="review-value" id="reviewSender">{{ $displayOffice }} - {{ $displayDivision }} - {{ $displayDpmg }}</div>
                                    </div>
                                    <div class="review-row">
                                        <div class="review-label">
                                            <i class="bi bi-inbox"></i>
                                            <span>To (Receiver)</span>
                                        </div>
                                        <div class="review-value" id="reviewReceiver">--</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="review-card-section">
                                <div class="card-header">
                                    <i class="bi bi-briefcase"></i>
                                    <h3>Service Information</h3>
                                </div>
                                <div class="card-body">
                                    <div class="review-row">
                                        <div class="review-label">
                                            <i class="bi bi-building"></i>
                                            <span>Service</span>
                                        </div>
                                        <div class="review-value" id="reviewService">--</div>
                                    </div>
                                    <div class="review-row">
                                        <div class="review-label">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <span>Issue Type</span>
                                        </div>
                                        <div class="review-value" id="reviewCategory">--</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="review-card-section" id="mandatoryReviewCard">
                                <div class="card-header">
                                    <i class="bi bi-list-check"></i>
                                    <h3>Required Information</h3>
                                </div>
                                <div class="card-body" id="reviewMandatoryFields"></div>
                            </div>
                            
                            <div class="review-card-section">
                                <div class="card-header">
                                    <i class="bi bi-chat-dots"></i>
                                    <h3>Description</h3>
                                </div>
                                <div class="card-body">
                                    <p class="review-description" id="reviewDescription">--</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="confirmation-section">
                            <div class="confirmation-alert">
                                <i class="bi bi-shield-check"></i>
                                <div>
                                    <h4>Confirmation Required</h4>
                                    <p>By submitting this complaint, you confirm that all information provided is accurate and complete to the best of your knowledge.</p>
                                </div>
                            </div>
                            
                            <div class="confirmation-checkbox">
                                <input type="checkbox" class="form-check-input" id="confirmInfo" style="width: 24px; height: 24px; cursor: pointer;">
                                <label for="confirmInfo" style="cursor: pointer; margin-left: 12px; font-size: 16px; color: #333;">
                                    I confirm that all details are correct and complete
                                </label>
                            </div>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn btn-prev" onclick="goBack()">
                                <i class="bi bi-chevron-left"></i>
                                Back to Edit
                            </button>
                            <button type="button" class="btn btn-submit" onclick="submitForm()" id="submitBtn" disabled>
                                <i class="bi bi-check-circle"></i>
                                Submit Complaint
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Step 4: Success Page -->
                <div class="form-section" id="section4">
                    <div class="success-page">
                        <div class="success-animation">
                            <div class="success-checkmark">
                                <i class="bi bi-check-lg"></i>
                            </div>
                        </div>
                        
                        <h2 class="success-title">Complaint Submitted Successfully!</h2>
                        <p class="success-subtitle">Thank you for reporting this issue. We've received your complaint and will review it shortly.</p>
                        
                        <div class="complaint-summary">
                            <div class="summary-card">
                                <div class="summary-icon">
                                    <i class="bi bi-ticket"></i>
                                </div>
                                <div class="summary-content">
                                    <small class="summary-label">Complaint ID</small>
                                    <div class="complaint-id-display" id="successComplaintId">CMP-2026-001</div>
                                </div>
                            </div>
                            
                            <div class="summary-card">
                                <div class="summary-icon">
                                    <i class="bi bi-send"></i>
                                </div>
                                <div class="summary-content">
                                    <small class="summary-label">Sent To</small>
                                    <div id="successReceiver">-</div>
                                </div>
                            </div>
                            
                            <div class="summary-card">
                                <div class="summary-icon">
                                    <i class="bi bi-clock-history"></i>
                                </div>
                                <div class="summary-content">
                                    <small class="summary-label">Submission Time</small>
                                    <div class="submission-time" id="submissionTime">Just now</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="success-actions">
                            <button type="button" class="btn btn-action btn-print" onclick="printComplaint()">
                                <i class="bi bi-printer"></i>
                                Print Receipt
                            </button>
                            <button type="button" class="btn btn-action btn-download" onclick="downloadComplaint()">
                                <i class="bi bi-download"></i>
                                Download PDF
                            </button>
                            <button type="button" class="btn btn-action btn-new" onclick="newComplaint()">
                                <i class="bi bi-plus-circle"></i>
                                Report Another Issue
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center text-muted mt-4">
                <p><i class="bi bi-clock"></i> Average response time: 24 hours | <i class="bi bi-telephone"></i> Need urgent help? Call 1950</p>
            </div>
        </div>
    </div>
    
    <!-- Category Modal -->
    <div class="modal fade" id="categoryModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="bi bi-list-check"></i> 
                        <span id="modalServiceTitle">Select Issue Type</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="category-container">
                        <div class="category-grid" id="modalCategoryGrid"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Complaint Submitted Successfully!</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="success-icon">
                        <i class="bi bi-check-lg"></i>
                    </div>
                    <h4 class="mb-3">Thank You!</h4>
                    <p class="text-muted mb-4">Your complaint has been registered successfully.</p>
                    <div class="complaint-id" id="modalComplaintId">CMP-2024-001</div>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-outline-primary me-2" onclick="printComplaint()">
                        <i class="bi bi-printer"></i> Print Summary
                    </button>
                    <button type="button" class="btn btn-primary" onclick="newComplaint()">
                        <i class="bi bi-plus-circle"></i> Report Another Issue
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Store only data from tables that exist
        const allDPMGs = @json($dpmgs ?? []);
        const allDSDivisions = @json($divsuprtnds ?? []);
        const allLocations = @json($locations ?? []);
        
        let selectedOfficeType = "";
        let selectedOfficeData = null;

        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Services Data
        const servicesData = {
            "SLT": {
                icon: "bi-wifi",
                category: "Receipt",
                description: "Telecom payments",
                categories: ["Refund", "Transfer to correct number", "Cancel the refund request"],
                mandatoryFields: {
                    "Refund": ["Reference number", "Transaction date", "Account Number"],
                    "Transfer to correct number": ["Reference number", "Transaction date", "Wrong Account Number", "Correct Account Number"],
                    "Cancel the refund request": ["Reference number", "Transaction date", "reason of the refund cancelation"]
                }
            },
            "Water Bill": {
                icon: "bi-droplet",
                category: "Receipt",
                description: "Water bill payments",
                categories: ["Refund", "Transfer to correct number", "Cancel the refund request"],
                mandatoryFields: {
                    "Refund": ["Reference number", "Transaction date", "Account Number"],
                    "Transfer to correct number": ["Reference number", "Transaction date", "Wrong Account Number", "Correct Account Number"],
                    "Cancel the refund request": ["Reference number", "Transaction date", "reason of the refund cancelation"]
                }
            },
            "Holiday Home": {
                icon: "bi-house",
                category: "Receipt",
                description: "Holiday home bookings",
                categories: ["Postpone the date", "Cancel the Booking"],
                mandatoryFields: {
                    "Postpone the date": ["Booking ID", "Booking Date"],
                    "Cancel the Booking": ["Postpone Date", "reason of the refund cancelation"]
                }
            },
            "Mobitel": {
                icon: "bi-phone",
                category: "Receipt",
                description: "Mobile payments",
                categories: ["Transfer to correct number", "Refund"],
                mandatoryFields: {
                    "Transfer to correct number": ["Reference number", "Transaction date", "mobitel number", "Reason"],
                    "Refund": ["Reference number", "Transaction date", "mobitel number", "Reason"]
                }
            },
            "OSF": {
                icon: "bi-shield-check",
                category: "Receipt",
                description: "Fine payments",
                categories: ["Refund", "Transfer to correct police station", "Transfer to correct customer ID", 
                           "Transfer to correct offence date", "Transfer to correct offence number", "Cancel the refund request"],
                mandatoryFields: {
                    "Refund": ["Reference number", "Transaction date", "Reason for the Refund", "If the GR issued number of the GR"],
                    "Transfer to correct police station": ["Reference number", "Transaction date", "incorrect detail", "correct detail"],
                    "Transfer to correct customer ID": ["Reference number", "Transaction date", "incorrect detail", "correct detail"],
                    "Transfer to correct offence date": ["Reference number", "Transaction date", "incorrect detail", "correct detail"],
                    "Transfer to correct offence number": ["Reference number", "Transaction date", "incorrect detail", "correct detail"],
                    "Cancel the refund request": ["Reference number", "Transaction date", "Reason for the cancellation"]
                }
            },
            "PMT": {
                icon: "bi-receipt",
                category: "Report",
                description: "PMT services",
                categories: ["Name Change"],
                mandatoryFields: {
                    "Name Change": ["PMT Number", "Incorrect Name", "Correct Name"]
                }
            },
            "Ceylinco life": {
                icon: "bi-shield",
                category: "Insurance",
                description: "Life insurance",
                categories: ["Refund", "Transfer to correct policy number", "Cancel the refund request"],
                mandatoryFields: {
                    "Refund": ["Reference number", "Transaction date", "Reason for the Refund"],
                    "Transfer to correct vehicle/policy number": ["Reference number", "Transaction date", "Wrong Number", "Correct Number"],
                    "Cancel the refund request": ["Reference number", "Transaction date", "reason of the refund cancelation"]
                }
            },
            "Fairfirst": {
                icon: "bi-shield",
                category: "Insurance",
                description: "Insurance services",
                categories: ["Refund", "Transfer to correct policy number", "Cancel the refund request"],
                mandatoryFields: {
                    "Refund": ["Reference number", "Transaction date", "Reason for the Refund"],
                    "Transfer to correct vehicle/policy number": ["Reference number", "Transaction date", "Wrong Number", "Correct Number"],
                    "Cancel the refund request": ["Reference number", "Transaction date", "reason of the refund cancelation"]
                }
            },
            "NSB": {
                icon: "bi-bank",
                category: "User Management",
                description: "Bank registrations",
                categories: ["New registration", "Post office change"],
                mandatoryFields: {
                    "New registration": ["NIC Number", "NSB user ID", "Name", "Current office"],
                    "Post office change": ["NIC Number", "From office", "To Office"]
                }
            }
        };
        
        let currentStep = 1;
        let selectedService = "";
        let selectedCategory = "";
        let formData = {};
        
        document.addEventListener('DOMContentLoaded', function() {
            initializeServiceCards();
            updateProgressBar();
            
            document.getElementById('confirmInfo').addEventListener('change', function() {
                document.getElementById('submitBtn').disabled = !this.checked;
            });
            
            document.getElementById('categoryModal').addEventListener('hidden.bs.modal', function() {
                if (!selectedCategory) {
                    selectedService = "";
                    document.querySelectorAll('.service-card').forEach(card => {
                        card.classList.remove('selected');
                    });
                }
            });
        });
        function selectITDivision() {
    // Uncheck other radio buttons
    const radios = document.querySelectorAll('input[name="officeType"]');
    radios.forEach(radio => {
        if (radio.id !== 'radio_it_division') {
            radio.checked = false;
        }
    });
    
    // Check the IT Division radio
    const itRadio = document.getElementById('radio_it_division');
    if (itRadio) itRadio.checked = true;
    
    // Set selected office data
    selectedOfficeData = {
        type: 'it_division',
        id: String('it_division_' + Date.now()),
        name: 'IT Division',
        code: 'IT-DIV'
    };
    
    document.getElementById('receiver_office_id').value = selectedOfficeData.id;
    document.getElementById('receiver_office_type').value = 'it_division';
    document.getElementById('receiver_office_name').value = 'IT Division';
    
    // Hide the dynamic dropdown container
    const dynamicContainer = document.getElementById('dynamicDropdownContainer');
    if (dynamicContainer) dynamicContainer.style.display = 'none';
    
    // Clear office search
    const officeSearch = document.getElementById('officeSearch');
    if (officeSearch) officeSearch.value = '';
    
    // Update preview
    const receiverPreview = document.getElementById('receiverPreview');
    receiverPreview.classList.add('show');
    document.getElementById('previewReceiverType').innerHTML = '<i class="bi bi-cpu"></i> IT Division';
    document.getElementById('previewReceiverName').innerHTML = 'IT Division - Technical Support';
    document.getElementById('previewReceiverPath').textContent = 'Complaint will be routed to IT Division for technical resolution';
    
    console.log('IT Division selected as receiver');
}
        
        function loadOfficeDropdown(officeType) {
            selectedOfficeType = officeType;
            const container = document.getElementById('dynamicDropdownContainer');
            const tableContainer = document.getElementById('officeTableContainer');
            
            container.style.display = 'block';
            
            let offices = [];
            
            switch(officeType) {
                case 'dpmg':
                    offices = allDPMGs;
                    break;
                case 'ds':
                    offices = allDSDivisions;
                    break;
                case 'post_office':
                    offices = allLocations.filter(loc => String(loc.location_type) === '0' && ['Class I', 'Class II', 'Supra'].includes(loc.class));
                    break;
                case 'sub_post':
                    offices = allLocations.filter(loc => String(loc.location_type) === '1' && loc.class === 'Sub');
                    break;
                default:
                    offices = [];
            }
            
            renderOfficeTable(offices, officeType);
        }
        
        function renderOfficeTable(offices, officeType) {
            const tableContainer = document.getElementById('officeTableContainer');
            
            if (!offices || offices.length === 0) {
                tableContainer.innerHTML = '<div class="alert alert-info">No offices found in this category.</div>';
                return;
            }
            
            let tableHTML = `
                <table class="office-table">
                    <thead>
                        <tr>
                            <th>Office Name</th>
                            <th>Code / Details</th>
                        </tr>
                    </thead>
                    <tbody>
            `;
            
            offices.forEach(office => {
                const officeId = office.id || office.location_id || office.dpmg_id || office.divsup_id;
                const officeName = office.name || office.office_name;
                const officeCode = office.shortcode || office.code || office.division_code || '-';
                const escapedName = String(officeName).replace(/'/g, "\\'");
                
                tableHTML += `
                    <tr onclick="selectOffice('${officeType}', ${officeId}, '${escapedName}', '${officeCode}')">
                        <td><strong>${officeName}</strong>11
                        <td>${officeCode}11
                    60
                `;
            });
            
            tableHTML += `
                    </tbody>
                </table>
            `;
            
            tableContainer.innerHTML = tableHTML;
        }
        
        function filterOfficeTable() {
            const searchTerm = document.getElementById('officeSearch').value.toLowerCase();
            const rows = document.querySelectorAll('.office-table tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        }
        
        function selectOffice(officeType, officeId, officeName, officeCode) {
            document.querySelectorAll('.office-table tbody tr').forEach(row => {
                row.classList.remove('selected');
            });
            
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('selected');
            }
            
            selectedOfficeData = {
                type: officeType,
                id: officeId,
                name: officeName,
                code: officeCode
            };
            
            document.getElementById('receiver_office_id').value = officeId;
            document.getElementById('receiver_office_type').value = officeType;
            document.getElementById('receiver_office_name').value = officeName;
            
            updateReceiverPreviewFromSelection();
        }
        
        function updateReceiverPreviewFromSelection() {
            if (!selectedOfficeData) return;
            
            const receiverPreview = document.getElementById('receiverPreview');
            receiverPreview.classList.add('show');
            
            let typeLabel = "";
            switch(selectedOfficeData.type) {
                case 'dpmg': typeLabel = "DPMG Office (Provincial)"; break;
                case 'ds': typeLabel = "DS Division Office"; break;
                case 'post_office': typeLabel = "Post Office"; break;
                case 'sub_post': typeLabel = "Sub Post Office"; break;
                default: typeLabel = "Office";
            }
            
            document.getElementById('previewReceiverType').textContent = typeLabel;
            document.getElementById('previewReceiverName').textContent = selectedOfficeData.name;
            document.getElementById('previewReceiverPath').textContent = `Code: ${selectedOfficeData.code}`;
        }
        
        function initializeServiceCards() {
            const container = document.getElementById('serviceCards');
            container.innerHTML = '';
            
            const groupedServices = {};
            
            Object.keys(servicesData).forEach(service => {
                const serviceInfo = servicesData[service];
                const category = serviceInfo.category || 'Others';
                
                if (!groupedServices[category]) {
                    groupedServices[category] = [];
                }
                
                groupedServices[category].push({
                    name: service,
                    info: serviceInfo
                });
            });
            
            const sortedCategories = Object.keys(groupedServices).sort();
            
            sortedCategories.forEach(category => {
                const categoryHeader = document.createElement('div');
                categoryHeader.className = 'category-header';
                categoryHeader.innerHTML = `
                    <div class="category-title">
                        <i class="bi bi-folder"></i>
                        <h3>${category}</h3>
                        <span class="category-count">${groupedServices[category].length} services</span>
                    </div>
                    <hr class="category-hr">
                `;
                container.appendChild(categoryHeader);
                
                const categoryCards = document.createElement('div');
                categoryCards.className = 'category-cards';
                
                groupedServices[category].forEach(item => {
                    const card = document.createElement('div');
                    card.className = 'service-card';
                    card.setAttribute('data-category', category);
                    card.innerHTML = `
                        <div class="service-icon">
                            <i class="bi ${item.info.icon}"></i>
                        </div>
                        <h4>${item.name}</h4>
                        <p>${item.info.description || 'Click to select this service'}</p>
                        <small style="color: #999;">${category}</small>
                    `;
                    
                    card.addEventListener('click', (event) => selectService(item.name, event));
                    categoryCards.appendChild(card);
                });
                
                container.appendChild(categoryCards);
            });
            
            document.getElementById('categoryFilter').value = '';
        }
        
        function filterCards() {
            const filterSelect = document.getElementById('categoryFilter');
            const selectedCategory = filterSelect.value;
            const cards = document.querySelectorAll('.service-card');
            let visibleCount = 0;
            
            cards.forEach(card => {
                const cardCategory = card.getAttribute('data-category');
                
                if (selectedCategory === '' || cardCategory === selectedCategory) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });
            
            const container = document.getElementById('serviceCards');
            let noResultsMsg = document.getElementById('noResultsMessage');
            
            if (visibleCount === 0) {
                if (!noResultsMsg) {
                    noResultsMsg = document.createElement('div');
                    noResultsMsg.id = 'noResultsMessage';
                    noResultsMsg.className = 'text-center p-4';
                    noResultsMsg.style.cssText = 'grid-column: 1 / -1; color: #666;';
                    noResultsMsg.innerHTML = `
                        <i class="bi bi-emoji-frown" style="font-size: 48px; color: #ccc;"></i>
                        <h5 class="mt-3">No services found</h5>
                        <p class="text-muted">Try selecting a different category</p>
                    `;
                    container.appendChild(noResultsMsg);
                }
                noResultsMsg.style.display = 'block';
            } else {
                if (noResultsMsg) {
                    noResultsMsg.style.display = 'none';
                }
            }
        }
        
        function selectService(service, event) {
            selectedService = service;
            
            document.querySelectorAll('.service-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('selected');
            }
            
            document.getElementById('modalServiceTitle').textContent = `${service} - Select Issue Type`;
            populateCategoryModal(service);
            
            const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
            modal.show();
            
            formData.service = service;
        }
        
        function populateCategoryModal(service) {
            const container = document.getElementById('modalCategoryGrid');
            container.innerHTML = '';
            
            if (servicesData[service]) {
                servicesData[service].categories.forEach(category => {
                    const option = document.createElement('div');
                    option.className = 'category-option';
                    
                    const categoryName = typeof category === 'object' ? 
                        (category.category_name || category.name) : category;
                    
                    option.innerHTML = `
                        <h5>${categoryName}</h5>
                        <p>Select this issue type</p>
                    `;
                    
                    option.addEventListener('click', () => selectCategoryFromModal(categoryName));
                    container.appendChild(option);
                });
            }
        }
        
        function selectCategoryFromModal(category) {
            if (typeof category === 'object' && category !== null) {
                selectedCategory = category.category_name || category.name || category;
            } else {
                selectedCategory = category;
            }
            
            const modal = bootstrap.Modal.getInstance(document.getElementById('categoryModal'));
            modal.hide();
            
            setTimeout(() => {
                nextStep();
            }, 300);
        }
        
        function showMandatoryFields() {
            const container = document.getElementById('mandatoryFieldsContainer');
            container.innerHTML = '';
            
            if (selectedService && selectedCategory && 
                servicesData[selectedService] && 
                servicesData[selectedService].mandatoryFields[selectedCategory]) {
                
                const fieldsDiv = document.createElement('div');
                fieldsDiv.className = 'mandatory-fields';
                
                const title = document.createElement('h4');
                title.innerHTML = `<i class="bi bi-card-checklist"></i> Required Information`;
                fieldsDiv.appendChild(title);
                
                const fields = servicesData[selectedService].mandatoryFields[selectedCategory];
                fields.forEach((field, index) => {
                    const fieldGroup = document.createElement('div');
                    fieldGroup.className = 'field-group';
                    
                    const label = document.createElement('label');
                    label.textContent = field;
                    label.htmlFor = `field_${index}`;
                    
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.className = 'field-input';
                    input.id = `field_${index}`;
                    input.placeholder = `Enter ${field.toLowerCase()}`;
                    input.addEventListener('input', () => validateMandatoryFields());
                    
                    fieldGroup.appendChild(label);
                    fieldGroup.appendChild(input);
                    fieldsDiv.appendChild(fieldGroup);
                });
                
                container.appendChild(fieldsDiv);
            }
            
            validateMandatoryFields();
        }
        
        function validateMandatoryFields() {
            const inputs = document.querySelectorAll('#mandatoryFieldsContainer input');
            let allValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    allValid = false;
                }
            });
            
            const description = document.getElementById('description').value.trim();
            
            const isValid = allValid && description && selectedCategory;
            
            if (isValid && currentStep === 2) {
                setTimeout(() => {
                    nextStep();
                }, 500);
            }
        }
        
        function nextStep() {
            if (currentStep === 1) {
                if (!selectedService) {
                    alert('Please select a service first');
                    return;
                }
                if (!selectedCategory) {
                    alert('Please select a complaint category');
                    return;
                }
                showMandatoryFields();
            } else if (currentStep === 2) {
                if (!selectedOfficeData) {
                    alert('Please select a receiver (who this complaint is about) from the list');
                    return;
                }
                
                const inputs = document.querySelectorAll('#mandatoryFieldsContainer input');
                for (let input of inputs) {
                    if (!input.value.trim()) {
                        alert(`Please fill in: ${input.previousElementSibling.textContent.replace(' *', '')}`);
                        input.focus();
                        return;
                    }
                }
                
                if (!document.getElementById('description').value.trim()) {
                    alert('Please provide a description of the issue');
                    document.getElementById('description').focus();
                    return;
                }
                
                formData.category = selectedCategory;
                formData.description = document.getElementById('description').value;
                formData.severity = document.getElementById('severity').value;
                formData.fields = {};
                
                inputs.forEach((input, index) => {
                    const label = input.previousElementSibling.textContent.replace(' *', '');
                    formData.fields[label] = input.value;
                });
                
                updateReviewSection();
            }
            
            document.getElementById(`step${currentStep}`).classList.add('completed');
            document.getElementById(`section${currentStep}`).classList.remove('active');
            
            currentStep++;
            
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`section${currentStep}`).classList.add('active');
            
            updateProgressBar();
        }
        
        function prevStep() {
            if (currentStep === 1) return;
            
            document.getElementById(`step${currentStep}`).classList.remove('active');
            document.getElementById(`section${currentStep}`).classList.remove('active');
            
            currentStep--;
            
            document.getElementById(`step${currentStep}`).classList.remove('completed');
            document.getElementById(`step${currentStep}`).classList.add('active');
            document.getElementById(`section${currentStep}`).classList.add('active');
            
            updateProgressBar();
        }
        
        function goBack() {
            prevStep();
        }
        
        function updateProgressBar() {
            const progress = ((currentStep - 1) / 3) * 100;
            document.getElementById('progressBar').style.width = `${progress}%`;
        }
        
        function updateReviewSection() {
            document.getElementById('reviewService').textContent = selectedService;
            document.getElementById('reviewCategory').textContent = selectedCategory;
            document.getElementById('reviewDescription').textContent = formData.description;
            
            if (selectedOfficeData) {
                document.getElementById('reviewReceiver').textContent = selectedOfficeData.name;
            }
            
            const container = document.getElementById('reviewMandatoryFields');
            container.innerHTML = '';
            
            if (formData.fields && Object.keys(formData.fields).length > 0) {
                Object.keys(formData.fields).forEach(key => {
                    const reviewRow = document.createElement('div');
                    reviewRow.className = 'review-row';
                    
                    const labelDiv = document.createElement('div');
                    labelDiv.className = 'review-label';
                    labelDiv.innerHTML = `<i class="bi bi-check2-circle"></i><span>${key}</span>`;
                    
                    const valueDiv = document.createElement('div');
                    valueDiv.className = 'review-value';
                    valueDiv.textContent = formData.fields[key];
                    
                    reviewRow.appendChild(labelDiv);
                    reviewRow.appendChild(valueDiv);
                    container.appendChild(reviewRow);
                });
            }
        }
   function submitForm() {
    if (!document.getElementById('confirmInfo').checked) {
        alert('Please confirm that all information is correct');
        return;
    }
    
    // DEBUG: Check if service and category are populated
    console.log('=== DEBUG SUBMITFORM ===');
    console.log('selectedService:', selectedService);
    console.log('selectedCategory:', selectedCategory);
    console.log('typeof selectedService:', typeof selectedService);
    console.log('typeof selectedCategory:', typeof selectedCategory);
    
    // VALIDATE that service and category are set before submission
    if (!selectedService || selectedService === '' || selectedService === 'undefined') {
        alert('ERROR: Service not selected\n\nPlease go back and select a service in Step 1');
        return;
    }
    
    if (!selectedCategory || selectedCategory === '' || selectedCategory === 'undefined') {
        alert('ERROR: Category not selected\n\nPlease go back and select a category in Step 1');
        return;
    }
    
    const complaintId = 'CMP-' + new Date().getFullYear() + '-' + 
        String(Math.floor(100 + Math.random() * 900)).padStart(3, '0');
    
    const now = new Date();
    
    // Get sender info
    const senderDivisionName = document.getElementById('sender_division_name')?.value || '{{ $displayDivision }}';
    const senderOfficeName = document.getElementById('sender_location_name')?.value || '{{ $displayOffice }}';
    const senderDpmgName = document.getElementById('sender_dpmg_name')?.value || '{{ $displayDpmg }}';
    
    // Prepare data - THIS IS CRITICAL FOR ROUTING
    const complaintData = {
        service: selectedService,
        category: selectedCategory,
        description: formData.description,
        mandatory_fields: formData.fields || {},
        severity: document.getElementById('severity').value,
        
        // THIS IS WHERE THE COMPLAINT GETS ROUTED
        receiver_office_type: selectedOfficeData?.type || null,
        receiver_office_id: selectedOfficeData?.id || null,
        receiver_office_name: selectedOfficeData?.name || null,
        
        // Sender info for tracking
        current_division: senderDivisionName,
        current_office: senderOfficeName,
        current_province: senderDpmgName,
    };
    
    console.log('=== SUBMITTING COMPLAINT ===');
    console.log('Selected Receiver Type:', complaintData.receiver_office_type);
    console.log('Selected Receiver ID:', complaintData.receiver_office_id);
    console.log('Selected Receiver Name:', complaintData.receiver_office_name);
    console.log('This complaint will be ROUTED to:', complaintData.receiver_office_name);
    console.log('Full data:', complaintData);
    
    const submitBtn = document.getElementById('submitBtn');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...';
    submitBtn.disabled = true;
    
    // IMPORTANT: Get CSRF token properly
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    console.log('CSRF Token found:', csrfToken ? 'Yes' : 'No');
    
    fetch('/complaints', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin',  // This sends cookies
        body: JSON.stringify(complaintData)
    })
    .then(response => {
        console.log('Response status:', response.status);
        if (!response.ok) {
            return response.json().then(err => {
                throw new Error(err.message || 'Server error');
            });
        }
        return response.json();
    })
    .then(data => {
        document.getElementById('successComplaintId').textContent = data.complaint_id || complaintId;
        document.getElementById('modalComplaintId').textContent = data.complaint_id || complaintId;
        document.getElementById('submissionTime').textContent = now.toLocaleTimeString() + ' - ' + now.toLocaleDateString();
        
        if (selectedOfficeData?.name) {
            document.getElementById('successReceiver').innerHTML = `${selectedOfficeData.name}<br><small class="text-muted">Routed to this office</small>`;
        }
        
        document.getElementById('step3').classList.add('completed');
        document.getElementById('section3').classList.remove('active');
        currentStep = 4;
        document.getElementById('step4').classList.add('active');
        document.getElementById('section4').classList.add('active');
        updateProgressBar();
        
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
        
        const successModal = new bootstrap.Modal(document.getElementById('successModal'));
        successModal.show();
        
        // Show where the complaint was routed
        alert(`Complaint submitted successfully!\n\nRouted to: ${selectedOfficeData?.name || 'Unknown'}\nComplaint ID: ${data.complaint_id}`);
    })
    .catch(error => {
        console.error('Submission error:', error);
        alert('Error submitting complaint: ' + error.message);
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    });
}
        function printComplaint() {
            const printContent = `
                <html>
                <head>
                    <title>Complaint Summary</title>
                    <style>
                        body { font-family: Arial, sans-serif; padding: 20px; }
                        h1 { color: #4361ee; }
                        .info { margin: 15px 0; padding: 10px; background: #f0f8ff; border-radius: 5px; }
                    </style>
                </head>
                <body>
                    <h1>Complaint Summary</h1>
                    <div class="info"><strong>Complaint ID:</strong> ${document.getElementById('modalComplaintId').textContent}</div>
                    <div class="info"><strong>Service:</strong> ${selectedService}</div>
                    <div class="info"><strong>Category:</strong> ${selectedCategory}</div>
                    <div class="info"><strong>Description:</strong><br>${formData.description}</div>
                    <div class="info"><strong>Submitted:</strong> ${new Date().toLocaleString()}</div>
                    <div class="info"><strong>Sent To:</strong> ${document.getElementById('successReceiver')?.textContent || 'N/A'}</div>
                    <p><em>Keep this reference for future communication.</em></p>
                </body>
                </html>
            `;
            
            const printWindow = window.open('', '_blank');
            printWindow.document.write(printContent);
            printWindow.document.close();
            printWindow.print();
        }
        
        function newComplaint() {
            selectedService = "";
            selectedCategory = "";
            formData = {};
            selectedOfficeData = null;
            
            document.querySelectorAll('input[name="officeType"]').forEach(radio => {
                radio.checked = false;
            });
            
            document.getElementById('dynamicDropdownContainer').style.display = 'none';
            document.getElementById('receiverPreview').classList.remove('show');
            
            document.querySelectorAll('.service-card, .category-option').forEach(el => {
                el.classList.remove('selected');
            });
            
            document.getElementById('description').value = '';
            document.getElementById('confirmInfo').checked = false;
            document.getElementById('mandatoryFieldsContainer').innerHTML = '';
            document.getElementById('reviewMandatoryFields').innerHTML = '';
            document.getElementById('officeSearch').value = '';
            document.getElementById('severity').value = '';
            
            document.querySelectorAll('.step').forEach((step, index) => {
                step.classList.remove('active', 'completed');
                if (index === 0) step.classList.add('active');
            });
            
            document.querySelectorAll('.form-section').forEach((section, index) => {
                section.classList.remove('active');
                if (index === 0) section.classList.add('active');
            });
            
            currentStep = 1;
            updateProgressBar();
            
            const successModal = bootstrap.Modal.getInstance(document.getElementById('successModal'));
            if (successModal) successModal.hide();
        }
        
        function downloadComplaint() {
            const complaintId = window.lastComplaintId || document.getElementById('successComplaintId').textContent;
            const now = new Date();
            const content = `
Complaint Receipt - SL Postal Issue Tracking System
--------------------------------------------------

STATUS: RECEIVED & CONFIRMED
Complaint ID: ${complaintId}

SUBMISSION DETAILS:
Submitted: ${now.toLocaleString()}
Service: ${selectedService}
Issue Type: ${selectedCategory}
Sent To: ${document.getElementById('successReceiver')?.textContent || 'N/A'}

DESCRIPTION:
${formData.description || 'N/A'}

MANDATORY INFORMATION:
${Object.entries(formData.fields || {}).map(([key, value]) => `${key}: ${value}`).join('\n')}

Generated: ${now.toLocaleString()}
==================================================
            `;
            
            const element = document.createElement('a');
            element.setAttribute('href', 'data:text/plain;charset=utf-8,' + encodeURIComponent(content));
            element.setAttribute('download', `Complaint_${complaintId}.txt`);
            element.style.display = 'none';
            document.body.appendChild(element);
            element.click();
            document.body.removeChild(element);
        }
    </script>
</body>
</html>