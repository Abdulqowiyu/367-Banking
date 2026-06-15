<?php
session_start();

include "backend/config.php";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query(
        $conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if (mysqli_num_rows($query) > 0) {

        $user = mysqli_fetch_assoc($query);

        if (password_verify($password, $user['password'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['balance'] = $user['balance'];

            header("Location: 367-dash.php");
            exit();
        } else {

            $_SESSION['login_error'] =
                "Incorrect password";
            header("Location: 367-login.php");
            exit();
        }
    } else {

        $_SESSION['login_error'] =
            "Email not found";
        header("Location: 367-login.php");
        exit();
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <header class="site-header">
        <div class="brand-wrapper">
            <a href="367-page.php">
                <div class="brand-logo">
                    <svg class="bank-logo-icon" viewBox="0 0 100 100">
                        <rect width="100" height="100" rx="20" fill="#09090b" />
                        <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30" stroke="#3b82f6" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                        <path d="M70 30 L55 50 L70 70" stroke="#ffffff98" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none" />
                    </svg>
                    <span>367/BANKING</span>
                </div
                    </a>
        </div>

        <div class="auth-actions" id="auth-header-actions">
            <a href="367-login.php"> <button class="btn-text">Sign In</button></a>
            <a href="367-register.php"> <button class="btn-primary">Open Account</button></a>
            <div class="country-selector-container">
                <div class="country-circle-trigger" onclick="toggleCountryDropdown()">
                    <span id="selected-flag-display">🇺🇸</span>
                </div>
                <div class="country-dropdown-menu hidden" id="country-dropdown">
                    <div class="country-option" onclick="changeCountry('🇺🇸', 'US')">🇺🇸 United States</div>
                    <div class="country-option" onclick="changeCountry('🇬🇧', 'UK')">🇬🇧 United Kingdom</div>
                    <div class="country-option" onclick="changeCountry('🇪🇺', 'EU')">🇪🇺 Eurozone</div>
                    <div class="country-option" onclick="changeCountry('🇨🇦', 'CA')">🇨🇦 Canada</div>
                </div>
            </div>
            <button class="dark-toggle-btn" onclick="toggleDarkMode()">
                🌙
            </button>
        </div>
    </header>
    <div id="view-login" class="page-view ">
        <section class="auth-wrapper">
            <div class="auth-card">
                <h2>Access System Terminal</h2>
                <p class="auth-subtitle">Enter your secure verification credentials below.</p>
                <form action="" method="POST">
                    <div class="form-group">
                        <?php
                        $error = "";

                        if (isset($_SESSION['login_error'])) {
                            $error = $_SESSION['login_error'];
                            unset($_SESSION['login_error']);
                        }
                        ?>
                        <label>Corporate Email Endpoint</label>
                        <input type="email" id="input-email" name="email" class="form-control  <?php echo !empty($error) ? 'error-input' : ''; ?>" placeholder="hammedabdulqowiyu24@gmail.com" required>
                        <?php if (!empty($error)) { ?>
                            <p style="
        color:red;
        font-size:14px;
        margin-top:5px;
    ">
                                <?php echo $error; ?>
                            </p>
                        <?php } ?>
                    </div>
                    <div class="form-group">
                        <label>Account Password</label>
                        <input
                            type="password"
                            id="input-pass"
                            name="password"
                            placeholder="••••••••"
                            class="form-control <?php echo !empty($error) ? 'error-input' : ''; ?>">

                        <?php if (!empty($error)) { ?>
                            <p style="
        color:red;
        font-size:14px;
        margin-top:5px;
    ">
                                <?php echo $error; ?>
                            </p>
                        <?php } ?>
                    </div>
                    <button type="submit" class="btn-primary full-width-btn" name="login">
                        Authenticate Securely &rarr;</button>
                    <p class="auth-switch-text">New to the stack? <a href="367-register.php">Register Account</a></p>
            
            <div style="margin-top:20px;text-align:center;">
                <a href="admin/login.php">
                    <button type="button" class="btn-primary full-width-btn">
                        Admin Login
                    </button>
                </a>
            </div>
</div>
            </form>

        </section>
    </div>
    <script src="js/app.js"></script>
</body>

</html>