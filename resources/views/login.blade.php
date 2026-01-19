<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Exam Scheduling System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }

        /* Animated Background Circles */
        body::before,
        body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            animation: float 20s infinite ease-in-out;
        }

        body::before {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation-delay: 0s;
        }

        body::after {
            width: 400px;
            height: 400px;
            bottom: -200px;
            right: -200px;
            animation-delay: 5s;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-50px) rotate(180deg); }
        }

        .login-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1000px;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            display: flex;
            animation: slideUp 0.5s ease-out;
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

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 60px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .login-left::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            top: -50%;
            left: -50%;
            animation: pulse 15s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .login-left-content {
            position: relative;
            z-index: 1;
        }

        .logo-icon {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            backdrop-filter: blur(10px);
            border: 3px solid rgba(255, 255, 255, 0.3);
        }

        .logo-icon i {
            font-size: 60px;
            color: white;
        }

        .login-left h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
        }

        .login-left p {
            font-size: 1.1rem;
            opacity: 0.95;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .feature-list {
            text-align: left;
            display: inline-block;
        }

        .feature-item {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            font-size: 1rem;
        }

        .feature-item i {
            margin-right: 12px;
            font-size: 1.2rem;
            width: 25px;
        }

        .login-right {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-header {
            margin-bottom: 40px;
        }

        .login-header h2 {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .login-header p {
            color: #666;
            font-size: 1rem;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 0.95rem;
        }

        .input-group-custom {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #667eea;
            font-size: 1.1rem;
            z-index: 2;
        }

        .form-control {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            background: white;
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #666;
            z-index: 2;
            transition: color 0.3s;
        }

        .password-toggle:hover {
            color: #667eea;
        }

        .error-message {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 8px;
            display: flex;
            align-items: center;
        }

        .error-message i {
            margin-right: 5px;
        }

        .alert {
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            border: none;
        }

        .alert i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .login-footer {
            text-align: center;
            margin-top: 25px;
        }

        .login-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .login-footer a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 25px 0;
            color: #999;
            font-size: 0.9rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #e0e0e0;
        }

        .divider span {
            padding: 0 15px;
        }

        .btn-student {
            width: 100%;
            padding: 12px;
            background: white;
            color: #667eea;
            border: 2px solid #667eea;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-student i {
            margin-right: 8px;
        }

        .btn-student:hover {
            background: #667eea;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
        }

        /* ========== RESPONSIVE DESIGN ========== */
        
        /* Large Tablets and Small Laptops (1024px and below) */
        @media (max-width: 1024px) {
            .login-container {
                max-width: 900px;
            }

            .login-left,
            .login-right {
                padding: 50px 35px;
            }

            .login-left h1 {
                font-size: 2.2rem;
            }

            .login-left p {
                font-size: 1rem;
            }
        }

        /* Tablets (768px and below) */
        @media (max-width: 768px) {
            body {
                padding: 15px;
                overflow-y: auto;
            }

            body::before,
            body::after {
                display: none; /* Remove animated circles on mobile */
            }

            .login-container {
                flex-direction: column;
                max-width: 100%;
                border-radius: 15px;
            }

            .login-left {
                padding: 40px 30px;
                min-height: auto;
            }

            .login-left::before {
                display: none; /* Remove background animation on mobile */
            }

            .logo-icon {
                width: 100px;
                height: 100px;
                margin-bottom: 20px;
            }

            .logo-icon i {
                font-size: 50px;
            }

            .login-left h1 {
                font-size: 2rem;
                margin-bottom: 12px;
            }

            .login-left p {
                font-size: 0.95rem;
                margin-bottom: 20px;
            }

            .feature-list {
                text-align: center;
                display: block;
            }

            .feature-item {
                justify-content: center;
                font-size: 0.95rem;
                margin-bottom: 12px;
            }

            .login-right {
                padding: 40px 30px;
            }

            .login-header {
                margin-bottom: 30px;
            }

            .login-header h2 {
                font-size: 1.6rem;
            }

            .login-header p {
                font-size: 0.95rem;
            }

            .form-group {
                margin-bottom: 20px;
            }

            .form-control {
                padding: 14px 14px 14px 42px;
                font-size: 0.95rem;
            }

            .input-icon {
                left: 14px;
                font-size: 1rem;
            }

            .password-toggle {
                right: 14px;
            }

            .btn-login,
            .btn-student {
                padding: 14px;
                font-size: 1rem;
            }
        }

        /* Mobile Phones (576px and below) */
        @media (max-width: 576px) {
            body {
                padding: 10px;
            }

            .login-container {
                border-radius: 12px;
            }

            .login-left {
                padding: 35px 25px;
            }

            .logo-icon {
                width: 90px;
                height: 90px;
                margin-bottom: 18px;
            }

            .logo-icon i {
                font-size: 45px;
            }

            .login-left h1 {
                font-size: 1.8rem;
                margin-bottom: 10px;
            }

            .login-left p {
                font-size: 0.9rem;
                margin-bottom: 18px;
                line-height: 1.5;
            }

            .feature-item {
                font-size: 0.9rem;
                margin-bottom: 10px;
            }

            .feature-item i {
                font-size: 1.1rem;
                margin-right: 10px;
            }

            .login-right {
                padding: 35px 25px;
            }

            .login-header {
                margin-bottom: 25px;
            }

            .login-header h2 {
                font-size: 1.5rem;
                margin-bottom: 8px;
            }

            .login-header p {
                font-size: 0.9rem;
            }

            .form-label {
                font-size: 0.9rem;
                margin-bottom: 6px;
            }

            .form-group {
                margin-bottom: 18px;
            }

            .form-control {
                padding: 13px 13px 13px 40px;
                font-size: 0.9rem;
            }

            .input-icon {
                left: 13px;
                font-size: 0.95rem;
            }

            .password-toggle {
                right: 13px;
                font-size: 0.95rem;
            }

            .alert {
                padding: 12px;
                font-size: 0.9rem;
                margin-bottom: 20px;
            }

            .error-message {
                font-size: 0.85rem;
                margin-top: 6px;
            }

            .btn-login,
            .btn-student {
                padding: 13px;
                font-size: 0.95rem;
            }

            .btn-login {
                margin-bottom: 18px;
            }

            .login-footer {
                margin-top: 20px;
                font-size: 0.9rem;
            }

            .divider {
                margin: 20px 0;
                font-size: 0.85rem;
            }

            .divider span {
                padding: 0 12px;
            }
        }

        /* Small Mobile Phones (380px and below) */
        @media (max-width: 380px) {
            body {
                padding: 8px;
            }

            .login-container {
                border-radius: 10px;
            }

            .login-left {
                padding: 30px 20px;
            }

            .logo-icon {
                width: 80px;
                height: 80px;
                margin-bottom: 15px;
            }

            .logo-icon i {
                font-size: 40px;
            }

            .login-left h1 {
                font-size: 1.6rem;
                margin-bottom: 8px;
            }

            .login-left p {
                font-size: 0.85rem;
                margin-bottom: 15px;
            }

            .feature-item {
                font-size: 0.85rem;
                margin-bottom: 8px;
            }

            .feature-item i {
                font-size: 1rem;
                margin-right: 8px;
                width: 18px;
            }

            .login-right {
                padding: 30px 20px;
            }

            .login-header {
                margin-bottom: 20px;
            }

            .login-header h2 {
                font-size: 1.35rem;
                margin-bottom: 6px;
            }

            .login-header p {
                font-size: 0.85rem;
            }

            .form-label {
                font-size: 0.85rem;
                margin-bottom: 5px;
            }

            .form-group {
                margin-bottom: 16px;
            }

            .form-control {
                padding: 12px 12px 12px 38px;
                font-size: 0.85rem;
                border-radius: 8px;
            }

            .input-icon {
                left: 12px;
                font-size: 0.9rem;
            }

            .password-toggle {
                right: 12px;
                font-size: 0.9rem;
            }

            .alert {
                padding: 10px;
                font-size: 0.85rem;
                margin-bottom: 18px;
            }

            .alert i {
                font-size: 1rem;
                margin-right: 8px;
            }

            .error-message {
                font-size: 0.8rem;
                margin-top: 5px;
            }

            .btn-login,
            .btn-student {
                padding: 12px;
                font-size: 0.9rem;
                border-radius: 8px;
            }

            .btn-login {
                margin-bottom: 16px;
            }

            .login-footer {
                margin-top: 18px;
                font-size: 0.85rem;
            }

            .divider {
                margin: 18px 0;
                font-size: 0.8rem;
            }

            .divider span {
                padding: 0 10px;
            }
        }

        /* Landscape Orientation on Mobile */
        @media (max-width: 768px) and (orientation: landscape) {
            body {
                padding: 10px;
            }

            .login-container {
                flex-direction: row;
                max-height: 90vh;
            }

            .login-left,
            .login-right {
                overflow-y: auto;
                padding: 30px 25px;
            }

            .login-left {
                flex: 0 0 45%;
            }

            .logo-icon {
                width: 70px;
                height: 70px;
                margin-bottom: 12px;
            }

            .logo-icon i {
                font-size: 35px;
            }

            .login-left h1 {
                font-size: 1.4rem;
                margin-bottom: 8px;
            }

            .login-left p {
                font-size: 0.8rem;
                margin-bottom: 12px;
            }

            .feature-item {
                font-size: 0.8rem;
                margin-bottom: 8px;
            }

            .login-header h2 {
                font-size: 1.3rem;
            }

            .login-header p {
                font-size: 0.85rem;
            }

            .form-group {
                margin-bottom: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Branding -->
        <div class="login-left">
            <div class="login-left-content">
                <div class="logo-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <h1>Exam Scheduling</h1>
                <p>Streamline your examination management with our comprehensive scheduling system</p>
                
                <div class="feature-list">
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Easy Schedule Management</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Real-time Updates</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Automated Conflict Detection</span>
                    </div>
                    <div class="feature-item">
                        <i class="fas fa-check-circle"></i>
                        <span>Comprehensive Reports</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="login-right">
            <div class="login-header">
                <h2>Welcome Back!</h2>
                <p>Please login to your account to continue</p>
            </div>

            @if($errors->has('error'))
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <span>{{ $errors->first('error') }}</span>
                </div>
            @endif

            <form method="POST" action="{{ route('verify-auth') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label">Email Address</label>
                    <div class="input-group-custom">
                        <i class="fas fa-envelope input-icon"></i>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            placeholder="Enter your email"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <i class="fas fa-lock input-icon"></i>
                        <input 
                            type="password" 
                            name="password" 
                            id="password"
                            class="form-control" 
                            placeholder="Enter your password"
                            required
                        >
                        <i class="fas fa-eye password-toggle" id="togglePassword"></i>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>{{ $message }}</span>
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>

                <div class="login-footer">
                    <a href="{{ route('forgot') }}">
                        <i class="fas fa-key"></i> Forgot Password?
                    </a>
                </div>

                <div class="divider">
                    <span>OR</span>
                </div>

                <a href="{{ route('student.index') }}" class="btn-student">
                    <i class="fas fa-graduation-cap"></i>
                    View Published Schedules
                </a>

                <div class="login-footer" style="margin-top: 20px;">
                    <span style="color: #666;">Don't have an account?</span>
                    <a href="{{ route('register.view') }}">Create Account</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Password Toggle
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        togglePassword.addEventListener('click', function() {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Form Submit Animation
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = document.querySelector('.btn-login');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging in...';
            btn.disabled = true;
        });
    </script>
</body>
</html>
