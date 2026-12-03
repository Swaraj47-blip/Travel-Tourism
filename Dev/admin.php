<?php
session_start();
include 'connect.php';
$message = "";
if (isset($_POST['login'])) {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    // Admin query
    $stmt = $conn->prepare(
        "SELECT * FROM admins WHERE username=?"
    );

    if (!$stmt) {
        die("Error: " . $conn->error);
    }

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $stmt->store_result();

    if ($result && $result->num_rows > 0) {
        $admin = $result->fetch_assoc();

        if ($password === $admin['password']) {
            $_SESSION['admin'] = $admin['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $message = "Wrong Password!";
        }
    } else {
        $message = "Admin Not Found!";
    }

    if (isset($_POST['login'])) {
        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');
        // Admin query

    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Admin Login</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .login-box {

            width: 350px;
            margin: 80px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
        }

        h2 {
            text-align: center;
            color: #0077b6;
        }

        input {

            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {

            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            background: #0077b6;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #005f8a;
        }

        .message {
            color: red;
            text-align: center;
            margin-top: 10px;
        }
    </style>

</head>

<body>

    <div class="login-box">

        <h2>Admin Login</h2>

        <?php
        if ($message != "") {
            echo "<p class='message'>$message</p>";
        }
        ?>

        <form method="POST">

            <input
                type="text"
                name="username"
                placeholder="Enter Username"
                required>

            <input
                type="password"
                name="password"
                placeholder="Enter Password"
                required>

            <button
                type="submit"
                name="login">

                Login

            </button>

        </form>

    </div>

</body>

</html>