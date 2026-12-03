<?php

session_start();

include 'connect.php';

if(isset($_GET['id']))
{
    $id = intval($_GET['id']);

    mysqli_query(
        $conn,
        "DELETE FROM bookings WHERE id=$id"
    );
}

header("Location: view_booking.php");

?>