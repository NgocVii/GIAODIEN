<?php
// Tệp: login.php (Giao diện Hồng Pastel & Mềm mại)
session_start();

$error_message = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Kiểm tra thông tin đăng nhập giả định: user / user
    if ($username === 'user' && $password === 'user') {
        $_SESSION['logged_in'] = true;
        $_SESSION['user_name'] = $username;
        
        // Chuyển hướng về trang chủ với thông báo thành công
        header('Location: index.php?status=login_success');
        exit;
    } else {
        $error_message = 'Tên đăng nhập hoặc mật khẩu không đúng. Vui lòng thử lại.';
    }
}

// Nếu đã đăng nhập, chuyển hướng ngay lập tức
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập - Hệ thống Đặt vé</title>
    <style>
        :root {
            /* MÀU HỒNG PASTEL */
            --primary-color: #f7a8b8; /* Hồng Pastel Đậm (Chính) */
            --secondary-color: #fff0f5; /* Nền: Hồng Rất Nhạt */
            --text-color: #4a4a4a; /* Màu chữ Xám đậm */
            --button-color: #f7a8b8; /* Nút đăng nhập màu Hồng */
            --error-color: #e57373; /* Đỏ Mềm */
            --card-bg: white;
            --card-shadow: rgba(0, 0, 0, 0.1);
            --border-radius-large: 15px; /* Bo góc lớn */
            --border-radius-small: 8px; /* Bo góc nhỏ cho input/button */
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--secondary-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-color);
        }

        .login-container {
            width: 100%;
            max-width: 400px;
            padding: 30px;
            background: var(--card-bg);
            border-radius: var(--border-radius-large);
            box-shadow: 0 10px 30px var(--card-shadow);
            text-align: center;
        }

        .login-container h2 {
            color: var(--primary-color);
            margin-bottom: 30px;
            font-size: 28px;
            border-bottom: 2px solid var(--secondary-color);
            padding-bottom: 10px;
        }

        .input-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: var(--border-radius-small);
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            border-color: var(--primary-color);
            outline: none;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: var(--button-color);
            color: white;
            border: none;
            border-radius: var(--border-radius-small);
            cursor: pointer;
            font-size: 18px;
            font-weight: 600;
            transition: background-color 0.3s, transform 0.1s;
        }

        .btn-login:hover {
            filter: brightness(1.05);
            transform: translateY(-2px);
        }

        .error-message {
            color: white;
            background-color: var(--error-color);
            padding: 10px;
            border-radius: var(--border-radius-small);
            margin-bottom: 20px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>🔑 Đăng Nhập Hệ Thống</h2>

        <?php if ($error_message): ?>
            <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <div class="input-group">
                <label for="username">Tên đăng nhập</label>
                <input type="text" id="username" name="username" required autocomplete="username">
            </div>
            <div class="input-group">
                <label for="password">Mật khẩu</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>
            
            <button type="submit" name="login" class="btn-login">Đăng Nhập</button>
        </form>
        
        <p style="margin-top: 20px; font-size: 0.9em;">
            Chưa có tài khoản? (Mặc định: **user** / **user**)
        </p>
        <p style="margin-top: 10px;"><a href="index.php" style="color: var(--primary-color); text-decoration: none; font-weight: 600;">← Quay lại Trang Chủ</a></p>
    </div>
</body>
</html>