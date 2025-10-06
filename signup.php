<?php
include_once 'libs/load.php';

$conn = Database::getConnection();

if(isset($_POST['submit'])){
    $email = $_POST['email'];
    $pass = $_POST['password'];
    User::signup($email, $pass);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #6a11cb, #2575fc);
            color: #333;
        }

        .signup {
            background-color: #fff;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
            width: 350px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .signup:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

        .signup h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }

        .signup label {
            display: block;
            margin: 15px 0 5px;
            font-weight: 600;
        }

        .signup input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        .signup input:focus {
            border-color: #6a11cb;
            box-shadow: 0 0 5px rgba(106, 17, 203, 0.5);
            outline: none;
        }

        .signup button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #6a11cb;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .signup button:hover {
            background: #2575fc;
        }

        .signup a {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
            color: #6a11cb;
            font-weight: 600;
        }

        .signup a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="signup">
        <h2>Create Account</h2>
        <form method="post" action="signup.php">
            <label>Email</label>
            <input type="email" name="email" required>
            <label>Password</label>
            <input type="password" name="password" required>
            <button type="submit" name="submit">Signup</button>
            <a href="index.php">Login</a>
        </form>
    </div>
</body>
</html>
