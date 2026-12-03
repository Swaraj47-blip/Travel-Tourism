<?php

if(!isset($_GET['booking_id']))
{
    die("Invalid Booking");
}

$booking_id = intval($_GET['booking_id']);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>QR Payment</title>

<style>

body{
    font-family:Arial;
    text-align:center;
    background:#f5f5f5;
}

.box{

    width:350px;
    margin:auto;
    margin-top:50px;
    padding:20px;
    background:white;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

img{
    width:250px;
}

input{

    width:90%;
    padding:10px;
    margin-top:15px;
}

.btn{

    background:green;
    color:white;
    padding:12px 20px;
    border:none;
    margin-top:20px;
    cursor:pointer;
    border-radius:5px;
}

.btn:hover{
    background:darkgreen;
}

</style>

</head>

<body>

<div class="box">

<h2>Scan & Pay</h2>

<p>
Booking ID:
<b><?php echo $booking_id; ?></b>
</p>

<!-- QR IMAGE -->

<img src="image/Qr.png" alt="QR Code">

<p>
UPI ID:
<b>swarajsinganjude125@okicici</b>
</p>

<p>
Amount:
<b>""</b>
</p>

<form action="success.php" method="POST">

<input
type="hidden"
name="booking_id"
value="<?php echo $booking_id; ?>">

<input
type="hidden"
name="payment_method"
value="QR">

<input
type="text"
name="transaction_id"
placeholder="Enter Transaction ID"
required>

<button type="submit" class="btn">
Payment Done
</button>

</form>

</div>

</body>
</html>