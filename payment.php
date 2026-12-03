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

<title>Payment</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
}

.container{

    width:400px;
    margin:auto;
    margin-top:40px;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px gray;
}

h2{
    text-align:center;
}

.payment-box{

    margin-top:20px;
    padding:15px;
    border:1px solid #ccc;
    border-radius:8px;
}

input{

    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

button{

    width:100%;
    padding:12px;
    background:green;
    color:white;
    border:none;
    margin-top:15px;
    cursor:pointer;
    border-radius:5px;
}

button:hover{
    background:darkgreen;
}

img{

    width:220px;
    display:block;
    margin:auto;
}

p{
    text-align:center;
}

</style>

</head>

<body>

<div class="container">

<h2>Choose Payment Method</h2>

<p>
Booking ID:
<b><?php echo $booking_id; ?></b>
</p>

<!-- QR PAYMENT -->

<div class="payment-box">

<h3>QR Code Payment</h3>

<img src="image/Qr.png" alt="QR Code">

<p>Scan using PhonePe / GPay / Paytm</p>

<a href="Qr.php?booking_id=<?php echo $booking_id; ?>">
    <button>Continue After Payment</button>
</a>

</div>

<!-- UPI PAYMENT -->

<div class="payment-box">

<h3>UPI Payment</h3>

<form action="success.php" method="POST">

<input
type="hidden"
name="booking_id"
value="<?php echo $booking_id; ?>">

<input
type="hidden"
name="payment_method"
value="UPI">

<input
type="text"
name="upi"
placeholder="Enter UPI ID"
required>

<button type="submit">
Pay with UPI
</button>

</form>

</div>

<!-- CARD PAYMENT -->

<div class="payment-box">

<h3>Credit / Debit Card</h3>

<form action="success.php" method="POST">

<input
type="hidden"
name="booking_id"
value="<?php echo $booking_id; ?>">

<input
type="hidden"
name="payment_method"
value="CARD">

<input
type="text"
name="card_name"
placeholder="Card Holder Name"
required>

<input
type="text"
name="card_number"
placeholder="Card Number"
maxlength="16"
pattern="[0-9]{16}"
required>

<input
type="text"
name="expiry"
placeholder="MM/YY"
required>

<input
type="password"
name="cvv"
placeholder="CVV"
maxlength="3"
required>

<button type="submit">
Pay Now
</button>

</form>

</div>

</div>

</body>
</html>