<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Administrators - Admin Panel</title>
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
            max-width: 1200px;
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
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .welcome-subtitle {
            color: #7f8c8d;
            font-size: 1.2em;
            margin-bottom: 20px;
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

        .stats-card {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }

        .stats-number {
            font-size: 3em;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .stats-label {
            font-size: 1.2em;
            opacity: 0.9;
        }

        .table-container {
            overflow-x: auto;
            margin-bottom: 30px;
        }

        .admins-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .admins-table th {
            background: #34495e;
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: bold;
        }

        .admins-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #ecf0f1;
        }

        .admins-table tr:hover {
            background: #f8f9fa;
        }

        .admins-table tr:last-child td {
            border-bottom: none;
        }

        .status-active {
            background: #27ae60;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: bold;
        }

        .status-inactive {
            background: #e74c3c;
            color: white;
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 0.8em;
            font-weight: bold;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .action-buttons form {
            margin: 0;
            padding: 0;
            display: inline;
        }

        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 0.9em;
            transition: all 0.3s ease;
            display: inline-block;
            text-align: center;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-edit:hover {
            background: #e67e22;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-delete:hover {
            background: #c0392b;
        }

        .btn-status {
            background: #3498db;
            color: white;
        }

        .btn-status:hover {
            background: #2980b9;
        }

        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            margin-top: 30px;
        }

        .pagination-btn {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .pagination-btn:hover:not(.disabled) {
            background: #2980b9;
        }

        .pagination-btn.disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            opacity: 0.6;
        }

        .pagination-info {
            color: #2c3e50;
            font-weight: bold;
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

        @media (max-width: 768px) {
            .container {
                padding: 15px;
            }
            
            .welcome-title {
                font-size: 2em;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .admins-table {
                font-size: 0.9em;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1 class="welcome-title">👨‍💼 Registered Administrators</h1>
            <p class="welcome-subtitle">Kyambogo University - Admin Management</p>
            
            <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Dashboard</a>

                    <a href="{{ route('admin.admins.create') }}" class="btn-add-admin">
            Add Admin +
        </a>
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

        <!-- Statistics -->
        <div class="stats-card">
            <div class="stats-number">{{ $admins->total() }}</div>
            <div class="stats-label">Total Registered Administrators</div>
        </div>

        <!-- Admins Table -->
        <div class="table-container">
            <table class="admins-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $index => $admin)
                        <tr>
                            <td>{{ $admins->firstItem() + $index }}</td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->department }}</td>
                            <td>{{ $admin->contact }}</td>
                            <td>
                                <span class="status-{{ $admin->status }}">
                                    {{ ucfirst($admin->status) }}
                                </span>
                                                        <td>
                                <div class="action-buttons">
                                    <!-- View Button -->
                                    <a href="{{ route('admin.admins.show', $admin->id) }}" class="btn btn-view" title="View Admin Details">
                                        👁️ View
                                    </a>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.admins.edit', $admin->id) }}" class="btn btn-edit" title="Edit Admin">
                                        ✏️ Edit
                                    </a>
                                    
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.admins.destroy', $admin->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-delete" onclick="return confirm('Are you sure you want to delete {{ $admin->name }}? This action cannot be undone.')" title="Delete Admin">
                                            🗑️ Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 30px; color: #7f8c8d;">
                                No administrators registered yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($admins->hasPages())
            <div class="pagination">
                {{-- Previous Page Link --}}
                @if($admins->onFirstPage())
                    <span class="pagination-btn disabled">← Previous</span>
                @else
                    <a href="{{ $admins->previousPageUrl() }}" class="pagination-btn">← Previous</a>
                @endif

                {{-- Pagination Info --}}
                <span class="pagination-info">
                    Page {{ $admins->currentPage() }} of {{ $admins->lastPage() }}
                </span>

                {{-- Next Page Link --}}
                @if($admins->hasMorePages())
                    <a href="{{ $admins->nextPageUrl() }}" class="pagination-btn">Next →</a>
                @else
                    <span class="pagination-btn disabled">Next →</span>
                @endif
            </div>
        @endif
    </div>

</body>
</html>