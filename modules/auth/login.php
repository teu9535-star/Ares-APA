<?php
// login.php logic
if (isset($_SESSION['user_id'])) {
    header("Location: index.php?page=home");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = md5($_POST['password']); // MD5 as requested

    // Use join with roles table
    $query = "SELECT u.*, r.nama_role as role FROM user u 
              JOIN roles r ON u.id_role = r.id_role 
              WHERE u.username = '$username' AND u.password = '$password'";
    $result = $conn->query($query);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        log_aktivitas($user['id_user'], "Login ke sistem");
        
        header("Location: index.php?page=home&msg=login_success");
        exit();
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo APP_NAME; ?></title>
    <!-- Google Fonts: Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        body.login-body {
            height: 100vh;
            width: 100vw;
            background: radial-gradient(circle at top right, #4f46e5, transparent),
                        radial-gradient(circle at bottom left, #6366f1, transparent),
                        #0f172a;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 24px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .login-card label { color: #94a3b8; }
        .login-card .form-control {
            background: rgba(15, 23, 42, 0.6);
            border-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .login-card .form-control:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: var(--primary);
        }
    </style>
</head>
<body class="login-body">
    <div class="login-card">
        <div style="text-align: center; margin-bottom: 32px;">
            <div style="width: 64px; height: 64px; background: var(--primary); border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; font-size: 1.5rem; box-shadow: 0 0 20px rgba(99, 102, 241, 0.5);">
                <i class="fas fa-tools"></i>
            </div>
            <h2 style="font-weight: 700; letter-spacing: -0.025em; font-size: 1.5rem;">Selamat Datang</h2>
            <p style="color: #94a3b8; font-size: 0.875rem; margin-top: 4px;">Silakan login ke akun Anda</p>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-error" style="background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.2); font-size: 0.875rem; margin-bottom: 24px; justify-content: center; padding: 12px;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required placeholder="username">
            </div>
            <div class="form-group" style="position: relative;">
                <label class="form-label">Password</label>
                <input type="password" name="password" id="password" class="form-control" required placeholder="••••••••" style="padding-right: 40px;">
                <span id="togglePassword" style="position: absolute; right: 16px; top: 38px; cursor: pointer; color: #94a3b8; padding: 4px;">
                    <i class="far fa-eye" id="eyeIcon"></i>
                </span>
            </div>
            <button type="submit" name="login" class="btn btn-primary" style="width: 100%; height: 48px; display: flex; justify-content: center; margin-top: 8px;">
                Masuk ke Sistem
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 32px; border-top: 1px solid rgba(255, 255, 255, 0.05); padding-top: 24px;">
            <p style="font-size: 0.75rem; color: #64748b; font-weight: 500;">
                UKK RPL 2026 - Restu<br>
                <span style="opacity: 0.5;">Versi 2.1.0</span>
            </p>
        </div>
    </div>
    
    <script>
        const togglePassword = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePassword.addEventListener('click', function () {
            // Toggle type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            
            // Toggle icon classes
            if (type === 'password') {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        });
    </script>
</body>
</html>

