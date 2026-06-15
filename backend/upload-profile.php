<?php

session_start();
include "config.php";

$user_id = $_SESSION['user_id'];

$file = $_FILES['profile_picture']['name'];

$tmp = $_FILES['profile_picture']['tmp_name'];

move_uploaded_file(
    $tmp,
    "../uploads/".$file
);

mysqli_query(
    $conn,
    "UPDATE users
     SET profile_picture='$file'
     WHERE id='$user_id'"
);

header("Location: ../367-dash.php");