<?php

include 'config.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// =========================
// JIKA SUDAH LOGIN
// =========================
if (isset($_SESSION['login'])) {

    header("Location: dashboard.php");
    exit;
}

// =========================
// LOGIN PROCESS
// =========================
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $user = trim($_POST['username']);
    $pass = md5($_POST['password']);

    $stmt = $conn->prepare("
        SELECT * 
        FROM users 
        WHERE username=? 
        AND password=?
    ");

    $stmt->bind_param("ss", $user, $pass);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $data = $result->fetch_assoc();

        $_SESSION['login'] = true;
        $_SESSION['role']  = $data['role'];
        $_SESSION['id_kampus'] = $data['id_kampus'];
        $_SESSION['username'] = $data['username'];

        header("Location: dashboard.php");
        exit;
    } else {

        $error = "Username atau password salah";
    }
}

?>

<!DOCTYPE html>

<html>

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Login - SIM Inventory</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css"
        rel="stylesheet">

    <style>
        body {
            margin: 0;
            padding: 0;
            height: 100vh;
            background:
                linear-gradient(135deg,
                    #0d6efd,
                    #0b5ed7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .login-header {
            background: white;
            padding: 30px;
            text-align: center;
        }

        .logo-box {
            width: 90px;
            height: 90px;
            margin: auto;
            border-radius: 20px;
            background: #0d6efd;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 40px;
            margin-bottom: 15px;
        }

        .login-body {
            padding: 30px;
            background: #fff;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
        }

        .btn-login {
            height: 50px;
            border-radius: 12px;
            font-weight: bold;
        }

        .info-text {
            font-size: 14px;
            color: #666;
        }

        .footer-text {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #999;
        }
    </style>

</head>

<body>

    <div class="card login-card">

        <!-- ========================= -->
        <!-- HEADER -->
        <!-- ========================= -->

        <div class="login-header">

            <div class="logo-box">

                <i class="bi bi-box-seam"></i>

            </div>

            <h3 class="mb-1">
                SIM Inventory
            </h3>

            <div class="info-text">
                Sistem Informasi Inventory
            </div>

        </div>

        <!-- ========================= -->
        <!-- BODY -->
        <!-- ========================= -->

        <div class="login-body">

            <?php if ($error) { ?>

                <div class="alert alert-danger">

                    <?= $error ?>

                </div>

            <?php } ?>

            <form method="POST">

                <!-- USERNAME -->
                <div class="mb-3">

                    <label class="mb-2">

                        Username

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-person"></i>
                        </span>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            placeholder="Masukkan username"
                            required>

                    </div>

                </div>

                <!-- PASSWORD -->
                <div class="mb-3">

                    <label class="mb-2">

                        Password

                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="bi bi-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password"
                            required>

                    </div>

                </div>

                <!-- BUTTON -->
                <div class="d-grid mt-4">

                    <button class="btn btn-primary btn-login">

                        <i class="bi bi-box-arrow-in-right"></i>

                        Login

                    </button>

                </div>

            </form>

            <div class="footer-text">

                SIM Inventory © <?= date('Y') ?>

            </div>

        </div>

    </div>

</body>

</html>