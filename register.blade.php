<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #2c3e50, #3498db);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        .container {
            background-color: rgba(0,0,0,0.6);
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            width: 100%;
            max-width: 500px;
        }
        h1 {
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input, select {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            display: block;
            width: 100%;
            margin: 10px 0;
            padding: 12px 20px;
            background-color: #27ae60;
            color: #fff;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #229954;
        }
        .login-btn {
            background-color: #e74c3c;
        }
        .login-btn:hover {
            background-color: #c0392b;
        }
        .alert {
            background: #4CAF50;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            animation: fadeIn 0.5s;
        }
        .alert-error {
            background: #f44336;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        .back-link {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background-color: #7f8c8d;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .back-link:hover {
            background-color: #95a5a6;
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ADMIN REGISTRATION - KYAMBOGO UNIVERSITY</h1>
        
        <!-- SUCCESS MESSAGE DISPLAY -->
        @if(session('success'))
            <div class="alert">
                ✅ {{ session('success') }}
            </div>
        @endif

        <!-- ERROR MESSAGE DISPLAY -->
        @if(session('error'))
            <div class="alert alert-error">
                ❌ {{ session('error') }}
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    ❌ {{ $error }}<br>
                @endforeach
            </div>
        @endif
        
        <!-- ADMIN REGISTRATION FORM -->
        <form method="POST" action="{{ route('admin.register') }}">
            @csrf
            
            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                
                <div class="form-group">
                    <label for="contact">Contact Number:</label>
                    <input type="text" id="contact" name="contact" value="{{ old('contact') }}" required>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address" value="{{ old('address') }}" required>
            </div>

            <div class="form-group">
                <label for="department">Department:</label>
                <select id="department" name="department" required>
                    <option value="">Select Department</option>
                    <option value="Administration" {{ old('department') == 'Administration' ? 'selected' : '' }}>Administration</option>
                    <option value="Academic Affairs" {{ old('department') == 'Academic Affairs' ? 'selected' : '' }}>Academic Affairs</option>
                    <option value="Finance" {{ old('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
                    <option value="IT Department" {{ old('department') == 'IT Department' ? 'selected' : '' }}>IT Department</option>
                    <option value="Student Affairs" {{ old('department') == 'Student Affairs' ? 'selected' : '' }}>Student Affairs</option>
                    <option value="Human Resources" {{ old('department') == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
                    <option value="Examinations" {{ old('department') == 'Examinations' ? 'selected' : '' }}>Examinations</option>
                    <option value="Registry" {{ old('department') == 'Registry' ? 'selected' : '' }}>Registry</option>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email Address:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <div class="form-group">
                    <label for="password_confirmation">Confirm Password:</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>

            <button type="submit">Register Admin Account</button>
        </form>

        <!-- LOGIN BUTTON -->
        <a href="{{ route('admin.login.form') }}">
            <button type="button" class="login-btn">Already have an account? Login</button>
        </a>

        <a href="{{ url('/index.php') }}" class="back-link">← Back to Home</a>
    </div>
</body>
</html>