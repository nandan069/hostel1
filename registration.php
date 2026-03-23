<?php
session_start();
include('includes/config.php');
if(isset($_POST['submit']))
{
$regno=$_POST['regno'];
$fname=$_POST['fname'];
$mname=$_POST['mname'];
$lname=$_POST['lname'];
$gender=$_POST['gender'];
$contactno=$_POST['contact'];
$email=$_POST['email'];
$password=$_POST['password'];

$result ="SELECT count(*) FROM userRegistration WHERE email=? || regNo=?";
$stmt = $mysqli->prepare($result);
$stmt->bind_param('ss',$email,$regno);
$stmt->execute();
$stmt->bind_result($count);
$stmt->fetch();
$stmt->close();

if($count>0)
{
    echo "<script>alert('Registration number or email id already registered.');</script>";
} 
else 
{
    $query="INSERT INTO userRegistration(regNo,firstName,middleName,lastName,gender,contactNo,email,password) VALUES(?,?,?,?,?,?,?,?)";
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('sssssiss',$regno,$fname,$mname,$lname,$gender,$contactno,$email,$password);
    $stmt->execute();
    echo "<script>alert('Student Successfully registered');</script>";
}
}
?>

<!doctype html>
<html lang="en" class="no-js">
<head>
    <meta charset="UTF-8">
    <title>Student Registration</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">

    <style>
    body {
        background-image: url('img/bgimage.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        height: 100vh;;
		
    }
    .center-container {
		padding: 5px;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 50vh;
    }
    .panel {
        background: rgb(255, 255, 255);
        border-radius: 15px;
        padding: 30px 40px;
        box-shadow: 0px 0px 15px rgba(0,0,0,0.3);
        width: 550px;
        max-width: 600px;
    }
    .form-group {
        display: flex;
        align-items: center;
        margin-bottom: 15px;
    }
    .form-group label {
        flex: 0 0 40%;
        text-align: left;
        font-weight: bold;
    }
    .form-group input,
    .form-group select {
        flex: 0 0 60%;
        padding: 3px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }
    .button-group {
        text-align: center;
        margin-top: 20px;
    }
    h2.page-title {
        color: white;
        text-align: center;
		font-size: 40px;
		font-weight: bold;
        margin-top: 100px;
        text-shadow: 2px 2px 4px #000;
    }
    </style>

    <script type="text/javascript" src="js/jquery-1.11.3-jquery.min.js"></script>
    <script type="text/javascript">
    function valid()
    {
        if(document.registration.password.value != document.registration.cpassword.value)
        {
            alert("Password and Confirm Password do not match!");
            document.registration.cpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</head>

<body>

    <h2 class="page-title">User Registration</h2>

    <div class="center-container">
        <form method="post" action="" name="registration" onSubmit="return valid();" class="form-horizontal">

            <div class="panel">

                <div class="form-group">
                    <label>Registration No:</label>
                    <input type="text" name="regno" id="regno" required onBlur="checkRegnoAvailability()">
                </div>
                <span id="user-reg-availability" style="font-size:12px;"></span>

                <div class="form-group">
                    <label>First Name:</label>
                    <input type="text" name="fname" id="fname" required>
                </div>

                <div class="form-group">
                    <label>Middle Name:</label>
                    <input type="text" name="mname" id="mname">
                </div>

                <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="lname" id="lname" required>
                </div>

                <div class="form-group">
                    <label>Gender:</label>
                    <select name="gender" required>
                        <option value="">Select Gender</option>
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                        <option value="others">Others</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Contact No:</label>
                    <input type="text" name="contact" id="contact" required>
                </div>

                <div class="form-group">
                    <label>Email id:</label>
                    <input type="email" name="email" id="email" required onBlur="checkAvailability()">
                </div>
                <span id="user-availability-status" style="font-size:12px;"></span>

                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" id="password" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password:</label>
                    <input type="password" name="cpassword" id="cpassword" required>
                </div>

                <div class="button-group">
                    <button class="btn btn-secondary" type="reset">Reset</button>
                    <input type="submit" name="submit" value="Register" class="btn btn-primary">
                </div>
                <a href="login.php">Already Registered</a>
            </div>

        </form>
    </div>

    <script>
    function checkAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data: 'emailid=' + $("#email").val(),
            type: "POST",
            success: function(data) {
                $("#user-availability-status").html(data);
                $("#loaderIcon").hide();
            },
            error: function() {
                event.preventDefault();
                alert('error');
            }
        });
    }

    function checkRegnoAvailability() {
        $("#loaderIcon").show();
        jQuery.ajax({
            url: "check_availability.php",
            data: 'regno=' + $("#regno").val(),
            type: "POST",
            success: function(data) {
                $("#user-reg-availability").html(data);
                $("#loaderIcon").hide();
            },
            error: function() {
                event.preventDefault();
                alert('error');
            }
        });
    }
    </script>

</body>
</html>
