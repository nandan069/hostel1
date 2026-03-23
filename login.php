<?php
session_start();
include('includes/config.php');

if(isset($_POST['login']))
{
    $userCaptcha = $_POST['user_captcha'];
    $generatedCaptcha = $_POST['generated_captcha'];

    if ($userCaptcha !== $generatedCaptcha) {
        echo "<script>alert('Invalid Captcha'); window.location.href='';</script>";
        exit();
    }

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT email, password, id FROM userregistration WHERE email=? AND password=?");
    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $stmt->bind_result($dbEmail, $dbPassword, $id);
    $rs = $stmt->fetch();
    $stmt->close();

    if($rs)
    {
        $_SESSION['id'] = $id;
        $_SESSION['login'] = $email;
        $uid = $_SESSION['id'];
        $uemail = $_SESSION['login'];

        $ip = $_SERVER['REMOTE_ADDR'];
        $geopluginURL = 'http://www.geoplugin.net/php.gp?ip='.$ip;
        $addrDetailsArr = @unserialize(file_get_contents($geopluginURL));
        $city = $addrDetailsArr['geoplugin_city'] ?? 'Unknown';
        $country = $addrDetailsArr['geoplugin_countryName'] ?? 'Unknown';

        $log = "INSERT INTO userLog(userId, userEmail, userIp, city, country) VALUES('$uid', '$uemail', '$ip', '$city', '$country')";
        $mysqli->query($log);

        header("location:dashboard.php");
        exit();
    }
    else
    {
        echo "<script>alert('Invalid Username/Email or Password');</script>";
    }
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <title>Student Hostel Registration</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body {
            background: url('img/bgimage.jpg') no-repeat center center fixed;
            background-size: cover;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
        }
        .form-container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            width: 500px;
            text-align: center;
        }
        .form-container h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-control {
            margin-bottom: 15px;
            height: 45px;
            font-size: 16px;
            width:350px;
            margin-left: 40px;   
        }
        .btn-primary {
            width: 100%;
            margin-bottom: 10px;
        }
        .forgot-password {
            display: block;
            margin-top: 10px;
            font-size: 14px;
            color: #007bff;
            text-decoration: none;
        }
        .forgot-password:hover {
            text-decoration: underline;
        }
        .captcha-box {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
        }
        #captcha-text {
            background: #e0e0e0;
            padding: 10px 20px;
            font-size: 20px;
            letter-spacing: 5px;
            border-radius: 5px;
            user-select: none;
        }
        .captcha-box button {
            margin-left: 10px;
            background: #3498db;
            color: white;
            border: none;
            padding: 10px;
            font-size: 18px;
            border-radius: 5px;
            cursor: pointer;
        }
        #captcha-input {
            padding: 10px;
            width: 200px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-left: 0px;
        }
        .captcha-container button:last-of-type {
            background: #0056b3;
            color: white;
            border: none;
            padding: 10px 20px;
            margin-top: 0px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="form-container">
        <h2>User Login</h2>
        <form action="" method="post">
            <input type="text" name="email" class="form-control" placeholder="Email" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            

            <div class="captcha-container">
                <div class="captcha-box">
                    <span id="captcha-text">AB12C</span>
                    <button type="button" onclick="generateCaptcha()">↻</button>
                </div>

                <input type="hidden" name="generated_captcha" id="generated-captcha-hidden">
                <input type="text" id="captcha-input" name="user_captcha" placeholder="Enter Captcha" required>
                <p id="captcha-result"></p>
            </div>

            <input type="submit" name="login" value="Login" class="btn btn-primary">
        </form>
        <a href="forgot-password.php" class="forgot-password">Forgot Password?</a>
        <a href="registration.php">New User Registration</a>
        <br>
        <a href="admin">Admin Login</a>
    </div>

    <script>
        function generateCaptcha() {
            const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            let captcha = "";
            for (let i = 0; i < 5; i++) {
                captcha += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('captcha-text').textContent = captcha;
            document.getElementById('generated-captcha-hidden').value = captcha; // Update hidden field
        }

        function validateCaptcha() {
            const captcha = document.getElementById('captcha-text').textContent;
            const userInput = document.getElementById('captcha-input').value;
            const result = document.getElementById('captcha-result');

            if (captcha === userInput) {
                result.textContent = "Captcha Verified!";
                result.style.color = "green";
            } else if (userInput.length === captcha.length) {
                result.textContent = "Incorrect Captcha. Try again.";
                result.style.color = "red";
                generateCaptcha(); // Generate new captcha on failure
                document.getElementById('captcha-input').value = '';
            } else {
                result.textContent = '';
            }
        }

        window.onload = function() {
            generateCaptcha();
            document.getElementById('captcha-input').addEventListener('input', validateCaptcha);
        }
    </script>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
