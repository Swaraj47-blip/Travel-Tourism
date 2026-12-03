<?php

include 'connect.php';

// Validate IDs

$booking_id = isset($_GET['booking_id'])
? intval($_GET['booking_id'])
: 0;

$payment_id = isset($_GET['payment_id'])
? intval($_GET['payment_id'])
: 0;

if(!$booking_id || !$payment_id)
{
    die("Booking or Payment ID Missing.");
}

// Fetch Booking

$book = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM bookings WHERE id=$booking_id"
    )
);

$pay = mysqli_fetch_assoc(
    mysqli_query(
        $conn,
        "SELECT * FROM payments WHERE id=$payment_id"
    )
);
// Fetch Payment

$pay_stmt = $conn->prepare(
    "SELECT * FROM payments WHERE id=?"
);

$pay_stmt->bind_param("i", $payment_id);

$pay_stmt->execute();

$pay_result = $pay_stmt->get_result();

$pay = $pay_result->fetch_assoc();



// Check data

if(!$book || !$pay)
{
    die("Receipt Data Not Found.");
}
echo "Booking ID = ".$booking_id."<br>";
echo "Payment ID = ".$payment_id."<br>";

echo "<pre>";
print_r($book);
print_r($pay);
echo "</pre>";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Booking Receipt</title>

<link rel="stylesheet" href="style.css">

<style>

body{
    background:#f5f5f5;
    font-family:Arial;
}

.receipt{

    max-width:650px;
    margin:50px auto;
    padding:30px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

.receipt h2{
    text-align:center;
    color:#0077b6;
}

table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{

    padding:12px;
    border-bottom:1px solid #ddd;
    text-align:left;
}

th{
    background:#f0f0f0;
}

.btn{

    display:inline-block;
    margin-top:20px;
    padding:10px 20px;
    border-radius:8px;
    text-decoration:none;
    color:white;
}

.print-btn{
    background:#0077b6;
}

.home-btn{
    background:#28a745;
}

.btn:hover{
    opacity:0.9;
}

@media print{

    .btn{
        display:none;
    }
}

</style>

</head>

<body>

<div class="receipt">

<h2>Booking & Payment Receipt</h2>

<h3>Booking Details</h3>

<table>

<tr>
<th>Booking ID</th>
<td><?= $book['id']; ?></td>
</tr>

<tr>
<th>Name</th>
<td><?= $book['name']; ?></td>
</tr>

<tr>
<th>Email</th>
<td><?= $book['email']; ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?= $book['phone']; ?></td>
</tr>

<tr>
<th>Destination</th>
<td><?= $book['destination']; ?></td>
</tr>

<tr>
<th>Travel Date</th>
<td><?= $book['travel_date']; ?></td>
</tr>

<tr>
<th>Persons</th>
<td><?= $book['persons']; ?></td>
</tr>

</table>

<h3>Payment Details</h3>

<table>

<tr>
<th>Payment ID</th>
<td><?= $pay['id']; ?></td>
</tr>

<tr>
<th>Payment Method</th>
<td><?= $pay['payment_method']; ?></td>
</tr>

<tr>
<th>Payer Name</th>
<td>
<?= !empty($pay['card_name'])
? $pay['card_name']
: 'UPI / QR Payment'; ?>
</td>
</tr>

<tr>
<th>Amount Paid</th>
<td>₹<?= $pay['amount']; ?></td>
</tr>

<tr>
<th>Payment Date</th>
<td><?= $pay['payment_date']; ?></td>
</tr>

</table>

<a href="#"
class="btn print-btn"
onclick="window.print()">

🖨️ Print Receipt

</a>

<a href="index.html"
class="btn home-btn">

🏠 Home

</a>

</div>

</body>
</html>"recpit.php"