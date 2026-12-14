<!-- Original page layout and CSS retained; PHP logic converted to Laravel Blade. -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - Admin | LLCC3rd Healthcare</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Roboto', sans-serif; background: #f8fafc; color: #333; line-height: 1.6; }

        .dashboard-container { display: flex; min-height: 100vh; }

        /* Sidebar - must match other admin pages */
        .sidebar {
            width: 280px;
            min-width: 280px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
            transition: transform 0.3s ease;
        }
        .sidebar-header { padding: 30px 20px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .logo { display: flex; align-items: center; gap: 15px; }
        .logo-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .logo-text { font-size: 20px; font-weight: 700; }
        .sidebar-nav { padding: 20px 0; }
        .nav-section { margin-bottom: 10px; }
        .nav-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 3px solid transparent;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: #fff;
        }
        .nav-item i:first-child { margin-right: 15px; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 20px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
        }

        .main-content {
            flex: 1;
            margin-left: 280px;
            min-width: 0;
            transition: margin-left 0.3s ease;
        }
        .top-header {
            background: white;
            padding: 20px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header-left { display: flex; align-items: center; gap: 20px; }
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
            padding: 8px;
        }
        .top-header h1 { font-size: 24px; font-weight: 600; color: #333; }
        .dashboard-content { padding: 30px; }
        .page-header {
            background: white;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        .page-title { font-size: 28px; font-weight: 700; color: #333; margin-bottom: 10px; }
        .page-subtitle { color: #666; font-size: 16px; }
        .records-grid { display: grid; gap: 25px; }
        .record-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid #e8eaed;
        }
        .record-card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }
        .record-card-header h3 { font-size: 18px; font-weight: 600; margin-bottom: 4px; }
        .record-card-header p { font-size: 14px; opacity: 0.95; }
        .record-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            padding: 20px 25px;
            background: #f8f9fa;
            border-bottom: 1px solid #e8eaed;
        }
        .meta-item { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #555; }
        .meta-item i { color: #667eea; width: 18px; }
        .record-card-body { padding: 25px; }
        .document-section {
            margin-bottom: 25px;
            padding: 20px;
            background: #f8f9ff;
            border-radius: 12px;
            border: 2px solid #e8eaed;
        }
        .document-section:last-child { margin-bottom: 0; }
        .document-section h4 {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .document-section h4 i { color: #667eea; }
        .document-preview { display: flex; flex-direction: column; gap: 15px; }
        .document-image {
            max-width: 100%;
            max-height: 400px;
            width: auto;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            object-fit: contain;
            background: white;
            padding: 10px;
            cursor: pointer;
        }
        .document-image:hover { opacity: 0.95; }
        .document-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s ease;
            width: fit-content;
        }
        .document-link:hover { background: #5a6fd6; transform: translateY(-2px); }
        .document-link.secondary { background: #6c757d; }
        .document-link.secondary:hover { background: #5a6268; }
        .no-records {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }
        .no-records i { font-size: 64px; color: #667eea; opacity: 0.4; margin-bottom: 20px; }
        .no-records h3 { font-size: 22px; color: #333; margin-bottom: 10px; }
        .no-records p { color: #666; font-size: 16px; }
        .feature-disabled {
            background: #fff3cd;
            border: 2px solid #ffc107;
            color: #856404;
            padding: 25px;
            border-radius: 12px;
            text-align: center;
        }
        .feature-disabled i { font-size: 48px; margin-bottom: 15px; }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.sidebar-open { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .menu-toggle { display: block; }
            .record-card-header { flex-direction: column; align-items: flex-start; }
            .dashboard-content { padding: 15px; }
        }
    
    </style>
</head>
<body>
    <div class="dashboard-container">
        @include('admin.sidebar-admin')
        <div class="main-content">
            <header class="top-header">
                <div class="header-left">
                    <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu">
                        <i class="fas fa-bars"></i>
                    </button>
                    <h1><i class="fas fa-file-medical"></i> Medical Records</h1>
                </div>
            </header>
            <div class="dashboard-content">
                <div class="page-header">
                    <h2 class="page-title">All Medical Records</h2>
                    <p class="page-subtitle">View medical records and prescriptions from completed appointments across all doctors and patients.</p>
                </div>

                @if (!$hasMedicalRecord && !$hasMedicalPrescription)
                    <div class="feature-disabled">
                        <i class="fas fa-info-circle"></i>
                        <h3>Medical Documents Not Configured</h3>
                        <p>The medical record and prescription columns are not present in the appointments table. No records to display.</p>
                    </div>
                @elseif ($appointments->isEmpty())
                    <div class="no-records">
                        <i class="fas fa-folder-open"></i>
                        <h3>No Medical Records Yet</h3>
                        <p>There are no completed appointments with uploaded medical records or prescriptions.</p>
                    </div>
                @else
                    <div class="records-grid">
                        @foreach ($appointments as $apt)
                            <div class="record-card">
                                <div class="record-card-header">
                                    <div>
                                        <h3>{{ $apt->patient_first_name }} {{ $apt->patient_last_name }}</h3>
                                        <p><i class="fas fa-user-md"></i> Dr. {{ $apt->doctor_first_name }} {{ $apt->doctor_last_name }}
                                            @if (!empty($apt->doctor_category)) ({{ $apt->doctor_category }})@endif
                                        </p>
                                    </div>
                                    <div style="text-align: right;">
                                        <strong>{{ \Carbon\Carbon::parse($apt->appointment_date)->format('M j, Y') }}</strong><br>
                                        <span>{{ \Carbon\Carbon::parse($apt->appointment_time)->format('g:i A') }}</span>
                                    </div>
                                </div>
                                <div class="record-meta">
                                    <span class="meta-item"><i class="fas fa-envelope"></i> {{ $apt->patient_email }}</span>
                                    <span class="meta-item"><i class="fas fa-calendar"></i> {{ \Carbon\Carbon::parse($apt->appointment_date)->format('l, F j, Y') }}</span>
                                    @if (!empty($apt->reason))
                                        <span class="meta-item"><i class="fas fa-clipboard-list"></i> {{ $apt->reason }}</span>
                                    @endif
                                </div>
                                <div class="record-card-body">
                                    @if (!empty($apt->notes) || !empty($apt->diagnostics) || !empty($apt->treatment))
                                        <div class="document-section">
                                            <h4><i class="fas fa-file-medical-alt"></i> Clinical Notes</h4>
                                            @if (!empty($apt->notes))
                                                <p style="margin-bottom: 12px;"><strong>Notes:</strong><br><span style="white-space: pre-wrap;">{{ $apt->notes }}</span></p>
                                            @endif
                                            @if (!empty($apt->diagnostics))
                                                <p style="margin-bottom: 12px;"><strong>Diagnostics:</strong><br><span style="white-space: pre-wrap;">{{ $apt->diagnostics }}</span></p>
                                            @endif
                                            @if (!empty($apt->treatment))
                                                <p style="margin-bottom: 12px;"><strong>Treatment:</strong><br><span style="white-space: pre-wrap;">{{ $apt->treatment }}</span></p>
                                            @endif
                                        </div>
                                    @endif
                                    @if ($hasMedicalRecord && !empty($apt->medical_record))
                                        <div class="document-section">
                                            <h4><i class="fas fa-file-medical"></i> Medical Record</h4>
                                            <div class="document-preview">
   
@php
    $recordPath = 'appointment_documents/' . basename($apt->medical_record);

    $recordExists = \Illuminate\Support\Facades\Storage::disk('public')->exists($recordPath);

    $recordIsImage = in_array(
        strtolower(pathinfo($apt->medical_record, PATHINFO_EXTENSION)),
        ['jpg', 'jpeg', 'png', 'gif']
    );

    $recordUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($recordPath);
@endphp

@if ($recordExists && $recordIsImage)
    <img
        src="{{ $recordUrl }}"
        alt="Medical Record"
        class="document-image"
        onclick="window.open(this.src, '_blank')"
    >

    <a href="{{ $recordUrl }}" target="_blank" class="document-link">
        <i class="fas fa-external-link-alt"></i> Open in New Tab
    </a>
@else
    @if ($recordExists)
        <a href="{{ $recordUrl }}" target="_blank" class="document-link">
            <i class="fas fa-download"></i> Download Medical Record
        </a>
    @else
        <p style="color: #dc3545;">
            <i class="fas fa-exclamation-triangle"></i> File not found on server.
        </p>
    @endif
@endif

                                                @endif
                                            </div>
                                        </div>
                                    

                                    @if ($hasMedicalPrescription && !empty($apt->medical_prescription))
                                        <div class="document-section">
                                            <h4><i class="fas fa-prescription"></i> Medical Prescription</h4>
                                            <div class="document-preview">
     
@php
    $prescriptionPath = 'appointment_documents/' . basename($apt->medical_prescription);

    $prescriptionExists = \Illuminate\Support\Facades\Storage::disk('public')->exists($prescriptionPath);

    $prescriptionIsImage = in_array(
        strtolower(pathinfo($apt->medical_prescription, PATHINFO_EXTENSION)),
        ['jpg', 'jpeg', 'png', 'gif']
    );

    $prescriptionUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($prescriptionPath);
@endphp

@if ($prescriptionExists && $prescriptionIsImage)
    <img
        src="{{ $prescriptionUrl }}"
        alt="Medical Prescription"
        class="document-image"
        onclick="window.open(this.src, '_blank')"
    >

    <a href="{{ $prescriptionUrl }}" target="_blank" class="document-link">
        <i class="fas fa-external-link-alt"></i> Open in New Tab
    </a>
@else
    @if ($prescriptionExists)
        <a href="{{ $prescriptionUrl }}" target="_blank" class="document-link">
            <i class="fas fa-download"></i> Download Prescription
        </a>
    @else
        <p style="color: #dc3545;">
            <i class="fas fa-exclamation-triangle"></i> File not found on server.
        </p>
    @endif
@endif

</div>
</div>
@endif
</div>
</div>
@endforeach
</div>
@endif
</div>
</div>
</div>

<script>
    document.getElementById('menuToggle').addEventListener('click', function() {
        document.querySelector('.sidebar').classList.toggle('sidebar-open');
    });

    document.addEventListener('click', function(e) {
        var sidebar = document.querySelector('.sidebar');
        var toggle = document.getElementById('menuToggle');

        if (
            window.innerWidth <= 768 &&
            sidebar &&
            toggle &&
            !sidebar.contains(e.target) &&
            !toggle.contains(e.target)
        ) {
            sidebar.classList.remove('sidebar-open');
        }
    });
</script>
</body>
</html>
