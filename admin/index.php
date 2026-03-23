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

    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT username, email, password, id FROM admin WHERE (username=? OR email=?) AND password=?");
    $stmt->bind_param('sss', $username, $username, $password);
    $stmt->execute();
    $stmt->bind_result($dbUsername, $dbEmail, $dbPassword, $id);
    $rs = $stmt->fetch();
    $stmt->close();

    if($rs)
    {
        $_SESSION['id'] = $id;
        $uip = $_SERVER['REMOTE_ADDR'];
        $ldate = date('d/m/Y h:i:s', time());

        // Redirect after successful login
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
    <title>Admin login</title>

    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="css/bootstrap-social.css">
    <link rel="stylesheet" href="css/bootstrap-select.css">
    <link rel="stylesheet" href="css/fileinput.min.css">
    <link rel="stylesheet" href="css/awesome-bootstrap-checkbox.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        #captcha-text {
            background: #e0e0e0;
            padding: 10px 20px;
            font-size: 20px;
            letter-spacing: 5px;
            border-radius: 5px;
            user-select: none;
        }
        .captcha-box {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 10px;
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
			width: 50px;
        }
        #captcha-input {
            padding: 10px;
            width: 300px;
            margin: auto;
            display: block;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <div class="login-page bk-img" style="background-image: url(img/bgimage.jpg);">
        <div class="form-content">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 col-md-offset-3" style="margin-top:4%">
                        <h1 class="text-center text-bold text-light mt-4x">Hostel Management System</h1>
                        <div class="well row pt-2x pb-3x bk-light">
                            <div class="col-md-8 col-md-offset-2">

                                <form action="" method="post" class="mt">
                                    <label class="text-uppercase text-sm">Your Username or Email</label>
                                    <input type="text" placeholder="Username or Email" name="username" class="form-control mb" required>

                                    <label class="text-uppercase text-sm">Password</label>
                                    <input type="password" placeholder="Password" name="password" class="form-control mb" required>

                                    

                                    <div class="captcha-container">
                                        <div class="captcha-box">
                                            <span id="captcha-text">AB12C</span>
                                            <button type="button" onclick="generateCaptcha()">↻</button>
                                        </div>
                                        <input type="hidden" name="generated_captcha" id="generated-captcha-hidden">
                                        <input type="text" id="captcha-input" name="user_captcha" placeholder="Enter Captcha" required>
                                        <p id="captcha-result"></p>
                                    </div>

                                    <input type="submit" name="login" class="btn btn-primary btn-block" value="Login">
                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap-select.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.dataTables.min.js"></script>
    <script src="js/dataTables.bootstrap.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fileinput.js"></script>
    <script src="js/chartData.js"></script>
    <script src="js/main.js"></script>

    <script>
        function generateCaptcha() {
            const chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
            let captcha = "";
            for (let i = 0; i < 5; i++) {
                captcha += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('captcha-text').textContent = captcha;
            document.getElementById('generated-captcha-hidden').value = captcha;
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
                generateCaptcha();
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

</body>
</html>
