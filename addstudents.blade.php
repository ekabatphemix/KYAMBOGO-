<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Student - Admin | Kyambogo University</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: #333;
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }
        h1 {
            text-align: center;
            color: #2575fc;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        input:focus,
        textarea:focus,
        select:focus {
            border-color: #2575fc;
            outline: none;
        }
        .form-row {
            display: flex;
            gap: 20px;
        }
        .form-row .form-group {
            flex: 1;
        }
        .btn {
            background-color: #28a745;
            color: white;
            padding: 12px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background-color 0.3s ease;
            margin-right: 10px;
        }
        .btn:hover {
            background-color: #218838;
        }
        .btn-secondary {
            background-color: #6c757d;
        }
        .btn-secondary:hover {
            background-color: #545b62;
        }
        .btn-container {
            text-align: center;
            margin-top: 30px;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            color: #2575fc;
            text-decoration: none;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .required {
            color: red;
        }
        .admin-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #eee;
        }
        .admin-badge {
            background-color: #ff9800;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            display: inline-block;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="admin-header">
            <div class="admin-badge">Admin Panel</div>
            <h1>Add New Student</h1>
        </div>
        
        <form action="{{ route('admin.students.store') }}" method="POST">
            @csrf
            
            <!-- Personal Information -->
            <h3>Personal Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name <span class="required">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="age">Age <span class="required">*</span></label>
                    <input type="number" id="age" name="age" value="{{ old('age') }}" min="16" max="30" required>
                </div>
                <div class="form-group">
                    <label for="sex">Sex <span class="required">*</span></label>
                    <select id="sex" name="sex" required>
                        <option value="">Select Gender</option>
                        <option value="male" {{ old('sex') == 'male' ? 'selected' : '' }}>Male</option>
                        <option value="female" {{ old('sex') == 'female' ? 'selected' : '' }}>Female</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address <span class="required">*</span></label>
                <textarea id="address" name="address" rows="3" required>{{ old('address') }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="contact">Contact Number <span class="required">*</span></label>
                    <input type="text" id="contact" name="contact" value="{{ old('contact') }}" required>
                </div>
                <div class="form-group">
                    <label for="email">Email Address <span class="required">*</span></label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>
            </div>

            <!-- Academic Information -->
            <h3>Academic Information</h3>
            <div class="form-group">
                <label for="s4_results">S.4 Results (O-Level) <span class="required">*</span></label>
                <textarea id="s4_results" name="s4_results" rows="3" placeholder="Enter O-Level subjects and grades" required>{{ old('s4_results') }}</textarea>
            </div>

            <div class="form-group">
                <label for="s6_results">S.6 Results (A-Level) <span class="required">*</span></label>
                <textarea id="s6_results" name="s6_results" rows="3" placeholder="Enter A-Level subjects and grades" required>{{ old('s6_results') }}</textarea>
            </div>

            <!-- Account Information -->
            <h3>Account Information</h3>
            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password <span class="required">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn">Add Student</button>
                <a href="{{ route('admin.students') }}" class="btn btn-secondary">Cancel</a>
                <br>
                <a href="{{ route('admin.dashboard') }}" class="back-link">← Back to Admin Dashboard</a>
            </div>
        </form>
    </div>

    <!-- Simple JavaScript for basic validation -->
    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('password_confirmation').value;
            
            if (password !== confirmPassword) {
                e.preventDefault();
                alert('Passwords do not match!');
                return false;
            }
            
            if (password.length < 6) {
                e.preventDefault();
                alert('Password must be at least 6 characters long!');
                return false;
            }
        });
    </script>
</body>
</html>