<?php
// Check if user is already logged in via cookie
if (isset($_COOKIE['admin_auth']) && $_COOKIE['admin_auth'] === 'true') {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - BioData Templates</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { 
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh;
            margin: 0;
        }
        .login-card { 
            width: 100%; 
            max-width: 420px; 
            padding: 40px 30px; 
            border-radius: 16px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            background: #ffffff;
            position: relative;
        }
        .login-card .icon-shield {
            width: 60px;
            height: 60px;
            background: #f0f4ff;
            color: #4f46e5;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: -70px auto 20px auto;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .login-title {
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .login-subtitle {
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 8px;
            padding: 12px 15px;
            border: 1px solid #e5e7eb;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.2);
            border-color: #4f46e5;
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
            border-radius: 8px;
            padding: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="icon-shield">
        <i class="fas fa-user-shield"></i>
    </div>
    <div class="text-center">
        <h3 class="login-title">Welcome Back</h3>
        <p class="login-subtitle">Sign in to BioData Admin Dashboard</p>
    </div>
    
    <div id="alertBox" class="alert alert-danger d-none" role="alert"></div>
    
    <form id="loginForm">
        <div class="mb-4">
            <label for="username" class="form-label text-muted fw-semibold" style="font-size: 13px;">USERNAME</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-user"></i></span>
                <input type="text" class="form-control border-start-0 ps-0" id="username" name="username" placeholder="Enter username" required>
            </div>
        </div>
        <div class="mb-4">
            <label for="password" class="form-label text-muted fw-semibold" style="font-size: 13px;">PASSWORD</label>
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-lock"></i></span>
                <input type="password" class="form-control border-start-0 ps-0" id="password" name="password" placeholder="••••••••" required>
            </div>
        </div>
        <button type="submit" class="btn btn-primary w-100 mt-2">Sign In <i class="fas fa-arrow-right ms-2"></i></button>
    </form>
</div>

<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#loginForm').on('submit', function(e) {
        e.preventDefault();
        
        // Add loading state
        let btn = $(this).find('button[type="submit"]');
        let originalText = btn.html();
        btn.html('<i class="fas fa-spinner fa-spin"></i> Signing in...');
        
        let fd = new FormData(this);
        
        $.ajax({
            url: 'https://upsoftech.com/biodata/api/auth/login.php',
            type: 'POST',
            data: fd,
            processData: false,
            contentType: false,
            success: function(response) {
                if (response.status === 'success') {
                    document.cookie = "admin_auth=true; path=/; max-age=86400"; // 1 day
                    window.location.href = 'index.php';
                } else {
                    btn.html(originalText);
                    $('#alertBox').removeClass('d-none').text(response.message || 'Login failed');
                }
            },
            error: function(xhr) {
                btn.html(originalText);
                let res = xhr.responseJSON;
                $('#alertBox').removeClass('d-none').text(res ? res.message : 'An error occurred during login');
            }
        });
    });
});
</script>
</body>
</html>
