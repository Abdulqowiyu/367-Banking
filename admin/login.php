<?php
session_start();
include "../backend/config.php";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users
         WHERE email='$email'
         AND is_admin='1'"
    );

    if (mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {

            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['fullname'];

            header("Location: dashboard.php");
            exit();
        }
    }

    $error = "Invalid Admin Login";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="brand-wrapper">
            <a href="../367-page.php">
                <div class="brand-logo">
                    <svg class="bank-logo-icon" viewBox="0 0 100 100">
                        <rect width="100" height="100" rx="20" fill="#09090b" />
                        <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30" stroke="#3b82f6" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                        <path d="M70 30 L55 50 L70 70" stroke="#ffffff98" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    </svg>
                    <span>367/BANKING</span>
</a>
                </div
        </div>

        <div class="auth-actions" id="auth-header-actions">
            <button class="dark-toggle-btn" onclick="toggleDarkMode()">
                🌙
            </button>
        </div>
    </header>

    <div id="view-login" class="page-view ">
        <section class="auth-wrapper">
            <div class="auth-card">
                <h2>Admin Login</h2>
                <form method="POST">
                    <div class="form-group">

                        <?php
                        if (isset($error)) {
                            echo "<p style='color:red'>$error</p>";
                        }
                        ?>

                        <input type="email" name="email" class="form-control" placeholder="Email">
                    </div>
                    <div class="form-group">
                        <input type="password" name="password" class="form-control" placeholder="Password">
                    </div>
                    <button type="submit" name="login" class="btn-primary ">
                        Login
                    </button>
            </div>
    </div>

    </form>


    <script src="../js/app.js"></script>
</body>

</html>