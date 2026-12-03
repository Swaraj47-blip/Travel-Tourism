<?php

include 'connect.php';

$message = "";

if(isset($_POST['register']))
{
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Check empty fields

    if(empty($name) || empty($email) || empty($password))
    {
        $message = "All fields are required!";
    }
    else
    {
        // Check email already exists

        $check = $conn->prepare(
            "SELECT id FROM users WHERE email=?"
        );

        $check->bind_param("s", $email);

        $check->execute();

        $result = $check->get_result();

        if($result->num_rows > 0)
        {
            $message = "Email already registered!";
        }
        else
        {
            // Password hashing

            $hashed_password =
            password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Insert user

            $stmt = $conn->prepare(
                "INSERT INTO users(name,email,password)
                VALUES(?,?,?)"
            );

            $stmt->bind_param(
                "sss",
                $name,
                $email,
                $hashed_password
            );

            if($stmt->execute())
            {
                $message =
                "Registration Successful!";
            }
            else
            {
                $message =
                "Registration Failed!";
            }
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>User Register</title>

<style>

body{
    font-family:Arial;
    background:#f2f2f2;
}

.register-box{

    width:350px;
    margin:70px auto;
    background:white;
    padding:30px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.2);
}

h2{
    text-align:center;
}

input{

    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:5px;
}

button{

    width:100%;
    padding:12px;
    margin-top:15px;
    border:none;
    background:#0d6efd;
    color:white;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

button:hover{
    background:#084298;
}

.message{
    text-align:center;
    color:green;
    margin-top:10px;
}

.link{
    text-align:center;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="register-box">

<h2>User Register</h2>

<?php
if($message != "")
{
    echo "<p class='message'>$message</p>";
}
?>

<form method="POST">

<input
type="text"
name="name"
placeholder="Enter Name"
required>

<input
type="email"
name="email"
placeholder="Enter Email"
required>

<input
type="password"
name="password"
placeholder="Enter Password"
required>

<button
type="submit"
name="register">

Register

</button>

</form>

<div class="link">

<a href="login.php">
Login Here
</a>

</div>

</div>

</body>
</html>