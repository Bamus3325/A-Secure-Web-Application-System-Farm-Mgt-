<style>
body {
    margin: 0;
    font-family: Arial, sans-serif;
    height: 100vh;
    background-image: url('otpp.png'); 
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
}

.login-container {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100%;
}

.login-box {
    background-color: rgba(255, 255, 255, 0.9); /* Slightly transparent white */
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.2);
    width: 300px;
    text-align: center;
}

h2 {
    margin-bottom: 20px;
    color: #333;
}

.input-group {
    margin-bottom: 15px;
    text-align: left;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #333;
}

input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.login-btn {
    width: 100%;
    padding: 10px;
    border: none;
    border-radius: 5px;
    background-color: #5cb85c;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.login-btn:hover {
    background-color: #4cae4c;
}
</style>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<?php
session_start(); 
							if(isset($_POST['submit'])){

								include 'includes/dbconnection.php';
								
								$otp = mysqli_real_escape_string($con, $_POST['otp']);

								if($_SESSION['otp'] == $otp){
								echo "<script> window.location='dashboard.php'; </script>";

							}else{
								echo "<div class='alert alert-danger'>OTP is Incorrect</div>";

							}
						}
						?>
    <div class="login-container">
        <div class="login-box">
            <h2>Enter OTP Sent to Your Email</h2>
            <form method="POST" action="">
                <div class="input-group">
                    <label for="username">Enter OTP:</label>
                    <span class="fa fa-envelope" aria-hidden="true"></span>
                            <input type="password" name="otp" maxlength="6" placeholder="Enter OTP" required="">
                </div>
                <button type="submit" class="login-btn" name="submit">Confirm
                OTP</button><br><br>
                <a href="index.php" class="login-btn">Home</a>
            </form>
        </div>
    </div>
</body>
</html>
