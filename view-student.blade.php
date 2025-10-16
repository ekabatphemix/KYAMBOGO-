<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Details - Admin Panel</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ecf0f1;
        }

        .welcome-title {
            color: #2c3e50;
            font-size: 2em;
            margin-bottom: 10px;
        }

        .back-link {
            display: inline-block;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .back-link:hover {
            background: #2980b9;
        }

        .student-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        .student-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ecf0f1;
        }

        .student-avatar {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #3498db, #2c3e50);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2em;
            margin-right: 20px;
        }

        .student-info {
            flex: 1;
        }

        .student-name {
            font-size: 1.8em;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .student-email {
            color: #7f8c8d;
            font-size: 1.1em;
        }

        .details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-group {
            margin-bottom: 15px;
        }

        .detail-label {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
            display: block;
        }

        .detail-value {
            color: #34495e;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }

        .section-title {
            color: #2c3e50;
            font-size: 1.3em;
            margin: 25px 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #ecf0f1;
        }

        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 16px;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background: #2980b9;
        }

        .btn-secondary {
            background: #95a5a6;
            color: white;
        }

        .btn-secondary:hover {
            background: #7f8c8d;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background: #e67e22;
        }

        .btn-print {
            background: #27ae60;
            color: white;
        }

        .btn-print:hover {
            background: #219a52;
        }

        .notification {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
        }

        .notification-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 5px solid #dc3545;
        }

        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8em;
            font-weight: bold;
            margin-left: 10px;
        }

        .badge-male {
            background: #3498db;
            color: white;
        }

        .badge-female {
            background: #e84393;
            color: white;
        }

        /* Print Styles */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            
            .container {
                max-width: 100% !important;
                box-shadow: none !important;
                border-radius: 0 !important;
                padding: 20px !important;
            }
            
            .back-link, .action-buttons {
                display: none !important;
            }
            
            .student-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .student-header {
                flex-direction: column;
                text-align: center;
            }
            
            .student-avatar {
                margin-right: 0;
                margin-bottom: 15px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .details-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
    
    <!-- Include html2pdf library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1 class="welcome-title">👤 Student Details</h1>
            <a href="{{ route('admin.students') }}" class="back-link">← Back to Students List</a>
        </div>

        <!-- Notifications -->
        @if(session('success'))
            <div class="notification">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="notification notification-error">
                ❌ {{ session('error') }}
            </div>
        @endif

        <!-- Student Card -->
        <div class="student-card" id="student-details">
            <!-- Student Header -->
            <div class="student-header">
                <div class="student-avatar">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                <div class="student-info">
                    <h2 class="student-name">
                        {{ $student->name }}
                        <span class="badge badge-{{ $student->sex }}">
                            {{ ucfirst($student->sex) }}
                        </span>
                    </h2>
                    <p class="student-email">📧 {{ $student->email }}</p>
                </div>
            </div>

            <!-- Personal Information -->
            <h3 class="section-title">📋 Personal Information</h3>
            <div class="details-grid">
                <div class="detail-group">
                    <span class="detail-label">Full Name</span>
                    <div class="detail-value">{{ $student->name }}</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Age</span>
                    <div class="detail-value">{{ $student->age }} years old</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Gender</span>
                    <div class="detail-value">
                        {{ ucfirst($student->sex) }}
                        @if($student->sex == 'male')
                            👦
                        @else
                            👧
                        @endif
                    </div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Contact Number</span>
                    <div class="detail-value">📞 {{ $student->contact }}</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Email Address</span>
                    <div class="detail-value">📧 {{ $student->email }}</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Registration Date</span>
                    <div class="detail-value">📅 {{ $student->created_at->format('F d, Y') }}</div>
                </div>
            </div>

            <!-- Address Information -->
            <h3 class="section-title">🏠 Address Information</h3>
            <div class="detail-group">
                <span class="detail-label">Full Address</span>
                <div class="detail-value">📍 {{ $student->address }}</div>
            </div>

            <!-- Academic Information -->
            <h3 class="section-title">🎓 Academic Information</h3>
            <div class="details-grid">
                <div class="detail-group">
                    <span class="detail-label">S4 Results</span>
                    <div class="detail-value">📊 {{ $student->s4_results }}</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">S6 Results</span>
                    <div class="detail-value">📈 {{ $student->s6_results }}</div>
                </div>
            </div>

            <!-- Account Information -->
            <h3 class="section-title">🔐 Account Information</h3>
            <div class="details-grid">
                <div class="detail-group">
                    <span class="detail-label">Student ID</span>
                    <div class="detail-value">🆔 {{ $student->id }}</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Account Created</span>
                    <div class="detail-value">⏰ {{ $student->created_at->format('M d, Y \a\t h:i A') }}</div>
                </div>

                <div class="detail-group">
                    <span class="detail-label">Last Updated</span>
                    <div class="detail-value">🔄 {{ $student->updated_at->format('M d, Y \a\t h:i A') }}</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <button onclick="downloadPDF()" class="btn btn-print">
                🖨️ Download as PDF
            </button>
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-edit">
                ✏️ Edit Student
            </a>
            <a href="{{ route('admin.students') }}" class="btn btn-secondary">
                ← Back to List
            </a>
        </div>
    </div>

    <script>
        function downloadPDF() {
            // Get the student name for the filename
            const studentName = "{{ Str::slug($student->name) }}";
            const filename = `${studentName}_student_details.pdf`;
            
            // Get the element to print
            const element = document.getElementById('student-details');
            
            // Options for PDF generation
            const options = {
                margin: 10,
                filename: filename,
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { 
                    scale: 2,
                    useCORS: true,
                    logging: true
                },
                jsPDF: { 
                    unit: 'mm', 
                    format: 'a4', 
                    orientation: 'portrait' 
                }
            };

            // Show loading indicator
            const originalText = event.target.innerHTML;
            event.target.innerHTML = '⏳ Generating PDF...';
            event.target.disabled = true;

            // Generate PDF
            html2pdf().set(options).from(element).save().then(() => {
                // Restore button text
                event.target.innerHTML = originalText;
                event.target.disabled = false;
            });
        }

        // Alternative: Print functionality
        function printStudentDetails() {
            window.print();
        }
    </script>
</body>
</html>