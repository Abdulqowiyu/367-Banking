<?php

include "config.php";

$account_number = $_POST['account_number'];

$query = mysqli_query(
    $conn,
    "SELECT fullname
     FROM users
     WHERE account_number='$account_number'"
);

if(mysqli_num_rows($query) > 0){

    $user = mysqli_fetch_assoc($query);

    echo $user['fullname'];

}else{

    echo "Account Not Found";

}