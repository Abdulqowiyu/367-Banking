<?php

include "backend/config.php";

if(isset($_POST['verify'])){

    $email = $_POST['email'];
    $code = $_POST['code'];

    $query = mysqli_query(
        $conn,
        "SELECT *
         FROM users
         WHERE email='$email'
         AND verification_code='$code'"
    );

    if(mysqli_num_rows($query) > 0){

        mysqli_query(
            $conn,
            "UPDATE users
             SET is_verified='1'
             WHERE email='$email'"
        );

        echo "Account Verified Successfully";
        echo "<br><a href='367-login.php'>Login Now</a>";

    }else{

        echo "Invalid Verification Code";

    }
}

$email = $_GET['email'];

?>

<form method="POST">

    <input
    type="hidden"
    name="email"
    value="<?php echo $email; ?>">

    <input
    type="text"
    name="code"
    placeholder="Enter Verification Code"
    required>

    <button
    type="submit"
    name="verify">
    Verify Account
    </button>

</form>