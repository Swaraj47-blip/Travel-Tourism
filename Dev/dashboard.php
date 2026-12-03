<?php

session_start();

if(!isset($_SESSION['admin']))
{
    header("Location: ../Dev/admin.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Admin Dashboard</title>

<style>

body{
    font-family:Arial;
    background:#f5f5f5;
    margin:0;
}

header{

    background:#0077b6;
    color:white;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.container{
    padding:30px;
}

.cards{

    display:flex;
    gap:20px;
    flex-wrap:wrap;
}

.card{

    background:white;
    width:250px;
    padding:25px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.card h2{
    color:#0077b6;
}

.card a{

    display:inline-block;
    margin-top:10px;
    text-decoration:none;
    background:#0077b6;
    color:white;
    padding:10px 15px;
    border-radius:5px;
}

.card a:hover{
    background:#005f8a;
}

.logout{

    background:red;
    color:white;
    padding:8px 15px;
    text-decoration:none;
    border-radius:5px;
}

</style>

</head>

<body>

<header>

<h1>Admin Dashboard</h1>

<a href="logout.php" class="logout">
Logout
</a>

</header>

<div class="container">

<div class="cards">

<!-- Bookings -->

<div class="card">

<h2>Bookings</h2>

<p>
View all tour bookings
</p>

<a href="Dev/view_bookings.php">
View Bookings
</a>

</div>

<!-- Users -->

<div class="card">

<h2>Users</h2>

<p>
Manage registered users
</p>

<a href="Dev/user.php">
View Users
</a>

</div>

<!-- Payments -->

<div class="card">

<h2>Payments</h2>

<p>
Check payment history
</p>

<a href="../payments.php">
View Payments
</a>

</div>

</div>

</div>

</body>
</html>