<?php

session_start();

if(!isset($_SESSION['email']))
{
    header("Location: login.php");
    exit;
}

$user_name =
$_SESSION['user_name'] ?? 'User';

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Dashboard</title>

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

<h1>
Welcome,
<?php echo $user_name; ?>
</h1>

<a href="../Dev/logout.php"
class="logout">

Logout

</a>

</header>

<div class="container">

<div class="cards">

<!-- Book Tour -->

<div class="card">

<h2>Book Tour</h2>

<p>
Book your next travel package
</p>

<a href="../Dev/booking.html">
Book Now
</a>

</div>

<!-- My Bookings -->

<div class="card">

<h2>My Bookings</h2>

<p>
Check your booking history
</p>

<a href="../Dev/bookings.php">
View Bookings
</a>

</div>

<!-- Profile -->

<div class="card">

<h2>Profile</h2>

<p>
Manage your account details
</p>

<a href="../Dev/profile.php">
View Profile
</a>

</div>

</div>

</div>

</body>
</html>