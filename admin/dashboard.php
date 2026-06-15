<?php

session_start();
include "../backend/config.php";




if(!isset($_SESSION['admin_id'])){
    header("Location: login.php");
    exit();
}
$users = mysqli_query(
    $conn,
    "SELECT * FROM users"
);

?>
<?php

$total_users =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM users")
);

$total_transactions =
mysqli_num_rows(
mysqli_query($conn,"SELECT * FROM transactions")
);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="stats">

<div class="stat-box">
<h3><?php echo $total_users; ?></h3>
<p>Total Users</p>
</div>

<div class="stat-box">
<h3><?php echo $total_transactions; ?></h3>
<p>Total Transactions</p>
</div>

</div>

<h2>All Users</h2>

<table border="1">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Balance</th>
    <th>Account No</th>
</tr>

<?php while($row = mysqli_fetch_assoc($users)){ ?>

<tr>
    <td><?php echo $row['id']; ?></td>
    <td><?php echo $row['fullname']; ?></td>
    <td><?php echo $row['email']; ?></td>
    <td>₦<?php echo number_format($row['balance'],2); ?></td>
    <td><?php echo $row['account_number']; ?></td>
</tr>

<?php } ?>
    

</table>


<?php

$transactions = mysqli_query(
    $conn,
    "SELECT *
     FROM transactions
     ORDER BY id DESC"
);

?>

<h2>Transactions</h2>

<table border="1">

<tr>
    <th>Sender</th>
    <th>Receiver</th>
    <th>Amount</th>
    <th>Date</th>
</tr>

<?php while($tx = mysqli_fetch_assoc($transactions)){ ?>

<tr>

<td><?php echo $tx['sender_id']; ?></td>

<td><?php echo $tx['receiver_id']; ?></td>

<td>
₦<?php echo number_format($tx['amount'],2); ?>
</td>

<td>
<?php echo $tx['created_at']; ?>
</td>

</tr>

<?php } ?>

</table>
</body>
</html>


