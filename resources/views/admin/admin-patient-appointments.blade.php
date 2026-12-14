<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Appointments - Admin | LLCC3rd Healthcare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: #f8fafc; color: #333; line-height: 1.6; }
        .dashboard-container { display: flex; min-height: 100vh; }
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar-header { padding: 30px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .logo { display: flex; align-items: center; gap: 15px; }
        .logo-icon {
            width: 50px; height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 24px;
        }
        .logo-text { font-size: 20px; font-weight: 700; }
        .sidebar-nav { padding: 20px 0; }
        .nav-item {
            display: flex; align-items: center; justify-content: space-between;
            padding: 15px 20px; color: white; text-decoration: none;
            transition: all 0.3s ease; cursor: pointer;
            border-left: 3px solid transparent;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255, 255, 255, 0.1); border-left-color: #fff;
        }
        .nav-item i:first-child { margin-right: 15px; width: 20px; text-align: center; }
        .sidebar-footer { padding: 20px; text-align: center; border-top: 1px solid rgba(255, 255, 255, 0.1); margin-top: auto; }
        .main-content { flex: 1; margin-left: 280px; transition: margin-left 0.3s ease; min-width: 0; }
        .top-header {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header-left { display: flex; align-items: center; gap: 20px; }
        .menu-toggle { display: none; background: none; border: none; font-size: 20px; cursor: pointer; color: #333; padding: 8px; }
        .top-header h1 { font-size: 24px; font-weight: 600; color: #333; }
        .dashboard-content { padding: 30px; }
        .page-header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }
        .page-title { font-size: 28px; font-weight: 700; color: #333; margin-bottom: 10px; }
        .page-subtitle { color: #666; font-size: 16px; }
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 25px;
        }
        .filter-form { display: flex; gap: 15px; align-items: flex-end; flex-wrap: wrap; }
        .form-group { display: flex; flex-direction: column; gap: 6px; }
        .form-group label { font-weight: 500; color: #333; font-size: 14px; }
        .form-group input {
            padding: 10px 14px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;
            min-width: 220px;
        }
        .filter-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white; padding: 10px 22px; border: none; border-radius: 8px;
            cursor: pointer; font-weight: 500; transition: all 0.3s ease;
        }
        .filter-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(102, 126, 234, 0.35); }
        .patient-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
            overflow: hidden;
            border: 1px solid #e8eaed;
        }
        .patient-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 22px 28px;
            display: flex;
            align-items: center;
            gap: 22px;
            flex-wrap: wrap;
        }
        .patient-avatar {
            width: 70px; height: 70px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 26px; font-weight: 600;
            overflow: hidden;
            flex-shrink: 0;
        }
        .patient-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .patient-profile-info { flex: 1; min-width: 200px; }
        .patient-profile-info h3 { font-size: 20px; font-weight: 600; margin-bottom: 6px; }
        .patient-profile-info p { font-size: 14px; opacity: 0.95; margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
        .patient-profile-info p i { width: 18px; }
        .patient-stats {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        .patient-stat-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
        }
        .patient-download-btns {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .btn-download-csv,
        .btn-download-zip {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }
        .btn-download-csv {
            background: rgba(255, 255, 255, 0.95);
            color: #667eea;
        }
        .btn-download-csv:hover { background: #fff; color: #5a6fd6; transform: translateY(-1px); }
        .btn-download-zip {
            background: rgba(255, 255, 255, 0.95);
            color: #28a745;
        }
        .btn-download-zip:hover { background: #fff; color: #218838; transform: translateY(-1px); }
        .patient-card-body { padding: 0; }
        .appointment-history-section {
            padding: 20px 28px 28px;
        }
        .appointment-history-section h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .appointment-history-section h4 i { color: #667eea; }
        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }
        .appointments-table th,
        .appointments-table td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #e8eaed;
        }
        .appointments-table th {
            background: #f8f9fa;
            font-weight: 600;
            color: #333;
        }
        .appointments-table tr:hover { background: #f8f9ff; }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pending { background: rgba(255, 193, 7, 0.2); color: #b8860b; }
        .status-confirmed { background: rgba(40, 167, 69, 0.2); color: #1e7e34; }
        .status-completed { background: rgba(23, 162, 184, 0.2); color: #138496; }
        .status-cancelled { background: rgba(220, 53, 69, 0.2); color: #bd2130; }
        .status-no-show { background: rgba(108, 117, 125, 0.2); color: #495057; }
        .status-rescheduled { background: rgba(255, 152, 0, 0.2); color: #e65100; }
        .no-appointments {
            padding: 30px;
            text-align: center;
            color: #666;
            background: #f8f9fa;
            border-radius: 10px;
        }
        .no-appointments i { font-size: 40px; color: #adb5bd; margin-bottom: 12px; }
        .no-patients {
            text-align: center;
            padding: 50px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        .no-patients i { font-size: 64px; color: #667eea; opacity: 0.4; margin-bottom: 20px; }
        .no-patients h3 { font-size: 22px; color: #333; margin-bottom: 10px; }
        .no-patients p { color: #666; }
        .appointment-detail-card {
            background: #f8f9ff;
            border: 1px solid #e8eaed;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 16px;
        }
        .appointment-detail-card:last-child { margin-bottom: 0; }
        .appointment-detail-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px 20px;
            margin-bottom: 14px;
            padding-bottom: 12px;
            border-bottom: 1px solid #e8eaed;
        }
        .appointment-detail-header .status-badge { margin-left: auto; }
        .appointment-detail-meta { font-size: 14px; color: #555; }
        .appointment-detail-meta strong { color: #333; }
        .appointment-notes-block {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px dashed #e8eaed;
        }
        .appointment-notes-block h5 {
            font-size: 13px;
            color: #667eea;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .appointment-notes-block p {
            font-size: 14px;
            color: #333;
            white-space: pre-wrap;
            margin-bottom: 12px;
            padding: 10px 12px;
            background: #fff;
            border-radius: 8px;
            border: 1px solid #e8eaed;
        }
        .appointment-notes-block p:last-child { margin-bottom: 0; }
        .appointment-docs-block {
            margin-top: 14px;
            padding-top: 14px;
            border-top: 1px dashed #e8eaed;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        .appointment-doc-item {
            flex: 1;
            min-width: 200px;
            background: #fff;
            border: 1px solid #e8eaed;
            border-radius: 10px;
            padding: 14px;
        }
        .appointment-doc-item h5 {
            font-size: 13px;
            color: #333;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .doc-preview-img {
            max-width: 100%;
            max-height: 220px;
            border-radius: 8px;
            border: 1px solid #e8eaed;
            cursor: pointer;
            display: block;
            margin-bottom: 10px;
            object-fit: contain;
            background: #f8f9fa;
        }
        .doc-preview-img:hover { opacity: 0.9; }
        .doc-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .doc-link:hover { background: #5a6fd6; color: white; }
        .doc-link.secondary { background: #6c757d; }
        .doc-link.secondary:hover { background: #5a6268; color: white; }
        .doc-missing { font-size: 13px; color: #999; font-style: italic; }
        .btn-toggle-notes-docs {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            margin-top: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .btn-toggle-notes-docs:hover { opacity: 0.95; transform: translateY(-1px); }
        .appointment-notes-docs-wrap { margin-top: 12px; }
        .appointment-notes-docs-wrap.is-hidden { display: none; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.sidebar-open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .patient-card-header { flex-direction: column; align-items: flex-start; }
            .appointments-table { display: block; }
            .appointments-table thead { display: none; }
            .appointments-table tr { display: block; margin-bottom: 15px; border: 1px solid #e8eaed; border-radius: 10px; overflow: hidden; }
            .appointments-table td { display: block; padding: 10px 14px; border-bottom: 1px solid #eee; }
            .appointments-table td:before { content: attr(data-label); font-weight: 600; color: #555; margin-right: 8px; }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        @includeIf('admin.sidebar-admin')
        <div class="main-content">
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><i class="fas fa-users"></i> Patient Appointments</h1>
                </div>
            </header>
            <div class="dashboard-content">
                <div class="page-header">
                    <h2 class="page-title">Patients &amp; Appointment History</h2>
                    <p class="page-subtitle">View all patients with their profile and full appointment history.</p>
                </div>

                <div class="filter-section">
                    <form class="filter-form" method="GET" action="{{ route('admin.admin-patient-appointments') }}">
                        <div class="form-group">
                            <label for="search">Search by name or email</label>
                            <input type="text" id="search" name="search" value="{{ $search }}"
                                   placeholder="Patient name or email...">
                        </div>
                        <button type="submit" class="filter-btn">
                            <i class="fas fa-search"></i> Search
                        </button>
                        @if ($search !== '')
                            <a href="{{ route('admin.admin-patient-appointments') }}" class="filter-btn" style="background: #6c757d; text-decoration: none;">
                                <i class="fas fa-times"></i> Clear
                            </a>
                        @endif
                    </form>
                </div>

                @if ($patients->isEmpty())
                    <div class="no-patients">
                        <i class="fas fa-user-slash"></i>
                        <h3>No Patients Found</h3>
                        <p>{{ $search !== '' ? 'Try a different search term.' : 'No patients are registered yet.' }}</p>
                    </div>
                @else
                    @foreach ($patients as $p)
                        @php
                            $patientId = $p->id;
                            $appointments = $appointmentsByPatient->get($patientId, collect());
                            $fullName = trim($p->first_name . ' ' . ($p->middle_name ?? '') . ' ' . $p->last_name);
                            $initials = strtoupper(substr($p->first_name, 0, 1) . substr($p->last_name, 0, 1));
                            $profilePath = $p->profile_picture ? public_path('uploads/profile_pictures/' . $p->profile_picture) : null;
                            $profileUrl = $p->profile_picture ? asset('uploads/profile_pictures/' . $p->profile_picture) : null;
                        @endphp
                        <div class="patient-card">
                            <div class="patient-card-header">
                                <div class="patient-avatar">
                                    @if ($profilePath && file_exists($profilePath))
                                        <img src="{{ $profileUrl }}" alt="">
                                    @else
                                        {{ $initials }}
                                    @endif
                                </div>
                                <div class="patient-profile-info">
                                    <h3>{{ $fullName }}</h3>
                                    <p><i class="fas fa-envelope"></i> {{ $p->email }}</p>
                                    <p><i class="fas fa-venus-mars"></i> {{ $p->gender }}</p>
                                    <p><i class="fas fa-birthday-cake"></i> {{ $p->birthdate ? \Carbon\Carbon::parse($p->birthdate)->format('F j, Y') : '' }}</p>
                                    <p><i class="fas fa-calendar-plus"></i> Member since {{ $p->created_at ? \Carbon\Carbon::parse($p->created_at)->format('M j, Y') : '' }}</p>
                                </div>
                                <div class="patient-stats">
                                    <span class="patient-stat-badge">
                                        <i class="fas fa-calendar-check"></i> {{ $appointments->count() }} appointment(s)
                                    </span>
                                    <div class="patient-download-btns">
                                        <a href="{{ url('/admin-download-patient-export.php') }}?patient_id={{ (int) $patientId }}&amp;type=csv" class="btn-download-csv" title="Download patient data as CSV">
                                            <i class="fas fa-file-csv"></i> Download CSV
                                        </a>
                                        <a href="{{ url('/admin-download-patient-export.php') }}?patient_id={{ (int) $patientId }}&amp;type=zip" class="btn-download-zip" title="Download CSV plus medical record and prescription files">
                                            <i class="fas fa-file-archive"></i> Download full (ZIP)
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="patient-card-body">
                                <div class="appointment-history-section">
                                    <h4><i class="fas fa-history"></i> Appointment History</h4>
                                    @if ($appointments->isEmpty())
                                        <div class="no-appointments">
                                            <i class="fas fa-calendar-times"></i>
                                            <p>No appointments yet.</p>
                                        </div>
                                    @else
                                        @foreach ($appointments as $apt)
                                            @php
                                                $showNotesBlock = !empty($apt->notes ?? null)
                                                    || ($hasDiagnostics && !empty($apt->diagnostics ?? null))
                                                    || ($hasTreatment && !empty($apt->treatment ?? null));
                                                $hasDocsBlock = $hasMedicalRecord || $hasMedicalPrescription;
                                                $hasNotesOrDocs = $showNotesBlock || $hasDocsBlock;
                                                $statusClasses = [
                                                    'pending' => 'status-pending',
                                                    'confirmed' => 'status-confirmed',
                                                    'completed' => 'status-completed',
                                                    'cancelled' => 'status-cancelled',
                                                    'no_show' => 'status-no-show',
                                                    'rescheduled' => 'status-rescheduled',
                                                    'reschedule_pending' => 'status-pending',
                                                ];
                                                $statusClass = $statusClasses[$apt->status] ?? 'status-pending';
                                                $recordName = $apt->medical_record ?? null;
                                                $prescriptionName = $apt->medical_prescription ?? null;
                                                $recordPath = $recordName ? public_path('uploads/appointment_documents/' . $recordName) : null;
                                                $prescriptionPath = $prescriptionName ? public_path('uploads/appointment_documents/' . $prescriptionName) : null;
                                                $recordUrl = $recordName ? asset('uploads/appointment_documents/' . $recordName) : null;
                                                $prescriptionUrl = $prescriptionName ? asset('uploads/appointment_documents/' . $prescriptionName) : null;
                                                $imageExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                                                $recordIsImage = $recordName && in_array(strtolower(pathinfo($recordName, PATHINFO_EXTENSION)), $imageExtensions);
                                                $prescriptionIsImage = $prescriptionName && in_array(strtolower(pathinfo($prescriptionName, PATHINFO_EXTENSION)), $imageExtensions);
                                            @endphp
                                            <div class="appointment-detail-card">
                                                <div class="appointment-detail-header">
                                                    <span class="appointment-detail-meta"><i class="fas fa-calendar"></i> <strong>{{ \Carbon\Carbon::parse($apt->appointment_date)->format('M j, Y') }}</strong></span>
                                                    <span class="appointment-detail-meta"><i class="fas fa-clock"></i> {{ \Carbon\Carbon::parse($apt->appointment_time)->format('g:i A') }}</span>
                                                    <span class="appointment-detail-meta"><i class="fas fa-stethoscope"></i> {{ ucwords(str_replace('_', ' ', $apt->appointment_type)) }}</span>
                                                    <span class="appointment-detail-meta"><i class="fas fa-user-md"></i> Dr. {{ $apt->doctor_first_name }} {{ $apt->doctor_last_name }}
                                                        @if (!empty($apt->doctor_category)) ({{ $apt->doctor_category }}) @endif
                                                    </span>
                                                    <span class="status-badge {{ $statusClass }}">
                                                        {{ ucfirst(str_replace('_', ' ', $apt->status)) }}
                                                    </span>
                                                </div>
                                                @if (!empty($apt->reason))
                                                    <p class="appointment-detail-meta"><strong>Reason:</strong> {{ $apt->reason }}</p>
                                                @endif
                                                @if (!empty($apt->symptoms))
                                                    <p class="appointment-detail-meta"><strong>Symptoms:</strong> {{ $apt->symptoms }}</p>
                                                @endif

                                                @if ($hasNotesOrDocs)
                                                    <button type="button" class="btn-toggle-notes-docs" aria-expanded="false">
                                                        <i class="fas fa-eye"></i> <span class="btn-toggle-text">View notes &amp; documents</span>
                                                    </button>
                                                    <div class="appointment-notes-docs-wrap is-hidden">
                                                        @if ($showNotesBlock)
                                                            <div class="appointment-notes-block">
                                                                @if (!empty($apt->notes ?? null))
                                                                    <h5><i class="fas fa-sticky-note"></i> Notes</h5>
                                                                    <p>{!! nl2br(e($apt->notes)) !!}</p>
                                                                @endif
                                                                @if ($hasDiagnostics && !empty($apt->diagnostics ?? null))
                                                                    <h5><i class="fas fa-diagnoses"></i> Diagnostics</h5>
                                                                    <p>{!! nl2br(e($apt->diagnostics)) !!}</p>
                                                                @endif
                                                                @if ($hasTreatment && !empty($apt->treatment ?? null))
                                                                    <h5><i class="fas fa-pills"></i> Treatment</h5>
                                                                    <p>{!! nl2br(e($apt->treatment)) !!}</p>
                                                                @endif
                                                            </div>
                                                        @endif

                                                        @if ($hasDocsBlock)
                                                            <div class="appointment-docs-block">
                                                                @if ($hasMedicalRecord)
                                                                    <div class="appointment-doc-item">
                                                                        <h5><i class="fas fa-file-medical"></i> Medical Record</h5>
                                                                        @if (!empty($recordName))
                                                                            @if ($recordPath && file_exists($recordPath) && $recordIsImage)
                                                                                <img src="{{ $recordUrl }}" alt="Medical Record" class="doc-preview-img" onclick="window.open(this.src, '_blank')">
                                                                                <a href="{{ $recordUrl }}" target="_blank" class="doc-link"><i class="fas fa-external-link-alt"></i> Open</a>
                                                                            @elseif ($recordPath && file_exists($recordPath))
                                                                                <a href="{{ $recordUrl }}" target="_blank" class="doc-link"><i class="fas fa-download"></i> Download Medical Record</a>
                                                                            @else
                                                                                <span class="doc-missing">File not found</span>
                                                                            @endif
                                                                        @else
                                                                            <span class="doc-missing">No medical record uploaded</span>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                                @if ($hasMedicalPrescription)
                                                                    <div class="appointment-doc-item">
                                                                        <h5><i class="fas fa-prescription"></i> Medical Prescription</h5>
                                                                        @if (!empty($prescriptionName))
                                                                            @if ($prescriptionPath && file_exists($prescriptionPath) && $prescriptionIsImage)
                                                                                <img src="{{ $prescriptionUrl }}" alt="Prescription" class="doc-preview-img" onclick="window.open(this.src, '_blank')">
                                                                                <a href="{{ $prescriptionUrl }}" target="_blank" class="doc-link"><i class="fas fa-external-link-alt"></i> Open</a>
                                                                            @elseif ($prescriptionPath && file_exists($prescriptionPath))
                                                                                <a href="{{ $prescriptionUrl }}" target="_blank" class="doc-link"><i class="fas fa-download"></i> Download Prescription</a>
                                                                            @else
                                                                                <span class="doc-missing">File not found</span>
                                                                            @endif
                                                                        @else
                                                                            <span class="doc-missing">No prescription uploaded</span>
                                                                        @endif
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
    <script>
        document.getElementById('menuToggle')?.addEventListener('click', function() {
            document.querySelector('.sidebar')?.classList.toggle('sidebar-open');
        });
        document.addEventListener('click', function(e) {
            var sidebar = document.querySelector('.sidebar');
            var toggle = document.getElementById('menuToggle');
            if (window.innerWidth <= 768 && sidebar && !sidebar.contains(e.target) && toggle && !toggle.contains(e.target)) {
                sidebar.classList.remove('sidebar-open');
            }
        });
        document.querySelectorAll('.btn-toggle-notes-docs').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var card = this.closest('.appointment-detail-card');
                var wrap = card && card.querySelector('.appointment-notes-docs-wrap');
                var textSpan = this.querySelector('.btn-toggle-text');
                var icon = this.querySelector('i');
                if (!wrap) return;
                var isHidden = wrap.classList.toggle('is-hidden');
                if (textSpan) textSpan.textContent = isHidden ? 'View notes & documents' : 'Hide notes & documents';
                if (icon) icon.className = isHidden ? 'fas fa-eye' : 'fas fa-eye-slash';
                this.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
            });
        });
    </script>
</body>
</html>
