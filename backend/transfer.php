<?php

session_start();
include "config.php";

$sender_id = $_SESSION['user_id'];

$account_number = $_POST['account_number'];
$amount = $_POST['amount'];
$_SESSION['transfer_success'] =
"Transfer completed successfully";

$receiver_query = mysqli_query(
    $conn,
    "SELECT * FROM users
     WHERE account_number='$account_number'"
);


if(mysqli_num_rows($receiver_query) == 0){

    $_SESSION['transfer_error'] = "Receiver account not found";
    header("Location: ../367-dash.php");
    exit();

}

$receiver = mysqli_fetch_assoc($receiver_query);
$receiver_id = $receiver['id'];

if($receiver_id == $sender_id){
    die("You cannot transfer to yourself");
}

$sender_query = mysqli_query(
    $conn,
    "SELECT * FROM users WHERE id='$sender_id'"
);

$sender = mysqli_fetch_assoc($sender_query);

if($sender['balance'] < $amount){

    $_SESSION['transfer_error'] = "Insufficient balance";
    header("Location: ../367-dash.php");
    exit();

}
$pin = $_POST['pin'];

if(!password_verify($pin, $sender['transfer_pin'])){
    $_SESSION['transfer_error'] = "Invalid Transfer PIN";
    header("Location: ../367-dash.php");
    exit();
}

$new_sender_balance = $sender['balance'] - $amount;
$new_receiver_balance = $receiver['balance'] + $amount;

mysqli_query(
    $conn,
    "UPDATE users
     SET balance='$new_sender_balance'
     WHERE id='$sender_id'"
);

mysqli_query(
    $conn,
    "UPDATE users
     SET balance='$new_receiver_balance'
     WHERE id='$receiver_id'"
);

mysqli_query(
    $conn,
    "INSERT INTO transactions
    (sender_id, receiver_id, amount)
    VALUES
    ('$sender_id','$receiver_id','$amount')"
);

header("Location: ../367-dash.php");
exit();