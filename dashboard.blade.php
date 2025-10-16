<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Kyambogo University</title>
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

        .dashboard-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            text-align: center;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }

        .welcome-title {
            color: #2c3e50;
            font-size: 2.5em;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .welcome-subtitle {
            color: #7f8c8d;
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .admin-info {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
            padding: 20px;
            border-radius: 15px;
            display: inline-block;
            margin-top: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(10px);
            border-left: 5px solid #3498db;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .stat-card.students {
            border-left-color: #27ae60;
        }

        .stat-card.admins {
            border-left-color: #e74c3c;
        }

        .stat-card.pending {
            border-left-color: #f39c12;
        }

        .stat-card.revenue {
            border-left-color: #9b59b6;
        }

        .stat-icon {
            font-size: 2.5em;
            margin-bottom: 15px;
        }

        .stat-number {
            color: #2c3e50;
            font-size: 2.2em;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 1.1em;
            font-weight: 500;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .feature-icon {
            font-size: 3em;
            margin-bottom: 20px;
            color: #3498db;
        }

        .feature-title {
            color: #2c3e50;
            font-size: 1.5em;
            margin-bottom: 15px;
            font-weight: bold;
        }

        .feature-description {
            color: #7f8c8d;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .feature-link {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease, transform 0.3s ease;
            font-weight: bold;
        }

        .feature-link:hover {
            background: #2980b9;
            transform: translateY(-2px);
        }

        .recent-activity {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }

        .section-title {
            color: #2c3e50;
            font-size: 1.8em;
            margin-bottom: 25px;
            font-weight: bold;
            text-align: center;
        }

        .activity-list {
            list-style: none;
        }

        .activity-item {
            padding: 15px;
            border-bottom: 1px solid #ecf0f1;
            display: flex;
            align-items: center;
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            font-size: 1.5em;
            margin-right: 15px;
            color: #3498db;
        }

        .activity-content {
            flex: 1;
        }

        .activity-text {
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .activity-time {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .system-status {
            background: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .status-indicator {
            display: inline-flex;
            align-items: center;
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 50px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .status-indicator::before {
            content: "●";
            margin-right: 10px;
            font-size: 1.2em;
        }

        .logout-section {
            text-align: center;
            margin-top: 40px;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 1em;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .notification {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            border-left: 5px solid #28a745;
        }

        @media (max-width: 768px) {
            .features-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .welcome-title {
                font-size: 2em;
            }
            
            .header {
                padding: 20px;
            }
            .button-group {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.btn-add-student {
    background-color: #28a745;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s ease;
    display: inline-block;
}

.btn-add-student:hover {
    background-color: #218838;
    color: white;
    text-decoration: none;
}

.feature-link {
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s ease;
    display: inline-block;
}

.feature-link:hover {
    background-color: #0056b3;
    color: white;
    text-decoration: none;
}
.button-group {
    display: flex;
    gap: 10px;
    margin-top: 15px;
    flex-wrap: wrap;
}

.btn-add-admin {
    background-color: #dc3545;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s ease;
    display: inline-block;
}

.btn-add-admin:hover {
    background-color: #c82333;
    color: white;
    text-decoration: none;
}

.feature-link {
    background-color: #007bff;
    color: white;
    padding: 10px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 14px;
    transition: background-color 0.3s ease;
    display: inline-block;
}

.feature-link:hover {
    background-color: #0056b3;
    color: white;
    text-decoration: none;
}

        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header Section -->
        <div class="header">
            <h1 class="welcome-title">🏛️ Admin Dashboard</h1>
            <p class="welcome-subtitle">Kyambogo University - Administrative Control Panel</p>
            
            @if(session('success'))
                <div class="notification">
                    ✅ {{ session('success') }}
                </div>
            @endif

            <div class="admin-info">
                <h3>Welcome back, System Administrator!</h3>
                <p>Last login: {{ date('M d, Y - h:i A') }}</p>
            </div>
        </div>

        <!-- Statistics Grid -->
        <div class="stats-grid">
              <div class="stat-card students">
        <div class="stat-icon">👥</div>
        <div class="stat-number">{{ $totalStudents }}</div>
        <div class="stat-label">Total Students</div>
    </div>

    <div class="stat-card admins">
        <div class="stat-icon">👨‍💼</div>
        <div class="stat-number">{{ $totalAdmins }}</div>
        <div class="stat-label">Administrators</div>
    </div>

            <div class="stat-card pending">
                <div class="stat-icon">⏳</div>
                <div class="stat-number">23</div>
                <div class="stat-label">Pending Requests</div>
            </div>

            <div class="stat-card revenue">
                <div class="stat-icon">💰</div>
                <div class="stat-number">UGX 45.2M</div>
                <div class="stat-label">Total Revenue</div>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="features-grid">
<!-- Student Management Card -->
<div class="feature-card">
    <div class="feature-icon">👥</div>
    <h3 class="feature-title">Student Management</h3>
    <p class="feature-description">
        View all registered students, manage student records, and handle student-related administrative tasks.
    </p>
    <div class="button-group">
        <a href="{{ route('admin.students') }}" class="feature-link">
            View Students →
        </a>
    <a href="{{ route('admin.students.create') }}" class="btn-add-student">
        Add Student +
    </a>
    </div>
</div>

<!-- Admin Management Card -->
<div class="feature-card">
    <div class="feature-icon">👨‍💼</div>
    <h3 class="feature-title">Admin Management</h3>
    <p class="feature-description">
        View all registered administrators, manage admin accounts, and handle administrative permissions and access levels.
    </p>
    <div class="button-group">
        <a href="{{ route('admin.admins') }}" class="feature-link">
            View Administrators →
        </a>
        <a href="{{ route('admin.admins.create') }}" class="btn-add-admin">
            Add Admin +
        </a>
    </div>
       <div class="button-group">
    <a href="{{ route('courses.index') }}" class="feature-link">
    Manage Courses →
</a>
 </div>
</div>
<!--TUTION--->
<div class="feature-card">
    <div class="card-body text-center">
        <div class="feature-icon">💰</div>
        <h3 class="feature-title">Tuition Management</h3>
        <p class="feature-description">
            Record and view student tuition payments, track payment history, and manage financial records.
        </p>
        <a href="{{ route('admin.tuition') }}" class="feature-link">
            Go to Tuition Management →
        </a>
    </div>
</div>
<!--REPORTS-->

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3 class="feature-title">Analytics & Reports</h3>
                <p class="feature-description">
                    Generate comprehensive reports, view analytics dashboards, and monitor institutional performance metrics.
                </p>
            </div>
    </div>
</div>
<!--REPORTS-->

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3 class="feature-title">Analytics & Reports</h3>
                <p class="feature-description">
                    Generate comprehensive reports, view analytics dashboards, and monitor institutional performance metrics.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🎓</div>
                <h3 class="feature-title">Academic Records</h3>
                <p class="feature-description">
                    Process examination results, manage course registrations, and handle academic transcripts. 
                    Ensure accurate record-keeping and timely result publication.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">💳</div>
                <h3 class="feature-title">Fee Management</h3>
                <p class="feature-description">
                    Monitor fee payments, generate invoices, and track financial transactions. 
                    Manage payment deadlines and send payment reminders to students.
                </p>
            </div>
        </div>

        <!-- Recent Activity Section -->
        <div class="recent-activity">
            <h2 class="section-title">Recent System Activity</h2>
            <ul class="activity-list">
                <li class="activity-item">
                    <div class="activity-icon">✅</div>
                    <div class="activity-content">
                        <div class="activity-text">New student registration completed</div>
                        <div class="activity-time">Today, 10:30 AM</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">💰</div>
                    <div class="activity-content">
                        <div class="activity-text">Fee payment processed for 15 students</div>
                        <div class="activity-time">Today, 09:15 AM</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">📝</div>
                    <div class="activity-content">
                        <div class="activity-text">Exam results uploaded for Semester 1</div>
                        <div class="activity-time">Yesterday, 03:45 PM</div>
                    </div>
                </li>
                <li class="activity-item">
                    <div class="activity-icon">👥</div>
                    <div class="activity-content">
                        <div class="activity-text">New administrator account created</div>
                        <div class="activity-time">Yesterday, 11:20 AM</div>
                    </div>
                </li>
            </ul>
        </div>

        <!-- System Status -->
        <div class="system-status">
            <h2 class="section-title">System Status</h2>
            <div class="status-indicator">All Systems Operational</div>
            <p style="color: #7f8c8d; margin-bottom: 15px;">
                Last system check: {{ date('M d, Y - h:i A') }}
            </p>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-top: 20px;">
                <div style="text-align: center;">
                    <div style="font-size: 1.2em; color: #27ae60;">✅</div>
                    <div style="color: #2c3e50; font-weight: bold;">Database</div>
                    <div style="color: #7f8c8d; font-size: 0.9em;">Online</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 1.2em; color: #27ae60;">✅</div>
                    <div style="color: #2c3e50; font-weight: bold;">Web Server</div>
                    <div style="color: #7f8c8d; font-size: 0.9em;">Running</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 1.2em; color: #27ae60;">✅</div>
                    <div style="color: #2c3e50; font-weight: bold;">Security</div>
                    <div style="color: #7f8c8d; font-size: 0.9em;">Active</div>
                </div>
                <div style="text-align: center;">
                    <div style="font-size: 1.2em; color: #27ae60;">✅</div>
                    <div style="color: #2c3e50; font-weight: bold;">Backup</div>
                    <div style="color: #7f8c8d; font-size: 0.9em;">Enabled</div>
                </div>
            </div>
        </div>

        <!-- Logout Section -->
        <div class="logout-section">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    🚪 Logout from Admin Panel
                </button>
            </form>
        </div>
    </div>

    <script>
        // Add some interactive effects
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card, .feature-card');
            cards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('fade-in');
            });

            // Animate stat numbers
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach(stat => {
                const target = parseInt(stat.textContent.replace(/[^0-9]/g, ''));
                let current = 0;
                const increment = target / 50;
                
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        stat.textContent = stat.textContent.replace(/[0-9,]+/g, target.toLocaleString());
                        clearInterval(timer);
                    } else {
                        stat.textContent = stat.textContent.replace(/[0-9,]+/g, Math.floor(current).toLocaleString());
                    }
                }, 50);
            });
        });

        // Add CSS for fade-in animation
        const style = document.createElement('style');
        style.textContent = `
            .fade-in {
                animation: fadeInUp 0.6s ease-out forwards;
                opacity: 0;
            }
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>

<script>
    // Add some interactive effects
    document.addEventListener('DOMContentLoaded', function() {
        const cards = document.querySelectorAll('.stat-card, .feature-card');
        cards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
            card.classList.add('fade-in');
        });

        // Animate stat numbers - UPDATED FOR REAL NUMBERS
        const statNumbers = document.querySelectorAll('.stat-number');
        statNumbers.forEach(stat => {
            // Get the actual number from the element
            let target;
            const text = stat.textContent.trim();
            
            if (text.includes('UGX')) {
                // Handle currency format
                const numberStr = text.replace(/[^\d]/g, '');
                target = parseInt(numberStr) || 0;
            } else {
                // Handle regular numbers
                target = parseInt(text.replace(/[^0-9]/g, '')) || 0;
            }
            
            let current = 0;
            const increment = target / 50;
            
            // Only animate if target is greater than 0
            if (target > 0) {
                const timer = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        if (text.includes('UGX')) {
                            stat.textContent = `UGX ${target.toLocaleString()}`;
                        } else {
                            stat.textContent = target.toLocaleString();
                        }
                        clearInterval(timer);
                    } else {
                        if (text.includes('UGX')) {
                            stat.textContent = `UGX ${Math.floor(current).toLocaleString()}`;
                        } else {
                            stat.textContent = Math.floor(current).toLocaleString();
                        }
                    }
                }, 50);
            }
        });
    });

    // Add CSS for fade-in animation
    const style = document.createElement('style');
    style.textContent = `
        .fade-in {
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    `;
    document.head.appendChild(style);
</script>