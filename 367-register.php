



<?php

session_start();

include "backend/config.php";




if(isset($_POST['register'])){

    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $accountNumber = "367" . rand(1000000,9999999);

    $confirmPassword = $_POST['confirm_password'];

if($password !== $confirmPassword){
    die("Passwords do not match");
}

    // Encrypt password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$pin = password_hash(
    $_POST['pin'],
    PASSWORD_DEFAULT
);

$verification_code = rand(100000,999999);
    // Check email
    $check = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'"
    );

    if(mysqli_num_rows($check) > 0){

        echo "Email already exists";

    } else {

        $insert = mysqli_query($conn,
        "INSERT INTO users(fullname,email,password,account_number,transfer_pin,verification_code)
VALUES('$fullname','$email','$hashedPassword','$accountNumber','$pin','$verification_code')");

        if($insert){

            header("Location: 367-login.php");
exit();

        } else {

            echo "Registration Failed";

        }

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
            <a href="367-page.php"> <div class="brand-logo">
                <svg class="bank-logo-icon" viewBox="0 0 100 100">
                    <rect width="100" height="100" rx="20" fill="#09090b"/>
                    <path d="M30 70 V30 H45 Q55 30 55 40 Q55 50 45 50 H30 M45 50 H30 H45 Q60 50 60 60 Q60 70 45 70 H30" stroke="#3b82f6" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                    <path d="M70 30 L55 50 L70 70" stroke="#ffffff98" stroke-width="8" stroke-linecap="round" stroke-linejoin="round" fill="none"/>
                </svg>
                <span>367/BANKING</span>
            </div>
            </a>
        </div>
        
        <div class="auth-actions" id="auth-header-actions">
          <a href="367-login.php">  <button class="btn-text" >Sign In</button></a>
           <a href="367-register.php"> <button class="btn-primary" >Open Account</button></a>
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
<div id="view-register" class="page-view">
        <section class="auth-wrapper">
            <div class="auth-card registration-large-card">
                <div class="registration-header-layout">
                    <h2>Create  Account</h2>
                    <p class="auth-subtitle">Set up your secure personal credentials to deploy your 367 node allocations.</p>
                </div>
               <form action="" method="POST">
                <div class="registration-form-grid">
                    <div class="form-group"><label>Full Name</label><input type="text" name="fullname" class="form-control" placeholder="Abdulqowiyu" required></div>
                    <div class="form-group"><label>Email Address Link</label><input type="email" name="email" class="form-control" placeholder="hammedabdulqowiyu24@gmail.com" required></div>
                    <div class="form-group"><label>Secure Password </label><input type="password" name="password" class="form-control" placeholder="••••••••••••" required></div>
                    <div class="form-group"><label>Confirm Password Parameter</label><input type="password" name="confirm_password" class="form-control" placeholder="••••••••••••" required></div>
                    <div class="form-group"><label>Secure Pin</label> <input
type="password"
name="pin"
class="form-control"
placeholder="Create Transfer PIN"
required></div>
                </div>
  
                <div class="registration-agreement-box">
                    <input type="checkbox" id="agree-terms" required>
                    <label for="agree-terms">I certify and agree to the 367 Automated Clearing House network conditions and protocols.</label>
                </div>
                <button type="submit"  class="btn-primary full-width-btn"  name="register">
    Create Account &rarr;
</button>
                </form>
              
                <p class="auth-switch-text">Already registered on the wire? <a href="367-login.php">Sign In instead</a></p>
            </div>
        </section>
    </div>

    <script src="js/app.js"></script>
    </body>
</html>