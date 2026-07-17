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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        /* Horizontal Office Options - Button Style */
        .office-radio-group {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
            justify-content: space-between;
        }

        .office-radio-item {
            flex: 1;
            min-width: 0;
            cursor: pointer;
        }

        .office-radio-item input[type="radio"] {
            display: none;
        }

        .office-radio-item label {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            padding: 12px 8px;
            background: #f8f9fa;
            border: 2px solid #e9ecef;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            height: 100%;
        }

        .office-radio-item label i {
            font-size: 24px;
            margin-bottom: 8px;
            color: #6c757d;
        }

        .office-radio-item label span {
            font-weight: 600;
            font-size: 13px;
            color: #495057;
            margin-bottom: 4px;
        }

        .office-radio-item label small {
            font-size: 10px;
            color: #6c757d;
        }

        .office-radio-item label:hover {
            background: #e8f0fe;
            border-color: #4361ee;
            transform: translateY(-2px);
        }

        .office-radio-item label:hover i {
            color: #4361ee;
        }

        .office-radio-item input[type="radio"]:checked + label {
            background: linear-gradient(135deg, #4361ee, #3b2ad8);
            border-color: #4361ee;
            box-shadow: 0 4px 12px rgba(67, 97, 238, 0.3);
        }

        .office-radio-item input[type="radio"]:checked + label i,
        .office-radio-item input[type="radio"]:checked + label span,
        .office-radio-item input[type="radio"]:checked + label small {
            color: white;
        }

        #radio_it_division:checked + label {
            background: linear-gradient(135deg, #10b981, #059669);
            border-color: #10b981;
        }

        .btn-it-division {
            background: linear-gradient(135deg, #10b981, #059669);
            border: none;
            border-radius: 10px;
            padding: 12px 20px;
            color: white;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            width: 100%;
        }

        .btn-it-division:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        @media (max-width: 768px) {
            .office-radio-group {
                flex-direction: column;
            }
            .office-radio-item label {
                flex-direction: row;
                justify-content: flex-start;
                gap: 15px;
                padding: 12px 15px;
            }
            .office-radio-item label i {
                margin-bottom: 0;
            }
        }
    </style>
</head>
<body>
    @include('partials.sidebar')

    @php
    use Illuminate\Support\Facades\DB;
    use App\Models\Dpmg;
    use App\Models\Divsuprtnd;
    use App\Models\Location;

    $user = Auth::user();
    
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
            } catch (Exception $e) {
                $userOffice = null;
            }
        }
        
        if ($userDivisionId) {
            try {
                $userDivision = Divsuprtnd::find($userDivisionId);
            } catch (Exception $e) {
                $userDivision = null;
            }
        }
        
        if ($userDpmgId) {
            try {
                $userDpmg = Dpmg::find($userDpmgId);
            } catch (Exception $e) {
                $userDpmg = null;
            }
        }
    }
    
    $displayOffice = $userOffice ? $userOffice->name : ($user->branch_name ?? 'Main Branch');
    $displayDivision = $userDivision ? $userDivision->name : ($user->division_name ?? 'Colombo North');
    $displayDpmg = $userDpmg ? $userDpmg->name : ($user->dpmg_name ?? 'Western Province');
    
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
                    <div>
                        <h1 style="color:white">Report a Complaint</h1>
                        <p>Tell us about your issue and we'll help you resolve it quickly. Simple steps, easy process.</p>
                    </div>
                </div>
                <button class="mobile-toggle" id="menuToggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            
            <div class="progress-steps">
                <div class="progress-bar" id="progressBar"></div>
                <div class="step active" id="step1">
                    <div class="step-circle">1</div>
                    <div class="step-label">Select Service</div>
                </div>
                <div class="step" id="step2">
                    <div class="step-circle">2</div>
                    <div class="step-label">Enter Details</div>
                </div>
                <div class="step" id="step3">
                    <div class="step-circle">3</div>
                    <div class="step-label">Review & Submit</div>
                </div>
                <div class="step" id="step4">
                    <div class="step-circle">4</div>
                    <div class="step-label">Confirmed</div>
                </div>
            </div>
            
            <div class="form-container">
                <!-- Step 1: Select Service -->
                <div class="form-section active" id="section1">
                    <h3 class="mb-4">What service is this about?</h3>
                    <p class="text-muted mb-4">Please select the service you need help with:</p>
                    
                    <div class="custom-dropdown mb-4">
                        <label class="dropdown-label"><b>Filter by Category</b></label>
                        <select id="categoryFilter" onchange="filterCards()" class="field-input">
                            <option value="">All Services</option>
                            <option value="Receipt">Receipt</option>
                            <option value="Payment">Payments</option>
                            <option value="Mail Management">Mail Management</option>
                            <option value="Stamps">Stamps</option>
                            <option value="User Management">User Management</option>
                            <option value="Report">Report</option>
                            <option value="Insurance">Insurance</option>
                            <option value="Others">Others</option>
                        </select>
                    </div>
                    
                    <div class="helper-text">
                        <i class="bi bi-lightbulb"></i>
                        <p><strong>Tip:</strong> Click on the service card that matches your complaint.</p>
                    </div>
                    
                    <div class="service-cards" id="serviceCards"></div>
                    <div class="selected-service-summary" id="selectedServiceInfo" style="margin-top: 18px; color: #495057; font-weight: 500;">
                        No service selected yet. Click a card to choose a service and issue type.
                    </div>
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
                                        <p><i class="bi bi-building"></i> <strong>Your Office:</strong> <span id="senderOfficeDisplay">{{ $displayOffice }}</span></p>
                                        <p><i class="bi bi-diagram-3"></i> <strong>Division:</strong> <span id="senderDivisionDisplay">{{ $displayDivision }}</span></p>
                                        <p><i class="bi bi-globe2"></i> <strong>Province:</strong> <span id="senderProvinceDisplay">{{ $displayDpmg }}</span></p>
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
                                    
                                    <!-- Radio buttons for office types -->
                                    <div class="office-radio-group" id="officeRadioGroup">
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
                                        
                                        <!-- IT DIVISION option -->
                                        <div class="office-radio-item" id="itDivisionRadioItem" style="display: none;">
                                            <input type="radio" name="officeType" id="radio_it_division" value="it_division" onchange="selectITDivision()">
                                            <label for="radio_it_division">
                                                <i class="bi bi-cpu"></i>
                                                <span>IT Division</span>
                                                <small>Technical Support</small>
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <!-- IT Division Button Container -->
                                    <div id="itDivisionButtonContainer" style="display: none; margin-top: 15px;">
                                        <button type="button" id="itDivisionBtn" class="btn-it-division w-100" onclick="selectITDivision()">
                                            <i class="bi bi-cpu"></i> 
                                            <span>Send to IT Division (Default)</span>
                                            <i class="bi bi-arrow-right-circle"></i>
                                        </button>
                                        <small class="text-muted d-block text-center mt-2">Quick route technical issues to IT Division</small>
                                    </div>
                                    
                                    <div id="privilegeNotice" class="mb-3"></div>
                                    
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
                            <label>Describe your issue in your own words <span class="text-danger">*</span></label>
                            <textarea class="field-input" id="description" rows="4" placeholder="Please describe what happened and how we can help..."></textarea>
                        </div>
                        
                        <div class="field-group">
                            <label for="severity">Severity Level <span class="text-danger">*</span></label>
                            <select class="field-input" id="severity" required>
                                <option value="">Select severity level...</option>
                                <option value="low">Low - Minor issue</option>
                                <option value="medium">Medium - Affects operations</option>
                                <option value="high">High - Major impact</option>
                                <option value="critical">Critical - Urgent</option>
                            </select>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn-prev" onclick="goBack()">
                                <i class="bi bi-chevron-left"></i> Previous
                            </button>
                            <button type="button" class="btn-next" onclick="nextStep()">
                                Next: Review <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Step 3: Review & Submit -->
                <div class="form-section" id="section3">
                    <div class="review-page">
                        <div class="review-header text-center mb-4">
                            <h2>Review Your Complaint</h2>
                            <p class="text-muted">Please carefully review all the information below before submitting.</p>
                        </div>
                        
                        <div id="reviewContent"></div>
                        
                        <div class="confirmation-section">
                            <div class="confirmation-checkbox">
                                <input type="checkbox" id="confirmInfo">
                                <label for="confirmInfo" style="margin-left: 10px;">I confirm that all details are correct and complete</label>
                            </div>
                        </div>
                        
                        <div class="btn-group">
                            <button type="button" class="btn-prev" onclick="goBack()">
                                <i class="bi bi-chevron-left"></i> Back to Edit
                            </button>
                            <button type="button" class="btn-submit" onclick="submitForm()" id="submitBtn" disabled>
                                <i class="bi bi-check-circle"></i> Submit Complaint
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Step 4: Success Page -->
                <div class="form-section" id="section4">
                    <div class="success-page">
                        <div class="success-checkmark">
                            <i class="bi bi-check-lg"></i>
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
                                    <div class="complaint-id-display" id="successComplaintId">-</div>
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
                            <button type="button" class="btn-action btn-print" onclick="printComplaint()">
                                <i class="bi bi-printer"></i> Print Receipt
                            </button>
                            <button type="button" class="btn-action btn-download" onclick="downloadComplaint()">
                                <i class="bi bi-download"></i> Download PDF
                            </button>
                            <button type="button" class="btn-action btn-new" onclick="newComplaint()">
                                <i class="bi bi-plus-circle"></i> Report Another Issue
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Category Modal -->
    <div class="modal fade" id="categoryModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-list-check"></i> <span id="modalServiceTitle">Select Issue Type</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="category-grid" id="modalCategoryGrid"></div>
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
                <div class="modal-body text-center">
                    <i class="bi bi-check-circle-fill" style="font-size: 60px; color: #28a745;"></i>
                    <h4 class="mt-3">Thank You!</h4>
                    <p>Your complaint has been registered successfully.</p>
                    <div class="complaint-id" id="modalComplaintId" style="font-weight: bold;">-</div>
                </div>
                <div class="modal-footer border-0 justify-content-center">
                    <button type="button" class="btn btn-outline-primary" onclick="printComplaint()">Print</button>
                    <button type="button" class="btn btn-primary" onclick="newComplaint()">New Complaint</button>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        // Store data from tables
        var allDPMGs = [];
        var allDSDivisions = [];
        var allLocations = [];
        
        try {
            allDPMGs = {!! json_encode($dpmgs ?? []) !!};
            allDSDivisions = {!! json_encode($divsuprtnds ?? []) !!};
            allLocations = {!! json_encode($locations ?? []) !!};
            console.log('Data loaded - DPMGs:', allDPMGs.length, 'Divisions:', allDSDivisions.length, 'Locations:', allLocations.length);
        } catch(e) {
            console.error('Error loading data:', e);
        }
        
        var selectedOfficeType = "";
        var selectedOfficeData = null;
        var userPrivileges = null;
        var controlOfficeData = null;
        var flatpickrInstances = [];
        var currentStep = 1;
        var selectedService = "";
        var selectedCategory = "";
        var formData = {};

        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });
        
        // Services Data
        var servicesData = {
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
        
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, initializing...');
            initializeServiceCards();
            updateProgressBar();
            checkAndHideForSPO();
            
            var confirmCheckbox = document.getElementById('confirmInfo');
            if (confirmCheckbox) {
                confirmCheckbox.addEventListener('change', function() {
                    document.getElementById('submitBtn').disabled = !this.checked;
                });
            }
            
            var categoryModal = document.getElementById('categoryModal');
            if (categoryModal) {
                categoryModal.addEventListener('hidden.bs.modal', function() {
                    if (!selectedCategory && selectedService) {
                        selectedService = "";
                        document.querySelectorAll('.service-card').forEach(function(card) {
                            card.classList.remove('selected');
                        });
                        updateSelectedServiceSummary();
                    }
                });
            }
        });

        function initializeFlatpickr() {
            if (typeof flatpickr !== 'undefined') {
                flatpickrInstances.forEach(function(instance) {
                    if (instance && instance.destroy) instance.destroy();
                });
                flatpickrInstances = [];
                flatpickrInstances = flatpickr('.date-picker', {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                    altInput: true,
                    altFormat: "F j, Y",
                    disableMobile: true
                });
            }
        }

        function updateSelectedServiceSummary() {
            var summary = document.getElementById('selectedServiceInfo');
            if (!summary) return;
            if (!selectedService) {
                summary.innerHTML = 'No service selected yet. Click a card to choose a service and issue type.';
                return;
            }
            summary.innerHTML = 'Selected service: <strong>' + selectedService + '</strong>' + 
                (selectedCategory ? ' | Issue type: <strong>' + selectedCategory + '</strong>' : ' | <em>Click to select issue type</em>');
        }

        function selectService(service, event) {
            selectedService = service;
            selectedCategory = "";
            
            document.querySelectorAll('.service-card').forEach(function(card) {
                card.classList.remove('selected');
            });
            
            if (event && event.currentTarget) {
                event.currentTarget.classList.add('selected');
            }
            
            document.getElementById('modalServiceTitle').textContent = service + ' - Select Issue Type';
            var container = document.getElementById('modalCategoryGrid');
            if (!container) return;
            container.innerHTML = '';
            
            var serviceData = servicesData[service];
            if (!serviceData || !serviceData.categories) {
                console.error('No categories found for service:', service);
                container.innerHTML = '<div class="alert alert-danger">No categories found for this service</div>';
                return;
            }
            
            serviceData.categories.forEach(function(cat) {
                var option = document.createElement('div');
                option.className = 'category-option';
                option.innerHTML = '<h5>' + cat + '</h5><p>Select this issue type</p>';
                option.onclick = (function(category) {
                    return function(e) {
                        e.stopPropagation();
                        selectedCategory = category;
                        updateSelectedServiceSummary();
                        
                        var modal = bootstrap.Modal.getInstance(document.getElementById('categoryModal'));
                        if (modal) modal.hide();
                        
                        setTimeout(function() {
                            document.getElementById('step1').classList.add('completed');
                            document.getElementById('step1').classList.remove('active');
                            document.getElementById('section1').classList.remove('active');
                            
                            currentStep = 2;
                            document.getElementById('step2').classList.add('active');
                            document.getElementById('section2').classList.add('active');
                            updateProgressBar();
                            
                            setTimeout(function() {
                                showMandatoryFields();
                            }, 100);
                        }, 300);
                    };
                })(cat);
                container.appendChild(option);
            });
            
            var modal = new bootstrap.Modal(document.getElementById('categoryModal'));
            modal.show();
        }

        function showMandatoryFields() {
            console.log('showMandatoryFields called with service:', selectedService, 'category:', selectedCategory);
            
            var container = document.getElementById('mandatoryFieldsContainer');
            if (!container) {
                console.error('mandatoryFieldsContainer not found');
                return;
            }
            
            container.innerHTML = '';
            
            if (!selectedService || !selectedCategory) {
                console.log('No service or category selected');
                container.innerHTML = '<div class="alert alert-warning">Please select a service and category first.</div>';
                return;
            }
            
            var serviceInfo = servicesData[selectedService];
            if (!serviceInfo) {
                console.error('Service not found:', selectedService);
                container.innerHTML = '<div class="alert alert-danger">Service data not found. Please go back and select again.</div>';
                return;
            }
            
            var fields = serviceInfo.mandatoryFields ? serviceInfo.mandatoryFields[selectedCategory] : null;
            console.log('Fields found for', selectedCategory, ':', fields);
            
            if (fields && fields.length > 0) {
                var div = document.createElement('div');
                div.className = 'mandatory-fields-section';
                div.innerHTML = '<h4 class="mb-3"><i class="bi bi-card-checklist"></i> Required Information</h4>';
                div.innerHTML += '<p class="text-muted mb-3">Please provide the following details to help us process your complaint faster:</p>';
                
                fields.forEach(function(field, i) {
                    var fieldName = field.toLowerCase();
                    var isDateField = fieldName.includes('date') || field === 'Transaction date' || field === 'Booking Date' || 
                        field === 'Postpone Date' || field === 'Offence date';
                    
                    div.innerHTML += `
                        <div class="field-group mb-3">
                            <label class="fw-bold">${field} <span class="text-danger">*</span></label>
                    `;
                    
                    if (isDateField) {
                        div.innerHTML += `
                            <div class="input-group">
                                <input type="date" class="field-input date-picker" id="field_${i}" name="field_${i}" placeholder="Select ${field.toLowerCase()}" required>
                                <span class="input-group-text bg-transparent" style="cursor: pointer;" onclick="document.getElementById('field_${i}').showPicker()">
                                    <i class="bi bi-calendar3"></i>
                                </span>
                            </div>
                            <small class="text-muted">Select the ${field.toLowerCase()}</small>
                        </div>
                        `;
                    } else {
                        div.innerHTML += `
                            <input type="text" class="field-input" id="field_${i}" name="field_${i}" placeholder="Enter ${field.toLowerCase()}" required>
                            <small class="text-muted">Please enter the ${field.toLowerCase()}</small>
                        </div>
                        `;
                    }
                });
                
                container.appendChild(div);
                
                var dateFields = document.querySelectorAll('#mandatoryFieldsContainer .date-picker');
                dateFields.forEach(function(dateField) {
                    if (!dateField.value) {
                        var today = new Date();
                        var year = today.getFullYear();
                        var month = String(today.getMonth() + 1).padStart(2, '0');
                        var day = String(today.getDate()).padStart(2, '0');
                        dateField.value = `${year}-${month}-${day}`;
                    }
                });
                
                initializeFlatpickr();
                console.log('Mandatory fields displayed successfully');
            } else {
                console.log('No mandatory fields for this category');
                container.innerHTML = '<div class="alert alert-info"><i class="bi bi-info-circle"></i> No additional information required for this issue type. You can proceed to the next step.</div>';
            }
        }

        function checkAndHideForSPO() {
            console.log('=== checkAndHideForSPO START ===');
            
            var userLocationId = document.getElementById('sender_location_id')?.value || '';
            var userLocationName = document.getElementById('sender_location_name')?.value || '';
            
            var userLocationData = allLocations.find(function(loc) { 
                return String(loc.location_id) === String(userLocationId) || loc.name === userLocationName;
            });
            
            var isSPO = false;
            var isMainPO = false;
            
            if (userLocationData) {
                if (userLocationData.control_postoffice_id !== null && userLocationData.control_postoffice_id !== 0) {
                    isSPO = true;
                    console.log('SPO detected - control_postoffice_id:', userLocationData.control_postoffice_id);
                }
                if (String(userLocationData.location_type) === '1' || userLocationData.class === 'Sub') {
                    isSPO = true;
                    console.log('SPO detected by location_type/class');
                }
                if ((userLocationData.control_postoffice_id === null || userLocationData.control_postoffice_id === 0) &&
                    String(userLocationData.location_type) === '0' &&
                    ['Class I', 'Class II', 'Supra'].includes(userLocationData.class)) {
                    isMainPO = true;
                    console.log('Main PO detected');
                }
            }
            
            if (!isSPO && (userLocationName.includes('SPO') || userLocationName.includes('Sub'))) {
                isSPO = true;
                console.log('SPO detected by name pattern');
            }
            
            var itDivisionRadioItem = document.getElementById('itDivisionRadioItem');
            var itDivisionButton = document.getElementById('itDivisionButtonContainer');
            
            if (isSPO) {
                console.log('SPO - HIDING IT Division option');
                if (itDivisionRadioItem) itDivisionRadioItem.style.display = 'none';
                if (itDivisionButton) itDivisionButton.style.display = 'none';
                
                var radioGroup = document.getElementById('officeRadioGroup');
                if (radioGroup) radioGroup.style.display = 'none';
                
                var radioItems = document.querySelectorAll('.office-radio-item');
                radioItems.forEach(function(item) { 
                    if (item.id !== 'itDivisionRadioItem') {
                        item.style.display = 'none';
                    }
                });
                
                findAndDisplayControlOffice(userLocationData);
            } else {
                console.log('Main PO - SHOWING IT Division option');
                if (itDivisionRadioItem) itDivisionRadioItem.style.display = 'flex';
                if (itDivisionButton) itDivisionButton.style.display = 'block';
                
                var radioGroup = document.getElementById('officeRadioGroup');
                if (radioGroup) radioGroup.style.display = 'flex';
                
                var radioItems = document.querySelectorAll('.office-radio-item');
                radioItems.forEach(function(item) { 
                    item.style.display = 'flex';
                });
                
                loadUserPrivileges();
            }
        }
        
        function findAndDisplayControlOffice(userLocationData) {
            fetch('/api/user/allowed-offices', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.type === 'restricted' && data.control_office) {
                    controlOfficeData = {
                        id: data.control_office.id,
                        name: data.control_office.name,
                        type: 'post_office',
                        code: data.control_office.code || '-'
                    };
                    displaySPORestrictedInterface();
                } else {
                    findControlOfficeLocally(userLocationData);
                }
            })
            .catch(function(error) {
                console.error('Error fetching privileges:', error);
                findControlOfficeLocally(userLocationData);
            });
        }
        
        function findControlOfficeLocally(userLocationData) {
            var controlOffice = null;
            if (userLocationData && userLocationData.control_postoffice_id) {
                controlOffice = allLocations.find(function(loc) { 
                    return loc.location_id == userLocationData.control_postoffice_id; 
                });
            }
            if (controlOffice) {
                controlOfficeData = {
                    id: controlOffice.location_id || controlOffice.id,
                    name: controlOffice.name,
                    type: 'post_office',
                    code: controlOffice.shortcode || '-'
                };
                displaySPORestrictedInterface();
            } else {
                var container = document.getElementById('dynamicDropdownContainer');
                container.style.display = 'block';
                var tableContainer = document.getElementById('officeTableContainer');
                tableContainer.innerHTML = '<div class="alert alert-danger">Configuration Error: No control office found.</div>';
            }
        }
        
        function displaySPORestrictedInterface() {
            if (!controlOfficeData) return;
            var radioGroup = document.getElementById('officeRadioGroup');
            if (radioGroup) radioGroup.style.display = 'none';
            var radioItems = document.querySelectorAll('.office-radio-item');
            radioItems.forEach(function(item) { item.style.display = 'none'; });
            var container = document.getElementById('dynamicDropdownContainer');
            container.style.display = 'block';
            var tableContainer = document.getElementById('officeTableContainer');
            tableContainer.innerHTML = '<div class="alert alert-warning"><i class="bi bi-shield-lock"></i> Restricted: You can ONLY send to your control office.</div>' +
                '<table class="office-table"><thead><tr><th>Office Name</th><th>Code</th></tr></thead><tbody>' +
                '<tr onclick="selectControlOffice(\'post_office\', ' + controlOfficeData.id + ', \'' + controlOfficeData.name.replace(/'/g, "\\'") + '\', \'' + controlOfficeData.code + '\')" style="cursor:pointer;background:#e8f5e9;">' +
                '<td><strong>' + controlOfficeData.name + '</strong> <span class="badge bg-danger">Control Office (Only Option)</span></td>' +
                '<td>' + controlOfficeData.code + '</td></tr></tbody></table>';
            setTimeout(function() {
                selectControlOffice('post_office', controlOfficeData.id, controlOfficeData.name, controlOfficeData.code);
            }, 500);
        }
        
        function selectControlOffice(officeType, officeId, officeName, officeCode) {
            selectedOfficeData = { type: officeType, id: officeId, name: officeName, code: officeCode };
            document.getElementById('receiver_office_id').value = officeId;
            document.getElementById('receiver_office_type').value = officeType;
            document.getElementById('receiver_office_name').value = officeName;
            var receiverPreview = document.getElementById('receiverPreview');
            receiverPreview.classList.add('show');
            document.getElementById('previewReceiverType').innerHTML = '<i class="bi bi-shield-lock"></i> Control Office';
            document.getElementById('previewReceiverName').innerHTML = officeName;
            document.getElementById('previewReceiverPath').textContent = 'ID: ' + officeId;
        }
        
        function loadUserPrivileges() {
            fetch('/api/user/allowed-offices', {
                method: 'GET',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json'
                }
            })
            .then(function(response) { return response.json(); })
            .then(function(data) {
                userPrivileges = data;
                var noticeDiv = document.getElementById('privilegeNotice');
                if (data.type === 'restricted') {
                    if (data.control_office) {
                        controlOfficeData = {
                            id: data.control_office.id,
                            name: data.control_office.name,
                            type: 'post_office',
                            code: data.control_office.code || '-'
                        };
                        displaySPORestrictedInterface();
                    }
                } else {
                    var subPostItem = document.getElementById('radio_sub_post');
                    if (subPostItem && subPostItem.parentElement) {
                        subPostItem.parentElement.style.display = 'flex';
                    }
                    noticeDiv.innerHTML = '<div class="full-access-notice"><i class="bi bi-check-circle"></i> <strong>Full Access:</strong> You can send complaints to any office including Sub Post Offices.</div>';
                }
            })
            .catch(function(error) { console.error('Error:', error); });
        }
        
        function loadOfficeDropdown(officeType) {
            var radioGroup = document.getElementById('officeRadioGroup');
            if (radioGroup && radioGroup.style.display === 'none') {
                alert('❌ As a Sub Post Office, you can ONLY send to your control office.');
                return;
            }
            
            selectedOfficeType = officeType;
            var container = document.getElementById('dynamicDropdownContainer');
            container.style.display = 'block';
            
            var offices = [];
            var userLocationId = document.getElementById('sender_location_id')?.value || '';
            var userLocationData = allLocations.find(function(loc) { 
                return String(loc.location_id) === String(userLocationId); 
            });
            
            switch(officeType) {
                case 'dpmg': offices = allDPMGs; break;
                case 'ds': offices = allDSDivisions; break;
                case 'post_office':
                    offices = allLocations.filter(function(loc) { 
                        return String(loc.location_type) === '0' &&
                               ['Class I', 'Class II', 'Supra'].includes(loc.class) &&
                               (loc.control_postoffice_id === null || loc.control_postoffice_id === 0);
                    });
                    break;
                case 'sub_post':
                    if (userLocationData && String(userLocationData.location_type) === '0' &&
                        ['Class I', 'Class II', 'Supra'].includes(userLocationData.class)) {
                        offices = allLocations.filter(function(loc) { 
                            return String(loc.location_type) === '1' &&
                                   loc.class === 'Sub' &&
                                   loc.control_postoffice_id !== null &&
                                   loc.control_postoffice_id !== 0 &&
                                   String(loc.control_postoffice_id) === String(userLocationData.location_id);
                        });
                    } else {
                        offices = allLocations.filter(function(loc) { return String(loc.location_type) === '1' && loc.class === 'Sub'; });
                    }
                    if (offices.length === 0) {
                        document.getElementById('officeTableContainer').innerHTML = 
                            '<div class="alert alert-warning">No Sub Post Offices found under your control.</div>';
                        return;
                    }
                    break;
                default: offices = [];
            }
            renderOfficeTable(offices, officeType);
        }
        
        function renderOfficeTable(offices, officeType) {
            var tableContainer = document.getElementById('officeTableContainer');
            if (!offices || offices.length === 0) {
                tableContainer.innerHTML = '<div class="alert alert-info">No offices found.</div>';
                return;
            }
            
            var tableHTML = '<table class="office-table"><thead><tr>';
            if (officeType === 'sub_post') {
                tableHTML += '<th>Sub Post Office Name</th><th>Code</th><th>Control Office</th>';
            } else if (officeType === 'post_office') {
                tableHTML += '<th>Main Post Office Name</th><th>Code</th>';
            } else {
                tableHTML += '<th>Office Name</th><th>Code</th>';
            }
            tableHTML += '</tr></thead><tbody>';
            
            offices.forEach(function(office) {
                var officeId = office.location_id || office.id;
                var officeName = office.name;
                var officeCode = office.shortcode || '-';
                var escapedName = String(officeName).replace(/'/g, "\\'");
                
                tableHTML += '<tr onclick="selectOffice(this, \'' + officeType + '\', ' + officeId + ', \'' + escapedName + '\', \'' + officeCode + '\')" style="cursor:pointer;">';
                
                if (officeType === 'sub_post') {
                    var controlName = 'N/A';
                    if (office.control_postoffice_id) {
                        var control = allLocations.find(function(l) { return l.location_id == office.control_postoffice_id; });
                        controlName = control ? control.name : 'Unknown';
                    }
                    tableHTML += '<td><i class="bi bi-mailbox"></i> <strong>' + officeName + '</strong><br><small>Sub Post Office</small></td>';
                    tableHTML += '<td>' + officeCode + '</td>';
                    tableHTML += '<td><small>' + controlName + '</small></td>';
                } else {
                    tableHTML += '<td><strong>' + officeName + '</strong></td>';
                    tableHTML += '<td>' + officeCode + '</td>';
                }
                tableHTML += '</tr>';
            });
            tableHTML += '</tbody></table>';
            tableContainer.innerHTML = tableHTML;
        }
        
        function filterOfficeTable() {
            var searchTerm = document.getElementById('officeSearch').value.toLowerCase();
            var rows = document.querySelectorAll('.office-table tbody tr');
            rows.forEach(function(row) {
                row.style.display = row.textContent.toLowerCase().includes(searchTerm) ? '' : 'none';
            });
        }
        
        function selectOffice(row, officeType, officeId, officeName, officeCode) {
            document.querySelectorAll('.office-table tbody tr').forEach(function(r) { r.classList.remove('selected'); });
            if (row) row.classList.add('selected');
            selectedOfficeData = { type: officeType, id: officeId, name: officeName, code: officeCode };
            document.getElementById('receiver_office_id').value = officeId;
            document.getElementById('receiver_office_type').value = officeType;
            document.getElementById('receiver_office_name').value = officeName;
            updateReceiverPreviewFromSelection();
        }
        
        function updateReceiverPreviewFromSelection() {
            if (!selectedOfficeData) return;
            var receiverPreview = document.getElementById('receiverPreview');
            receiverPreview.classList.add('show');
            var typeLabel = { dpmg: "DPMG Office", ds: "DS Division", post_office: "Main Post Office", sub_post: "Sub Post Office" }[selectedOfficeData.type] || "Office";
            document.getElementById('previewReceiverType').innerHTML = '<i class="bi bi-send"></i> ' + typeLabel;
            document.getElementById('previewReceiverName').innerHTML = selectedOfficeData.name;
            document.getElementById('previewReceiverPath').innerHTML = 'Code: ' + selectedOfficeData.code;
        }
        
        function selectITDivision() {
            var radios = document.querySelectorAll('input[name="officeType"]');
            radios.forEach(function(radio) {
                if (radio.id !== 'radio_it_division') {
                    radio.checked = false;
                }
            });
            
            var itRadio = document.getElementById('radio_it_division');
            if (itRadio) itRadio.checked = true;
            
            selectedOfficeData = {
                type: 'it_division',
                id: 'it_division_' + Date.now(),
                name: 'IT Division - Technical Support',
                code: 'IT-DIV'
            };
            
            document.getElementById('receiver_office_id').value = selectedOfficeData.id;
            document.getElementById('receiver_office_type').value = 'it_division';
            document.getElementById('receiver_office_name').value = 'IT Division';
            
            var dynamicContainer = document.getElementById('dynamicDropdownContainer');
            if (dynamicContainer) dynamicContainer.style.display = 'none';
            
            var officeSearch = document.getElementById('officeSearch');
            if (officeSearch) officeSearch.value = '';
            
            var receiverPreview = document.getElementById('receiverPreview');
            receiverPreview.classList.add('show');
            document.getElementById('previewReceiverType').innerHTML = '<i class="bi bi-cpu"></i> IT Division';
            document.getElementById('previewReceiverName').innerHTML = 'IT Division - Technical Support';
            document.getElementById('previewReceiverPath').textContent = 'Complaint will be routed to IT Division for technical resolution';
            
            var btn = document.getElementById('itDivisionBtn');
            if (btn) {
                var originalText = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check-circle"></i> IT Division Selected!';
                setTimeout(function() {
                    btn.innerHTML = originalText;
                }, 1500);
            }
            
            console.log('IT Division selected as receiver');
        }
        
        function initializeServiceCards() {
            var container = document.getElementById('serviceCards');
            if (!container) return;
            container.innerHTML = '';
            var groupedServices = {};
            Object.keys(servicesData).forEach(function(service) {
                var cat = servicesData[service].category || 'Others';
                if (!groupedServices[cat]) groupedServices[cat] = [];
                groupedServices[cat].push({ name: service, info: servicesData[service] });
            });
            Object.keys(groupedServices).sort().forEach(function(category) {
                var header = document.createElement('div');
                header.className = 'category-header';
                header.innerHTML = '<div class="category-title"><i class="bi bi-folder"></i><h3>' + category + '</h3><span class="category-count">' + groupedServices[category].length + ' services</span></div><hr>';
                container.appendChild(header);
                var cardsDiv = document.createElement('div');
                cardsDiv.className = 'category-cards';
                groupedServices[category].forEach(function(item) {
                    var card = document.createElement('div');
                    card.className = 'service-card';
                    card.setAttribute('data-category', category);
                    card.innerHTML = '<div class="service-icon"><i class="bi ' + item.info.icon + '"></i></div><h4>' + item.name + '</h4><p>' + (item.info.description || 'Click to select') + '</p><small>' + category + '</small>';
                    card.onclick = (function(n) { return function(e) { selectService(n, e); }; })(item.name);
                    cardsDiv.appendChild(card);
                });
                container.appendChild(cardsDiv);
            });
            document.getElementById('categoryFilter').value = '';
            updateSelectedServiceSummary();
        }
        
        function nextStep() {
            if (currentStep === 1) {
                if (!selectedService) { alert('Select a service'); return; }
                if (!selectedCategory) { alert('Select a category'); return; }
                document.getElementById('step1').classList.add('completed');
                document.getElementById('step1').classList.remove('active');
                document.getElementById('section1').classList.remove('active');
                currentStep = 2;
                document.getElementById('step2').classList.add('active');
                document.getElementById('section2').classList.add('active');
                updateProgressBar();
                setTimeout(function() { showMandatoryFields(); }, 100);
            } else if (currentStep === 2) {
                if (!selectedOfficeData) { alert('Select a receiver office'); return; }
                var inputs = document.querySelectorAll('#mandatoryFieldsContainer input[required], #mandatoryFieldsContainer .date-picker');
                for (var i = 0; i < inputs.length; i++) {
                    if (!inputs[i].value.trim()) {
                        alert('Please fill in all required fields');
                        inputs[i].focus();
                        return;
                    }
                }
                if (!document.getElementById('description').value.trim()) { alert('Please provide a description'); return; }
                if (!document.getElementById('severity').value) { alert('Please select severity'); return; }
                formData = {
                    category: selectedCategory,
                    description: document.getElementById('description').value,
                    severity: document.getElementById('severity').value,
                    fields: {}
                };
                inputs.forEach(function(input) {
                    var label = input.closest('.field-group')?.querySelector('label')?.textContent.replace(' *', '').trim() || input.id;
                    formData.fields[label] = input.value;
                });
                updateReviewSection();
                document.getElementById('step2').classList.add('completed');
                document.getElementById('step2').classList.remove('active');
                document.getElementById('section2').classList.remove('active');
                currentStep = 3;
                document.getElementById('step3').classList.add('active');
                document.getElementById('section3').classList.add('active');
                updateProgressBar();
            }
        }
        
        function goBack() {
            if (currentStep === 1) return;
            document.getElementById('step' + currentStep).classList.remove('active');
            document.getElementById('section' + currentStep).classList.remove('active');
            currentStep--;
            document.getElementById('step' + currentStep).classList.remove('completed');
            document.getElementById('step' + currentStep).classList.add('active');
            document.getElementById('section' + currentStep).classList.add('active');
            updateProgressBar();
        }
        
        function updateProgressBar() {
            var progress = ((currentStep - 1) / 3) * 100;
            var bar = document.getElementById('progressBar');
            if (bar) bar.style.width = progress + '%';
        }
        
        function updateReviewSection() {
            var container = document.getElementById('reviewContent');
            if (!container) return;
            var formatDate = function(v) { return v && v.match(/^\d{4}-\d{2}-\d{2}$/) ? new Date(v).toLocaleDateString() : v; };
            container.innerHTML = '<div class="review-card"><h4>Routing Information</h4><p><strong>From:</strong> ' + (document.getElementById('sender_location_name')?.value || '{{ $displayOffice }}') + '</p><p><strong>To:</strong> ' + (selectedOfficeData?.name || '-') + '</p></div>' +
                '<div class="review-card"><h4>Service Information</h4><p><strong>Service:</strong> ' + selectedService + '</p><p><strong>Issue:</strong> ' + selectedCategory + '</p><p><strong>Severity:</strong> ' + formData.severity + '</p></div>' +
                '<div class="review-card"><h4>Description</h4><p>' + formData.description + '</p></div>';
            if (Object.keys(formData.fields).length > 0) {
                var fieldsHtml = '<div class="review-card"><h4>Required Information</h4>';
                Object.entries(formData.fields).forEach(function(e) { fieldsHtml += '<p><strong>' + e[0] + ':</strong> ' + formatDate(e[1]) + '</p>'; });
                fieldsHtml += '</div>';
                container.innerHTML += fieldsHtml;
            }
        }
        
        async function submitForm() {
            if (!document.getElementById('confirmInfo').checked) { 
                alert('Please confirm information is correct'); 
                return; 
            }
            
            var submitBtn = document.getElementById('submitBtn');
            var originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Submitting...';
            submitBtn.disabled = true;
            
            var data = {
                service: selectedService,
                category: selectedCategory,
                description: formData.description,
                mandatory_fields: formData.fields,
                severity: document.getElementById('severity').value,
                receiver_office_type: selectedOfficeData?.type,
                receiver_office_id: selectedOfficeData?.id,
                receiver_office_name: selectedOfficeData?.name
            };
            
            console.log('Submitting data:', data);
            
            fetch('/complaints', {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(function(response) {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    return response.json().then(function(err) {
                        console.error('Error response:', err);
                        throw new Error(err.message || 'Server error');
                    });
                }
                return response.json();
            })
            .then(function(d) {
                console.log('Success response:', d);
                if(d.success) {
                    document.getElementById('successComplaintId').textContent = d.complaint_id;
                    document.getElementById('modalComplaintId').textContent = d.complaint_id;
                    document.getElementById('submissionTime').textContent = new Date().toLocaleString();
                    document.getElementById('successReceiver').innerHTML = selectedOfficeData?.name + '<br><small>Routed to this office</small>';
                    document.getElementById('step3').classList.add('completed');
                    document.getElementById('section3').classList.remove('active');
                    currentStep = 4;
                    document.getElementById('step4').classList.add('active');
                    document.getElementById('section4').classList.add('active');
                    updateProgressBar();
                    new bootstrap.Modal(document.getElementById('successModal')).show();
                } else {
                    alert('Error: ' + (d.message || 'Unknown error'));
                }
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            })
            .catch(function(e) { 
                console.error('Fetch error:', e); 
                alert('Error: ' + e.message); 
                submitBtn.innerHTML = originalText; 
                submitBtn.disabled = false; 
            });
        }
        
        function printComplaint() { window.print(); }
        function downloadComplaint() { alert('Download coming soon'); }
        function newComplaint() { window.location.href = '/complaints/create'; }
        function filterCards() {
            var filter = document.getElementById('categoryFilter').value;
            document.querySelectorAll('.service-card').forEach(function(card) {
                card.style.display = (filter === '' || card.getAttribute('data-category') === filter) ? '' : 'none';
            });
        }
    </script>
</body>
</html>