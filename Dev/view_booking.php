<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../Dev/admin.php");
    exit;
}

include 'connect.php';

// Fetch bookings

$result = mysqli_query($conn,"SELECT * FROM bookings");

if(!$result)
{
    die(mysqli_error($conn));
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>View Bookings</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:0;
}

.container{

    width:90%;
    margin:40px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

h2{
    text-align:center;
    color:#0077b6;
}

table{

    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

table th,
table td{

    padding:12px;
    border:1px solid #ccc;
    text-align:center;
}

table th{
    background:#0077b6;
    color:white;
}

.btn{

    padding:8px 12px;
    text-decoration:none;
    border-radius:5px;
    color:white;
}

.delete{
    background:red;
}

.back{
    background:#0077b6;
    display:inline-block;
    margin-top:20px;
}

</style>

</head>

<body>

<div class="container">

<h2>All Bookings</h2>

<table>

<tr>

<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Destination</th>
<th>Travel Date</th>
<th>Persons</th>
<th>Action</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($result))
{

?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['email']; ?></td>

<td><?php echo $row['phone']; ?></td>

<td><?php echo $row['destination']; ?></td>

<td><?php echo $row['travel_date']; ?></td>

<td><?php echo $row['persons']; ?></td>

<td>

<a
href="../Dev/delete_booking.php?id=<?php
echo $row['id']; ?>"
class="btn delete">

Delete

</a>

</td>

</tr>

<?php
}
?>

</table>

<a href="../Dev/dashboard.php"
class="btn back">

Back To Dashboard

</a>

</div>

</body>
</html>