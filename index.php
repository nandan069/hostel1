<?php
session_start();
include('includes/config.php');
if(isset($_POST['login']))
{
$emailreg=$_POST['emailreg'];
$password=$_POST['password'];
$stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE (email=? || regNo=?) and password=? ");
$stmt->bind_param('sss',$emailreg,$emailreg,$password);
$stmt->execute();
$stmt->bind_result($email,$password,$id);
$rs=$stmt->fetch();
$stmt->close();
$_SESSION['id']=$id;
$_SESSION['login']=$emailreg;
$uip=$_SERVER['REMOTE_ADDR'];
$ldate=date('d/m/Y h:i:s', time());
if($rs)
{
    $uid=$_SESSION['id'];
    $uemail=$_SESSION['login'];
    $ip=$_SERVER['REMOTE_ADDR'];
    $geopluginURL='http://www.geoplugin.net/php.gp?ip='.$ip;
    $addrDetailsArr = unserialize(file_get_contents($geopluginURL));
    $city = $addrDetailsArr['geoplugin_city'];
    $country = $addrDetailsArr['geoplugin_countryName'];
    $log="insert into userLog(userId,userEmail,userIp,city,country) values('$uid','$uemail','$ip','$city','$country')";
    $mysqli->query($log);
    if($log)
    {
        header("location:dashboard.php");
    }
}
else
{
    echo "<script>alert('Invalid Username/Email or password');</script>";
}
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Hostel Registration</title>

    <style>
    body {
        font-family: Arial, sans-serif;
        background: url('img/bgimage.jpg') no-repeat center center fixed;
        background-size: cover;
        height: 100vh;
		color:#fff;
        margin: 0;
        padding: 0;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }

    .tabs {
        margin: 20px 0;
    }

    .tabs a {
        margin: 10px;
        padding: 12px 30px;
        background: #ff6347;
        border-radius: 8px;                         
        color: white;
        font-weight: bold;
        text-decoration: none;
        transition: background-color 0.3s ease;
		display: inline-block;
    }

    .tabs a:hover {
        background:rgb(60, 91, 229);
		text-decoration: underline;
    }
    </style>
</head>

<body>
	<div class="container">
    <h1>Graphic Era Hostel Management</h1>
    <p class="lead" style="font-size: 26px; font-weight: bold;">Please login or register to manage your hostel activities.</p>
	</div>

    <div class="tabs">
        <a href="registration.php">New Registration</a>
        <a href="login.php">User Login</a>
        <a href="admin">Admin Login</a>
    </div>

	<p style="font-size: 18px; font-weight: bold;">For any queries, Please contact the admin.</p>
</body>
</html>
