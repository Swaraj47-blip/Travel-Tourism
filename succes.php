<?php

include 'connect.php';

$booking_id = $_POST['booking_id'];
$payment_method = $_POST['payment_method'];

$sql = "INSERT INTO payments
(booking_id, payment_method, card_name, amount)
VALUES
('$booking_id', '$payment_method', 'Customer', 500)";

if(mysqli_query($conn, $sql))
{
    $payment_id = mysqli_insert_id($conn);

    header("Location: receipt.php?booking_id=$booking_id&payment_id=$payment_id");
    exit;
}
else
{
    die("Database Error: " . mysqli_error($conn));
}

?>