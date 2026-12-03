<?php

include 'connect.php';

// Check form submit

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Get form data

    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $destination = trim($_POST['destination']);
    $date = trim($_POST['date']);
    $persons = trim($_POST['persons']);

    // Validate empty fields

    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($destination) ||
        empty($date) ||
        empty($persons)
    ) {

        echo "All fields are required!";
        exit;
    }

    // Prepared Statement

    $stmt = $conn->prepare(
        "INSERT INTO bookings 
        (name, email, phone, destination, travel_date, persons)
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    // Bind values

    $stmt->bind_param(
        "sssssi",
        $name,
        $email,
        $phone,
        $destination,
        $date,
        $persons
    );

    // Execute query

    if ($stmt->execute()) {

        $booking_id = $stmt->insert_id;

        $stmt->close();
        $conn->close();

        // Redirect to payment page

        header("Location: payment.php?booking_id=" . $booking_id);
        exit;

    } else {

        echo "Booking Failed: " . $stmt->error;
    }

} else {

    echo "Invalid Request!";
}

?>