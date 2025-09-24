<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Waumini Link - Dashboard</title>
        <link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('assets/css/datatables.min.css') }}" rel="stylesheet" />
        <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
        <script src="{{ asset('assets/js/fontawesome.min.js') }}" crossorigin="anonymous"></script>
        <!-- SweetAlert2 CDN -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <style>
            .logo-white-section {
                background-color: white !important;
                border-radius: 8px;
                margin: 8px 0;
                padding: 8px 16px !important;
                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                transition: all 0.3s ease;
            }
            .logo-white-section:hover {
                transform: translateY(-1px);
                box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            }
            .navbar-brand .logo {
                transition: all 0.3s ease;
            }
            .navbar-brand .logo:hover {
                transform: scale(1.05);
            }
            .navbar-brand {
                min-height: 60px;
                display: flex !important;
                align-items: center !important;
            }
            .sb-sidenav {
                background-color: #17082d !important;
            }
            .sb-sidenav .nav-link {
                color: white !important;
                transition: all 0.3s ease;
            }
            .sb-sidenav .nav-link:hover {
                background-color: #293846 !important;
                color: white !important;
            }
            .sb-sidenav .sb-sidenav-menu-heading {
                color: rgba(255, 255, 255, 0.6) !important;
            }
            .sb-sidenav .sb-nav-link-icon {
                color: white !important;
            }
            .sb-sidenav .sb-sidenav-collapse-arrow {
                color: white !important;
            }
            .sb-sidenav .sb-sidenav-footer {
                background-color: rgba(255, 255, 255, 0.1) !important;
                color: white !important;
            }
            .card-header {
                color: white !important;
                font-weight: 600;
            }
            .card .small.text-white-50 {
                color: white !important;
                font-weight: 500;
            }
            .table.interactive-table tbody tr {
                transition: background-color 0.2s ease, box-shadow 0.2s ease;
            }
            .table.interactive-table tbody tr:hover {
                background-color: #f8f9ff;
            }
            .table.interactive-table tbody tr td:first-child {
                border-left: 4px solid #5b2a86;
            }
            #memberDetailsModal .modal-dialog { max-width: 700px; }
            #memberDetailsModal .modal-footer {
                background: linear-gradient(135deg, #1f2b6c 0%, #5b2a86 100%);
                border-top: 0;
                color: #ffffff;
            }
            #memberDetailsModal .modal-footer a.emca-link { color: #ffffff; text-decoration: none; }
            #memberDetailsModal .modal-footer a.emca-link:hover { text-decoration: underline; opacity: 0.95; }
            #inlineQrImg { border: 3px solid #5b2a86; border-radius: 8px; padding: 4px; background: #ffffff; }
            #qrSpinner { width: 2.5rem; height: 2.5rem; }
        </style>
    </head>
    <body class="sb-nav-fixed">
        <!-- Header -->
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand ps-3 d-flex align-items-center logo-white-section" href="{{ route('dashboard.secretary') }}">
                <img src="{{ asset('assets/images/waumini_link_logo.png') }}" alt="Waumini Link Logo" class="logo" style="height: 45px; max-width: 200px; object-fit: contain;">
            </a>
            <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle" href="#!"><i class="fas fa-bars"></i></button>
            <div class="navbar-text text-white me-auto ms-3" style="font-size: 1.1rem;">
                <strong>Welcome to Waumini Link</strong>
            </div>
            <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
                <div class="input-group">
                    <input class="form-control" type="text" placeholder="Search for..." aria-label="Search for..." aria-describedby="btnNavbarSearch" />
                    <button class="btn btn-primary" id="btnNavbarSearch" type="button"><i class="fas fa-search"></i></button>
                </div>
            </form>
            <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#!">Settings</a></li>
                        <li><a class="dropdown-item" href="#!">Activity Log</a></li>
                        <li><hr class="dropdown-divider" /></li>
                        <li>
                            <a class="dropdown-item" href="{{ route('logout') }}" 
                               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <!-- Sidebar -->
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <div class="sb-sidenav-menu-heading">Main</div>
                            <a class="nav-link" href="{{ route('dashboard.secretary') }}">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <div class="sb-sidenav-menu-heading">Management</div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseMembers" aria-expanded="false" aria-controls="collapseMembers">
                                <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                                Members
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseMembers" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="{{ route('members.view') }}"><i class="fas fa-list me-2"></i>All Members</a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseEvents" aria-expanded="false" aria-controls="collapseEvents">
                                <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
                                Events & Services
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseEvents" aria-labelledby="headingTwo" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="#"><i class="fas fa-church me-2"></i>Sunday Services</a>
                                    <a class="nav-link" href="#"><i class="fas fa-calendar-plus me-2"></i>Special Events</a>
                                    <a class="nav-link" href="#"><i class="fas fa-birthday-cake me-2"></i>Celebrations</a>
                                </nav>
                            </div>
                            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseFinance" aria-expanded="false" aria-controls="collapseFinance">
                                <div class="sb-nav-link-icon"><i class="fas fa-donate"></i></div>
                                Finance
                                <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                            </a>
                            <div class="collapse" id="collapseFinance" aria-labelledby="headingThree" data-bs-parent="#sidenavAccordion">
                                <nav class="sb-sidenav-menu-nested nav">
                                    <a class="nav-link" href="#"><i class="fas fa-money-bill-wave me-2"></i>Donations</a>
                                    <a class="nav-link" href="#"><i class="fas fa-receipt me-2"></i>Expenses</a>
                                    <a class="nav-link" href="#"><i class="fas fa-chart-pie me-2"></i>Financial Reports</a>
                                </nav>
                            </div>
                            <div class="sb-sidenav-menu-heading">Reports</div>
                            <a class="nav-link" href="#">
                                <div class="sb-nav-link-icon"><i class="fas fa-chart-line"></i></div>
                                Analytics
                            </a>
                            <a class="nav-link" href="#">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                Reports
                            </a>
                            <div class="sb-sidenav-menu-heading">Settings</div>
                            <a class="nav-link" href="#">
                                <div class="sb-nav-link-icon"><i class="fas fa-cog"></i></div>
                                System Settings
                            </a>
                        </div>
                    </div>
                    <div class="sb-sidenav-footer">
                        <div class="small">Logged in as:</div>
                        {{ Auth::user()->name ?? 'User' }}
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <!-- Main section removed -->
                <main class="container-fluid px-4 py-4">
                    <div class="card shadow-sm">
                        <div class="card-header bg-primary d-flex justify-content-between align-items-center">
                            <span><i class="fas fa-user-plus me-2"></i>Add Member <small class="ms-2 text-warning" id="liveMemberId"></small></span>
                            <div>
                                <a href="{{ route('members.add') }}" class="btn btn-sm btn-light me-2"><i class="fas fa-user-plus me-1"></i>Add Member</a>
                                <a href="{{ route('members.view') }}" class="btn btn-sm btn-outline-light"><i class="fas fa-list me-1"></i>All Members</a>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul class="mb-0">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form id="addMemberForm" method="POST" action="{{ route('members.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="border-bottom pb-3 mb-3">
                                    <div class="d-flex align-items-center" id="wizardSteps">
                                        <div class="me-4 wizard-step active" data-step="1">
                                            <div class="badge rounded-pill step-badge bg-primary">1</div>
                                            <small class="ms-2 step-label">Personal Information</small>
                                        </div>
                                        <div class="me-4 wizard-step" data-step="2">
                                            <div class="badge rounded-pill step-badge bg-secondary">2</div>
                                            <small class="ms-2 step-label">Other Information</small>
                                        </div>
                                        <div class="wizard-step" data-step="3">
                                            <div class="badge rounded-pill step-badge bg-secondary">3</div>
                                            <small class="ms-2 step-label">Children & Guardian</small>
                                        </div>
                                    </div>
                                </div>

                                <div id="step1">
                                    <div class="row g-3 mb-3">
                                        <div class="col-md-4">
                                            <label class="form-label">Membership Type</label>
                                        <select name="membership_type" id="membership_type" class="form-select select2" required>
                                                <option value="">Select type</option>
                                                <option value="permanent">Permanent</option>
                                                <option value="temporary">Temporary</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4" id="memberTypeWrapper">
                                            <label class="form-label">Member Type</label>
                                            <select name="member_type" id="member_type" class="form-select select2" required>
                                                <option value="">Select type</option>
                                                <option value="father">Father</option>
                                                <option value="mother">Mother</option>
                                                <option value="independent">Independent Person</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Full Name</label>
                                            <input type="text" class="form-control" name="full_name" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Gender</label>
                                        <select class="form-select select2" name="gender" required>
                                                <option value="">Select</option>
                                                <option value="male">Male</option>
                                                <option value="female">Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Date of Birth</label>
                                            <input type="date" class="form-control" name="date_of_birth" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Education Level</label>
                                        <select class="form-select select2" name="education_level" id="education_level">
                                                <option value="">Select</option>
                                                <option value="none">None</option>
                                                <option value="primary">Primary</option>
                                                <option value="secondary">Secondary</option>
                                                <option value="chuo_cha_kati">Chuo cha Kati</option>
                                                <option value="university">University</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Profession</label>
                                            <select class="form-select select2" name="profession" id="profession">
                                                <option value="">Select</option>
                                                <option value="none">None</option>
                                                <option value="Teacher">Teacher</option>
                                                <option value="Engineer">Engineer</option>
                                                <option value="Doctor">Doctor</option>
                                                <option value="Business">Business</option>
                                                <option value="Farmer">Farmer</option>
                                                <option value="Student">Student</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">NIDA Number</label>
                                            <input type="text" class="form-control" name="nida_number">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-end">
                                        <button type="button" class="btn btn-primary" id="nextStep1">Next <i class="fas fa-arrow-right ms-1"></i></button>
                                    </div>
                                </div>

                                <div id="step2" style="display:none;">
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-4">
                                            <label class="form-label">Phone</label>
                                            <div class="input-group">
                                                <span class="input-group-text" id="basic-addon1" style="background:#fff;">
                                                    <img src="https://flagcdn.com/w20/tz.png" alt="TZ" width="20" height="15" class="me-2">+255
                                                </span>
                                                <input type="text" class="form-control" name="phone_number" id="phone_number" placeholder="7XXXXXXXX" required>
                                            </div>
                                            <small class="text-muted">Format: +255 7XXXXXXXX (9 digits)</small>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">Email (optional)</label>
                                            <input type="email" class="form-control" name="email">
                                        </div>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-3">
                                            <label class="form-label">Region</label>
                                            <select class="form-select select2" id="region" name="region"></select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">District</label>
                                            <select class="form-select select2" id="district" name="district"></select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Ward</label>
                                            <select class="form-select select2" id="ward" name="ward"></select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Street</label>
                                            <input type="text" class="form-control" name="street">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Address</label>
                                            <textarea class="form-control" rows="2" name="address"></textarea>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Tribe</label>
                                            <select class="form-select select2" id="tribe" name="tribe"></select>
                                        </div>
                                        <div class="col-md-3" id="otherTribeWrapper" style="display:none;">
                                            <label class="form-label">Other Tribe</label>
                                            <input type="text" class="form-control" name="other_tribe" id="other_tribe" placeholder="Please specify">
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-secondary" id="prevStep2"><i class="fas fa-arrow-left me-1"></i>Back</button>
                                        <button type="button" class="btn btn-primary" id="nextStep2">Next <i class="fas fa-arrow-right ms-1"></i></button>
                                    </div>
                                </div>

                                <div id="step3" style="display:none;">
                                    <div id="guardianSection" class="border rounded p-3 mb-4" style="display:none;">
                                        <h6 class="mb-3"><i class="fas fa-user-shield me-2"></i>Guardian / Responsible Person</h6>
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label">Guardian Name</label>
                                                <input type="text" class="form-control" name="guardian_name" id="guardian_name">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Guardian Phone</label>
                                                <input type="text" class="form-control" name="guardian_phone" id="guardian_phone">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Relationship</label>
                                                <select class="form-select" name="guardian_relationship" id="guardian_relationship">
                                                    <option value="">Select</option>
                                                    <option value="Parent">Parent</option>
                                                    <option value="Relative">Relative</option>
                                                    <option value="Neighbor">Neighbor</option>
                                                    <option value="Friend">Friend</option>
                                                    <option value="Other">Other</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div id="childrenSection" class="border rounded p-3 mb-4" style="display:none;">
                                        <div class="d-flex align-items-center justify-content-between mb-2">
                                            <h6 class="mb-0"><i class="fas fa-children me-2"></i>Children</h6>
                                            <small class="text-muted">Max: 4 | Under {{ config('membership.child_max_age', 18) }} years</small>
                                        </div>
                                        <div class="row g-3 mb-2">
                                            <div class="col-md-3">
                                                <label class="form-label">Number of Children</label>
                                        <select class="form-select select2" id="children_count" name="children_count">
                                                    <option value="0" selected>0</option>
                                                    <option value="1">1</option>
                                                    <option value="2">2</option>
                                                    <option value="3">3</option>
                                                    <option value="4">4</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div id="childrenContainer"></div>
                                    </div>

                                    <div class="d-flex justify-content-between">
                                        <button type="button" class="btn btn-secondary" id="prevStep3"><i class="fas fa-arrow-left me-1"></i>Back</button>
                                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Save Member</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </main>
                <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                <script>
                    (function(){
                        const membershipTypeEl = document.getElementById('membership_type');
                        const memberTypeWrapper = document.getElementById('memberTypeWrapper');
                        const memberTypeEl = document.getElementById('member_type');

                        const childrenSection = document.getElementById('childrenSection');
                        const childrenCountEl = document.getElementById('children_count');
                        const childrenContainer = document.getElementById('childrenContainer');
                        const guardianSection = document.getElementById('guardianSection');

                        // Cascading dropdowns: region -> district -> ward
                        const regionEl = document.getElementById('region');
                        const districtEl = document.getElementById('district');
                        const wardEl = document.getElementById('ward');
                        fetch('{{ asset('data/locations.json') }}').then(r=>r.json()).then(data=>{
                            const regions = data.regions || [];
                            regionEl.innerHTML = '<option value="">Select</option>' + regions.map(r=>`<option value="${r.name}">${r.name}</option>`).join('');
                            regionEl.addEventListener('change', function(){
                                const selected = regions.find(x=>x.name===this.value);
                                const districts = selected? selected.districts: [];
                                districtEl.innerHTML = '<option value="">Select</option>' + districts.map(d=>`<option value="${d.name}">${d.name}</option>`).join('');
                                wardEl.innerHTML = '<option value="">Select</option>';
                                districtEl.dispatchEvent(new Event('change'));
                            });
                            districtEl.addEventListener('change', function(){
                                const selectedRegion = regions.find(x=>x.name===regionEl.value);
                                const districts = selectedRegion? selectedRegion.districts: [];
                                const selectedDistrict = districts.find(x=>x.name===this.value);
                                const wards = selectedDistrict? selectedDistrict.wards: [];
                                wardEl.innerHTML = '<option value="">Select</option>' + wards.map(w=>`<option value="${w}">${w}</option>`).join('');
                                // refresh select2
                                $(wardEl).trigger('change.select2');
                            });
                            $('.select2').select2({ width: '100%' });
                            $(regionEl).on('change', ()=> $(districtEl).trigger('change.select2'));
                        });

                        // Tribes dataset with "Other" support
                        const tribeEl = document.getElementById('tribe');
                        const otherTribeWrapper = document.getElementById('otherTribeWrapper');
                        fetch('{{ asset('data/tribes.json') }}').then(r=>r.json()).then(data=>{
                            const tribes = data.tribes || [];
                            tribeEl.innerHTML = '<option value="">Select</option>' + tribes.map(t=>`<option value="${t}">${t}</option>`).join('');
                            tribeEl.addEventListener('change', function(){
                                if(this.value === 'Other'){
                                    otherTribeWrapper.style.display = '';
                                } else {
                                    otherTribeWrapper.style.display = 'none';
                                }
                            });
                            $('.select2').select2({ width: '100%' });
                        });

                        const step1 = document.getElementById('step1');
                        const step2 = document.getElementById('step2');
                        const step3 = document.getElementById('step3');
                        function setStepActive(step){
                            document.querySelectorAll('#wizardSteps .wizard-step').forEach(s=>{
                                const isActive = parseInt(s.getAttribute('data-step')) === step;
                                const badge = s.querySelector('.step-badge');
                                s.classList.toggle('active', isActive);
                                if(badge){
                                    badge.classList.remove('bg-secondary','bg-primary');
                                    badge.classList.add(isActive? 'bg-primary':'bg-secondary');
                                }
                            });
                        }

                        document.getElementById('nextStep1').addEventListener('click', function(){
                            if(!validateStep(1)) { Swal.fire('Validation', 'Please complete required fields in Step 1.', 'warning'); return; }
                            Swal.fire({ title: 'Great!', text: 'Moving to Other Information', icon: 'success', timer: 800, showConfirmButton: false });
                            step1.style.display='none'; step2.style.display=''; setStepActive(2);
                        });
                        document.getElementById('nextStep2').addEventListener('click', function(){
                            if(!validateStep(2)) { Swal.fire('Validation', 'Please complete required fields in Step 2.', 'warning'); return; }
                            Swal.fire({ title: 'Almost there!', text: 'Moving to Children & Guardian', icon: 'success', timer: 800, showConfirmButton: false });
                            step2.style.display='none'; step3.style.display=''; setStepActive(3);
                        });
                        document.getElementById('prevStep2').addEventListener('click', function(){ step2.style.display='none'; step1.style.display=''; setStepActive(1); });
                        document.getElementById('prevStep3').addEventListener('click', function(){ step3.style.display='none'; step2.style.display=''; setStepActive(2); });

                        function renderChildren(count){
                            childrenContainer.innerHTML = '';
                            const max = Math.min(parseInt(count || 0, 10), 4);
                            for(let i=0;i<max;i++){
                                const idx = i;
                                const row = document.createElement('div');
                                row.className = 'row g-3 mb-2';
                                row.innerHTML = `
                                    <div class="col-md-5">
                                        <label class="form-label">Child ${idx+1} Full Name</label>
                                        <input type="text" class="form-control child-fullname" name="children[${idx}][full_name]" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Gender</label>
                                        <select class="form-select child-gender" name="children[${idx}][gender]" required>
                                            <option value="">Select</option>
                                            <option value="male">Male</option>
                                            <option value="female">Female</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control child-dob" name="children[${idx}][date_of_birth]" required>
                                    </div>
                                `;
                                childrenContainer.appendChild(row);
                            }
                            // attach realtime validation for children
                            childrenContainer.querySelectorAll('.child-fullname').forEach(el=>{ el.addEventListener('input', ()=> markValid(el, !!el.value.trim())); });
                            childrenContainer.querySelectorAll('.child-gender').forEach(el=>{ el.addEventListener('change', ()=> markValid(el, !!el.value)); });
                            childrenContainer.querySelectorAll('.child-dob').forEach(el=>{ el.addEventListener('change', ()=> { const d=new Date(el.value); markValid(el, !!el.value && d<new Date()); }); });
                        }

                        function updateVisibility(){
                            const membership = membershipTypeEl.value;
                            const type = memberTypeEl.value;

                            // Hide member type if temporary
                            if(membership === 'temporary'){
                                memberTypeWrapper.style.display = 'none';
                                memberTypeEl.value = '';
                            } else {
                                memberTypeWrapper.style.display = '';
                            }

                            // Children visible for permanent father/mother and independent persons
                            if(membership === 'permanent'){
                                if(type === 'father' || type === 'mother' || type === 'independent'){
                                    childrenSection.style.display = '';
                                } else {
                                    childrenSection.style.display = 'none';
                                    renderChildren(0);
                                }
                            } else {
                                // Temporary: no children, show guardian
                                childrenSection.style.display = 'none';
                                renderChildren(0);
                            }

                            // Guardian only for temporary
                            if(membership === 'temporary'){
                                guardianSection.style.display = '';
                            } else {
                                guardianSection.style.display = 'none';
                            }
                        }

                        membershipTypeEl.addEventListener('change', updateVisibility);
                        memberTypeEl.addEventListener('change', updateVisibility);
                        childrenCountEl.addEventListener('change', function(e){ renderChildren(e.target.value); });

                        // Live member ID display when typing name
                        const liveIdEl = document.getElementById('liveMemberId');
                        const nameEl = document.querySelector('input[name="full_name"]');
                        let cachedId = '';
                        function refreshMemberId(){
                            if(!nameEl.value.trim()) { liveIdEl.textContent = ''; return; }
                            if(cachedId) { liveIdEl.textContent = '('+cachedId+')'; return; }
                            fetch('{{ route('members.next_id') }}').then(r=>r.json()).then(j=>{ cachedId = j.next_id; liveIdEl.textContent = '('+cachedId+')'; });
                        }
                        nameEl.addEventListener('input', refreshMemberId);

                        // Real-time validation
                        const emailInput = document.querySelector('input[name="email"]');
                        const phoneLocalInput = document.getElementById('phone_number');
                        const dobInput = document.querySelector('input[name="date_of_birth"]');
                        function markValid(el, valid){
                            el.classList.remove('is-invalid');
                            el.classList.remove('is-valid');
                            el.classList.add(valid? 'is-valid':'is-invalid');
                        }
                        function validateEmail(){ const v=emailInput.value.trim(); if(!v) return true; const ok=/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); markValid(emailInput, ok); return ok; }
                        function validatePhone(){ const v=phoneLocalInput.value.replace(/\s+/g,''); const ok=/^[67][0-9]{8}$/.test(v); markValid(phoneLocalInput, ok); return ok; }
                        function validateDob(){ const v=dobInput.value; if(!v) return false; const d=new Date(v); const ok=d<new Date(); markValid(dobInput, ok); return ok; }
                        emailInput.addEventListener('input', validateEmail);
                        phoneLocalInput.addEventListener('input', validatePhone);
                        dobInput.addEventListener('change', validateDob);

                        function validateStep(step){
                            if(step===1){
                                const req = ['membership_type','member_type','full_name','gender','date_of_birth','education_level','profession'];
                                let ok=true; req.forEach(n=>{ const el=document.getElementsByName(n)[0]; if(el && (el.offsetParent!==null)) { const v=el.value.trim(); const pass=!!v; markValid(el, pass); ok = ok && pass; }});
                                ok = ok && validateDob();
                                return ok;
                            }
                            if(step===2){
                                let ok = validatePhone() & validateEmail();
                                return !!ok;
                            }
                            if(step===3){
                                // children required when count > 0
                                let ok = true;
                                const count = parseInt(childrenCountEl.value||'0',10);
                                if(count>0){
                                    childrenContainer.querySelectorAll('.child-fullname').forEach(el=>{ const pass=!!el.value.trim(); markValid(el, pass); ok = ok && pass; });
                                    childrenContainer.querySelectorAll('.child-gender').forEach(el=>{ const pass=!!el.value; markValid(el, pass); ok = ok && pass; });
                                    childrenContainer.querySelectorAll('.child-dob').forEach(el=>{ const d=new Date(el.value); const pass=!!el.value && d<new Date(); markValid(el, pass); ok = ok && pass; });
                                }
                                return ok;
                            }
                            return true;
                        }

                        updateVisibility();

                        // On submit, place +255 prefix into value
                        document.getElementById('addMemberForm').addEventListener('submit', function(){
                            if(!validateStep(1) || !validateStep(2) || !validateStep(3)){
                                Swal.fire('Validation', 'Please correct the highlighted fields.', 'error');
                                event.preventDefault();
                                return false;
                            }
                            const v = phoneLocalInput.value.replace(/\s+/g,'');
                            if(v && /^[67][0-9]{8}$/.test(v)){
                                phoneLocalInput.value = '+255' + v;
                            }
                        });

                        // realtime validation for text/select inputs in steps 1 & 2
                        const fullNameEl = document.getElementsByName('full_name')[0];
                        fullNameEl.addEventListener('input', ()=> markValid(fullNameEl, fullNameEl.value.trim().length>=2));
                        document.getElementsByName('gender')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));
                        document.getElementsByName('membership_type')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));
                        document.getElementsByName('member_type')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value || document.getElementsByName('membership_type')[0].value==='temporary'));
                        document.getElementsByName('education_level')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));
                        document.getElementsByName('profession')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));
                        document.getElementsByName('region')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));
                        document.getElementsByName('district')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));
                        document.getElementsByName('ward')[0].addEventListener('change', (e)=> markValid(e.target, !!e.target.value));

                        // Initialize Select2 on static selects too
                        $('.select2').select2({ width: '100%' });
                    })();
                </script>
                <footer class="bg-dark text-light py-4 mt-auto">
                  <div class="container px-4">
                    <div class="row align-items-center">
                      <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                        <small>&copy; <span id="year"></span> Waumini Link — Version 1.0</small>
                      </div>
                      <div class="col-md-6 text-center text-md-end">
                        <small>
                          Powered by 
                          <a href="https://emca.tech/#" class="text-decoration-none text-info fw-semibold">
                            EmCa Technologies
                          </a>
                        </small>
                      </div>
                    </div>
                  </div>
                </footer>
            </div>
        </div>
        <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}" crossorigin="anonymous"></script>
        <script src="{{ asset('js/scripts.js') }}"></script>
        <script>
            document.getElementById('year').textContent = new Date().getFullYear();
        </script>
    </body>
</html>