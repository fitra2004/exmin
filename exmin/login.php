<?php
session_start();
include "config.php";

if (isset($_SESSION['role'])) {
    header("Location: dashboard/index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login – ExMin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #1e1e1e;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            color: #fff;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            background: #2b2b2b;
            padding: 30px;
            border-radius: 16px;
            
            /* Efek kuning */
            border: 1px solid rgba(200, 155, 60, 0.5); /* gold soft */
            box-shadow: 0 0 15px rgba(200, 155, 60, 0.15); /* glow lembut */
            
            transition: 0.3s ease;
        }

        /* Efek hover glow lebih kuat */
        .login-card:hover {
            box-shadow: 0 0 25px rgba(200, 155, 60, 0.28);
            border-color: rgba(200, 155, 60, 0.8);
        }

        .login-card h3 {
            text-align: center;
            margin-bottom: 20px;
            font-weight: 600;
            color: #ffe8b3; /* kuning lembut */
        }

        .form-label {
            color: #e0e0e0;
            font-weight: 500;
        }

        .form-control {
            background: #3a3a3a;
            border: 1px solid #555;
            color: #fff;
        }
        .form-control:focus {
            background: #3a3a3a;
            color: #fff;
            border-color: #c89b3c;
            box-shadow: 0 0 6px rgba(200, 155, 60, 0.4);
        }

        .btn-primary {
            background-color: #c89b3c;
            border: none;
            font-weight: 600;
        }
        .btn-primary:hover {
            background-color: #b58834;
        }

        .back-btn {
            display: block;
            margin-top: 15px;
            text-align: center;
            color: #cccccc;
            text-decoration: none;
            font-size: 15px;
        }

        .back-btn:hover {
            color: #ffffff;
            text-decoration: underline;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <h3>Login ExMin</h3>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-danger"><?= $_GET['error']; ?></div>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button class="btn btn-primary w-100 py-2 mt-2">Login</button>
        </form>

        <a href="index.php" class="back-btn">← Kembali ke Halaman Utama</a>

    </div>

</body>
</html>
