<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Medical Records - LLCC3rd Healthcare</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 0;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="white" opacity="0.1"/><circle cx="75" cy="75" r="1" fill="white" opacity="0.1"/><circle cx="50" cy="10" r="0.5" fill="white" opacity="0.1"/><circle cx="10" cy="60" r="0.5" fill="white" opacity="0.1"/><circle cx="90" cy="40" r="0.5" fill="white" opacity="0.1"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            opacity: 0.3;
            z-index: 0;
        }

        .top-hero {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            padding: 40px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        .top-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(180deg); }
        }

        .top-hero .icon {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            color: white;
            position: relative;
            z-index: 1;
        }

        .top-hero .title {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .top-hero .subtitle {
            font-size: 16px;
            color: rgba(255, 255, 255, 0.9);
            position: relative;
            z-index: 1;
        }

        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
            position: relative;
            z-index: 1;
        }

        .alert {
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #28a745;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #dc3545;
        }

        .status-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            margin-bottom: 30px;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .status-body {
            padding: 30px;
        }

        .appointment-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .appointment-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .appointment-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.15);
        }

        .appointment-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .status-badge {
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
        }

        .doctor-info {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 20px;
        }

        .doctor-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            font-weight: 600;
            flex-shrink: 0;
            overflow: hidden;
        }

        .doctor-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .doctor-details h4 {
            font-size: 20px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .doctor-details p {
            color: #4a5568;
            font-size: 14px;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .appointment-info {
            margin-top: 15px;
        }

        .appointment-title {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .datetime-row {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .datetime-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(102, 126, 234, 0.08);
            border: 1px solid rgba(102, 126, 234, 0.18);
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 13px;
            color: #4a5568;
            font-weight: 600;
        }

        .documents-section {
            margin-top: 25px;
            padding-top: 25px;
            border-top: 2px solid #e8eaed;
        }

        .documents-section h5 {
            font-size: 18px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .document-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }

        .document-item:last-child {
            margin-bottom: 0;
        }

        .document-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        .document-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .document-title {
            flex: 1;
        }

        .document-title h6 {
            font-size: 16px;
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 4px;
        }

        .document-title p {
            font-size: 13px;
            color: #718096;
        }

        .document-preview {
            margin-top: 15px;
        }

        .document-image {
            max-width: 100%;
            max-height: 400px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            object-fit: contain;
            background: white;
            padding: 10px;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .document-image:hover {
            transform: scale(1.02);
        }

        .document-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 10px;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .document-link:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .no-documents {
            text-align: center;
            padding: 40px 20px;
            color: #718096;
        }

        .no-documents i {
            font-size: 64px;
            margin-bottom: 15px;
            opacity: 0.3;
            color: #667eea;
        }

        .no-documents h4 {
            font-size: 20px;
            color: #2d3748;
            margin-bottom: 8px;
        }

        .no-appointments {
            text-align: center;
            padding: 80px 20px;
            color: #718096;
        }

        .no-appointments i {
            font-size: 80px;
            margin-bottom: 20px;
            opacity: 0.3;
            color: #667eea;
        }

        .no-appointments h3 {
            font-size: 24px;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .no-appointments p {
            font-size: 16px;
        }

        /* Modal for document preview */
        .document-modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.95);
            overflow: auto;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .document-modal-content {
            position: relative;
            margin: auto;
            padding: 20px;
            width: 95%;
            max-width: 1400px;
            margin-top: 30px;
            margin-bottom: 30px;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .document-modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        .document-modal-title {
            color: white;
            font-size: 24px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .document-modal-title i {
            color: #667eea;
        }

        .close-modal {
            background: rgba(255, 255, 255, 0.1);
            border: 2px solid rgba(255, 255, 255, 0.2);
            color: #f1f1f1;
            font-size: 28px;
            font-weight: bold;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
            transform: rotate(90deg);
        }

        .document-modal-body {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
            min-height: 400px;
            max-height: 85vh;
            display: flex;
            flex-direction: column;
        }

        .document-viewer {
            flex: 1;
            overflow: auto;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #f8f9fa;
        }

        .document-viewer img {
            max-width: 100%;
            max-height: 80vh;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            object-fit: contain;
        }

        .document-viewer iframe {
            width: 100%;
            height: 80vh;
            border: none;
            border-radius: 10px;
            background: white;
        }

        .document-actions {
            padding: 20px;
            background: white;
            border-top: 2px solid #e8eaed;
            display: flex;
            gap: 15px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .document-action-btn {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 15px;
        }

        .document-action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
        }

        .document-action-btn.secondary {
            background: #6c757d;
        }

        .document-action-btn.secondary:hover {
            background: #5a6268;
        }

        .document-error {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .document-error i {
            font-size: 64px;
            color: #dc3545;
            margin-bottom: 20px;
            opacity: 0.7;
        }

        .document-error h4 {
            font-size: 24px;
            color: #2d3748;
            margin-bottom: 10px;
        }

        .document-error p {
            font-size: 16px;
            color: #718096;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .top-hero {
                padding: 30px 20px;
                flex-direction: column;
                text-align: center;
            }

            .top-hero .icon {
                width: 60px;
                height: 60px;
                font-size: 28px;
            }

            .top-hero .title {
                font-size: 24px;
            }

            .top-hero .subtitle {
                font-size: 14px;
            }

            .main-content {
                padding: 20px 15px;
            }

            .status-body {
                padding: 20px;
            }

            .appointment-card {
                padding: 20px;
            }

            .doctor-info {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .appointment-header {
                flex-direction: column;
                align-items: stretch;
            }

            .document-image {
                max-height: 300px;
            }
        }
    </style>
</head>
<body>

@includeIf('patients.bottom_nav')

    <div class="main-content">
        <div class="top-hero">
            <div class="icon"><i class="fas fa-file-medical"></i></div>
            <div>
                <div class="title">My Medical Records</div>
                <div class="subtitle">View your medical records and prescriptions from completed appointments</div>
            </div>
        </div>

        @if(session('message'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('message') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
        @endif

        <div class="status-container">
            <div class="status-body">
                @forelse($appointments as $appointment)
                    <div class="appointment-card">
                        <div class="appointment-header">
                            <div class="status-badge"><i class="fas fa-check-double"></i> Completed</div>
                        </div>

                        <div class="doctor-info">
                            <div class="doctor-avatar">
                                @if(!empty($appointment->profile_picture) && $appointment->profile_picture_exists)
                                    <img src="{{ $appointment->profile_picture_url }}" alt="Dr. {{ $appointment->doctor_first_name }} {{ $appointment->doctor_last_name }}">
                                @else
                                    <i class="fas fa-user-md"></i>
                                @endif
                            </div>
                            <div class="doctor-details">
                                <h4>Dr. {{ $appointment->doctor_first_name }} {{ $appointment->doctor_last_name }}</h4>
                                <p><i class="fas fa-stethoscope"></i> {{ $appointment->category_name }}</p>
                                <p><i class="fas fa-phone"></i> {{ $appointment->doctor_phone ?: 'N/A' }}</p>
                                <div class="appointment-info">
                                    <div class="appointment-title">{{ ucwords(str_replace('_', ' ', strtolower($appointment->appointment_type))) }} Appointment</div>
                                    <div class="datetime-row">
                                        <span class="datetime-pill"><i class="fas fa-calendar"></i> {{ date('l, F j, Y', strtotime($appointment->appointment_date)) }}</span>
                                        <span class="datetime-pill"><i class="fas fa-clock"></i> {{ $appointment->appointment_time ? date('g:i A', strtotime($appointment->appointment_time)) : 'N/A' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if(!empty($appointment->notes) || !empty($appointment->diagnostics) || !empty($appointment->treatment))
                            <div class="documents-section" style="margin-bottom: 20px;">
                                <h5><i class="fas fa-file-medical-alt"></i> Clinical Notes</h5>
                                @if(!empty($appointment->notes))
                                    <div class="document-item" style="margin-bottom: 15px;"><strong><i class="fas fa-sticky-note"></i> Notes</strong><p style="margin: 8px 0 0 0; white-space: pre-wrap;">{{ $appointment->notes }}</p></div>
                                @endif
                                @if(!empty($appointment->diagnostics))
                                    <div class="document-item" style="margin-bottom: 15px;"><strong><i class="fas fa-diagnoses"></i> Diagnostics</strong><p style="margin: 8px 0 0 0; white-space: pre-wrap;">{{ $appointment->diagnostics }}</p></div>
                                @endif
                                @if(!empty($appointment->treatment))
                                    <div class="document-item" style="margin-bottom: 15px;"><strong><i class="fas fa-pills"></i> Treatment</strong><p style="margin: 8px 0 0 0; white-space: pre-wrap;">{{ $appointment->treatment }}</p></div>
                                @endif
                            </div>
                        @endif

                        @if($hasMedicalRecordColumn || $hasMedicalPrescriptionColumn)
                            <div class="documents-section">
                                <h5><i class="fas fa-file-medical"></i> Medical Documents</h5>

                                @if($hasMedicalRecordColumn && !empty($appointment->medical_record))
                                    <div class="document-item">
                                        <div class="document-header">
                                            <div class="document-icon"><i class="fas fa-file-medical"></i></div>
                                            <div class="document-title"><h6>Medical Record</h6><p>Uploaded by doctor on completion</p></div>
                                        </div>
                                        <div class="document-preview">
                                            @if($appointment->medical_record_exists && $appointment->medical_record_is_image)
                                                <img src="{{ $appointment->medical_record_url }}" alt="Medical Record" class="document-image" onclick='openDocumentModal(@json($appointment->medical_record_url), "Medical Record", "image")'>
                                                <button type="button" onclick='openDocumentModal(@json($appointment->medical_record_url), "Medical Record", "image")' class="document-link"><i class="fas fa-eye"></i> View Document</button>
                                            @elseif($appointment->medical_record_exists)
                                                <button type="button" onclick='openDocumentModal(@json($appointment->medical_record_url), "Medical Record", "file")' class="document-link"><i class="fas fa-eye"></i> View Document</button>
                                                <a href="{{ $appointment->medical_record_url }}" download class="document-link secondary" style="margin-left: 10px;"><i class="fas fa-download"></i> Download</a>
                                            @else
                                                <button type="button" onclick="alert('File not found on server.');" class="document-link" style="background: #dc3545;"><i class="fas fa-exclamation-triangle"></i> File Not Found</button>
                                                <p style="color: #dc3545; font-size: 14px; margin-top: 10px;"><i class="fas fa-exclamation-triangle"></i> Warning: File not found on server.</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if($hasMedicalPrescriptionColumn && !empty($appointment->medical_prescription))
                                    <div class="document-item">
                                        <div class="document-header">
                                            <div class="document-icon" style="background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);"><i class="fas fa-prescription"></i></div>
                                            <div class="document-title"><h6>Medical Prescription</h6><p>Prescription provided by doctor</p></div>
                                        </div>
                                        <div class="document-preview">
                                            @if($appointment->medical_prescription_exists && $appointment->medical_prescription_is_image)
                                                <img src="{{ $appointment->medical_prescription_url }}" alt="Medical Prescription" class="document-image" onclick='openDocumentModal(@json($appointment->medical_prescription_url), "Medical Prescription", "image")'>
                                                <button type="button" onclick='openDocumentModal(@json($appointment->medical_prescription_url), "Medical Prescription", "image")' class="document-link"><i class="fas fa-eye"></i> View Document</button>
                                            @elseif($appointment->medical_prescription_exists)
                                                <button type="button" onclick='openDocumentModal(@json($appointment->medical_prescription_url), "Medical Prescription", "file")' class="document-link"><i class="fas fa-eye"></i> View Document</button>
                                                <a href="{{ $appointment->medical_prescription_url }}" download class="document-link secondary" style="margin-left: 10px;"><i class="fas fa-download"></i> Download</a>
                                            @else
                                                <button type="button" onclick="alert('File not found on server.');" class="document-link" style="background: #dc3545;"><i class="fas fa-exclamation-triangle"></i> File Not Found</button>
                                                <p style="color: #dc3545; font-size: 14px; margin-top: 10px;"><i class="fas fa-exclamation-triangle"></i> Warning: File not found on server.</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if($hasMedicalRecordColumn && $hasMedicalPrescriptionColumn && empty($appointment->medical_record) && empty($appointment->medical_prescription))
                                    <div class="no-documents"><i class="fas fa-file-medical"></i><h4>No Medical Documents Available</h4><p>No medical records or prescriptions were uploaded for this appointment.</p></div>
                                @endif
                            </div>
                        @else
                            <div class="no-documents"><i class="fas fa-info-circle"></i><h4>Medical Documents Feature Not Available</h4><p>The medical documents feature is not yet set up in the system.</p></div>
                        @endif
                    </div>
                @empty
                    <div class="no-appointments"><i class="fas fa-file-medical"></i><h3>No Completed Appointments</h3><p>You don't have any completed appointments with medical records yet.</p></div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Document Modal -->
    <div id="documentModal" class="document-modal" onclick="closeDocumentModal()">
        <div class="document-modal-content" onclick="event.stopPropagation()">
            <div class="document-modal-header">
                <div class="document-modal-title"><i class="fas fa-file-medical"></i><span id="modalTitle">Medical Document</span></div>
                <button class="close-modal" onclick="closeDocumentModal()" aria-label="Close"><i class="fas fa-times"></i></button>
            </div>
            <div class="document-modal-body">
                <div class="document-viewer" id="documentViewer"></div>
                <div class="document-actions">
                    <a id="downloadBtn" href="#" download class="document-action-btn secondary"><i class="fas fa-download"></i> Download Document</a>
                    <button type="button" onclick="closeDocumentModal()" class="document-action-btn secondary"><i class="fas fa-times"></i> Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function getFileType(filePath) {
            const extension = filePath.split('.').pop().toLowerCase();
            if (['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'].includes(extension)) {
                return 'image';
            } else if (extension === 'pdf') {
                return 'pdf';
            } else {
                return 'file';
            }
        }

        function openDocumentModal(filePath, title, fileType) {
            const modal = document.getElementById('documentModal');
            const modalTitle = document.getElementById('modalTitle');
            const documentViewer = document.getElementById('documentViewer');
            const downloadBtn = document.getElementById('downloadBtn');
            
            // Set modal title
            modalTitle.textContent = title;
            
            // Set download button
            downloadBtn.href = filePath;
            downloadBtn.style.display = 'inline-flex';
            
            // Clear previous content
            documentViewer.innerHTML = '';
            
            // Determine file type if not provided
            if (!fileType) {
                fileType = getFileType(filePath);
            }
            
            // Create content based on file type
            if (fileType === 'image') {
                const img = document.createElement('img');
                img.src = filePath;
                img.alt = title;
                img.onerror = function() {
                    showDocumentError('Failed to load image. The file may be corrupted or not accessible.');
                };
                documentViewer.appendChild(img);
            } else if (fileType === 'pdf') {
                const iframe = document.createElement('iframe');
                iframe.src = filePath;
                iframe.onerror = function() {
                    showDocumentError('Failed to load PDF. Please download the file instead.');
                };
                documentViewer.appendChild(iframe);
            } else {
                // For other file types, show download option
                showDocumentError('This file type cannot be previewed. Please download it to view.');
                downloadBtn.style.display = 'inline-flex';
            }
            
            // Show modal
            modal.style.display = 'block';
            document.body.style.overflow = 'hidden';
        }

        function showDocumentError(message) {
            const documentViewer = document.getElementById('documentViewer');
            documentViewer.innerHTML = `
                <div class="document-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h4>Unable to Preview</h4>
                    <p>${message}</p>
                </div>
            `;
        }

        function closeDocumentModal() {
            const modal = document.getElementById('documentModal');
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            
            // Clear content
            const documentViewer = document.getElementById('documentViewer');
            documentViewer.innerHTML = '';
        }

        // Close modal when pressing Escape key
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeDocumentModal();
            }
        });

        // Close modal when clicking outside
        document.getElementById('documentModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDocumentModal();
            }
        });
    </script>
</body>
</html>
