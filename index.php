<?php
session_start();
error_reporting(1);
include('includes/dbconnection.php');
// if(isset($_POST['login']))
// {
//     $username=$_POST['username'];
//     $password=md5($_POST['password']);
//     $sql ="SELECT * FROM tbladmin WHERE Email=:username and Password=:password";
//     $query=$dbh->prepare($sql);
//     $query-> bindParam(':username', $username, PDO::PARAM_STR);
//     $query-> bindParam(':password', $password, PDO::PARAM_STR);
//     $query-> execute();
//     $results=$query->fetchAll(PDO::FETCH_OBJ);
//     if($query->rowCount() > 0)
//     {
//         foreach ($results as $result) 
//         {
//             $_SESSION['odmsaid']=$result->ID;
//             $_SESSION['login']=$result->username;
//             $_SESSION['names']=$result->FirstName;
//             $_SESSION['permission']=$result->AdminName;
//             $_SESSION['companyname']=$result->CompanyName;
//             $get=$result->Status;
//         }
//         $aa= $_SESSION['odmsaid'];
//         $sql="SELECT * from tbladmin  where ID=:aa";
//         $query = $dbh -> prepare($sql);
//         $query->bindParam(':aa',$aa,PDO::PARAM_STR);
//         $query->execute();
//         $results=$query->fetchAll(PDO::FETCH_OBJ);
//         $cnt=1;
//         if($query->rowCount() > 0)
//         {
//             foreach($results as $row)
//             {            
//                 if($row->Status=="1")
//                 { 
//                  echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";      
//              } else
//              { 
//                 echo "<script>
//                 alert('Your account was disabled Approach Admin');document.location ='index.php';
//                 </script>";
//             }
//         } 
//     } 
// } else{
//     echo "<script>alert('Invalid Details');</script>";
// }
// }
?>
<?php
if (isset($_POST['login'])) {
	$email = mysqli_real_escape_string($con, $_POST['username']);
	$pass = mysqli_real_escape_string($con, $_POST['password']);

	$sql = "SELECT * FROM tbladmin WHERE Email='$email' and Password='$pass'";
	$query = mysqli_query($con, $sql);

	if ($row = mysqli_num_rows($query) > 0) {

		$row = mysqli_fetch_array($query);

		// $_SESSION['email'] = $email;
		$_SESSION['odmsaid'] = $row["ID"];
		$_SESSION['Email'] = $row["Email"];
		$_SESSION['user_type'] = $row["user_type"];
		// $_SESSION['otp'] = $otpp;

		$otpp = rand(100000, 999999);
		$_SESSION['otp'] = $otpp;

		// $mess = "Your Otp is".' '.$otpp	

		$mes = "your otp is" . $otpp;

		$mess = '<style>

								#herobg_white{
									background: #4dc6fb;
								}
								#herobg_light{
									background: #4dc6fb;
								}
								
								h1,h2,h3,h4,h5,h6{
									font-family:tahoma;
									color: #000000;
									margin-top: 0;
									font-weight: 400;
								}
								
								body{
									font-family:tahoma;
									font-weight: 400;
									font-size: 15px;
									line-height: 1.8;
									color: rgba(0,0,0,.4);
									margin: 0; 
									padding: 0 !important;  
									background-color: #f1f1f1;
								}
								
								#hero{
									position: relative;
									z-index: 0;
								}
								
								#hero #text{
									color: rgba(0,0,0,.3);
								}
								#hero #text h2{
									color: #000;
									font-size: 40px;
									margin-bottom: 0;
									font-weight: 400;
									line-height: 1.4;
								}
								#hero #text h3{
									font-size: 24px;
									font-weight: 300;
								}
								#hero #text h2 span{
									font-weight: 600;
									color: #30e3ca;
								}
								
								</style>
								<body width="100%">
								<div style="max-width: 600px; margin: 0 auto;" id="email-container">
								<table align="center" role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="margin: auto;">
								<tr>
								<td valign="middle" id="herobg_white" style="padding: 3em 0 2em 0; background: ##ffffff;">
								<img src="https://www.10duke.com/wp-content/uploads/2019/01/OTP-1-e1650544725265-600x337.png" alt style="width: 300px; max-width: 600px; height: auto; margin: auto; display: block;">
								</td>
								</tr>
								<tr>
								<td valign="middle" id="herobg_light" style="padding: 2em 0 4em 0; background: #4dc6fb;">
								<table>
								<tr>
								<td>
								<div id="text" style="padding: 0 2.5em; text-align: center;">
								<h2 style="padding: 0 2.5em; text-align: center;">Please Verify It You</h2>
								<h3 style="padding: 0 2.5em; text-align: center;">Your One Time Password Is' . ' ' . $otpp . '</h3>
								</td>
								</tr>
								</table>
								</td>
								</tr>
								</body>';

		include 'mail-otp.php';

		$sql = "UPDATE tbladmin SET otp='$otpp', message='$mes' WHERE Email='$email'";
		$query = mysqli_query($con, $sql);

		echo "<script> window.location='otp.php'; </script>";
	} else {
		echo "<div class='alert alert-danger'>Email or Password is Incorrect</div>";
	}
	// echo 'Your Email is: '.$email.' and Password is: '.$pass;
}
?>
<!DOCTYPE html>
<html lang="en">
<?php @include("includes/head.php"); ?>

<body>
	<div id="loading"></div>
	<div id="page">
	</div>
	<div class="container-scroller">
		<div class="container-fluid page-body-wrapper full-page-wrapper">
			<div class="content-wrapper d-flex align-items-center auth p-0">
				<div class="row flex-grow  p-0">
					<div class="col-lg-6 mx-auto  p-0">
						<div class="auth-form-light text-left p-5">
							<div align="center">
								<h2>Design and Implementation of Secure Web Application Development System<br>(A case
									study of Yammfy Farm Ltd)</h2>
							</div>
							<div align="center">
								<img style="height: 125px;" class="img-avatar mb-3"
									src="assets/img/companyimages/logo.jpg" alt="">
							</div>
							<form role="form" id="" method="post" enctype="multipart/form-data"
								class="col-md-8 mx-auto">
								<div class="form-group first">
									<label>Email</label>
									<input type="text" class="form-control form-control-lg" name="username"
										id="exampleInputEmail1" placeholder="Email" required>
								</div>
								<div class="form-group last">
									<label>Password</label>
									<input type="password" name="password" class="form-control form-control-lg"
										id="exampleInputPassword1" placeholder="Password" required>
								</div>
								<div class="mt-3">
									<button name="login" class="btn btn-block btn-lg font-weight-medium auth-form-btn"
										style="background-color: #d62108; color: white;">SIGN IN</button>
								</div>
								<div class="text-center mt-4 font-weight-light">
									<a href="#" class="text-primary">
										Forgot Password
									</a>
								</div>
							</form>
						</div>
					</div>
					<div class="col-md-6 p-0">
						<div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
							<div class="carousel-inner">
								<div class="carousel-item active">
									<img class="d-block w-100"
										src="https://media.istockphoto.com/photos/hens-in-the-henhouse-picture-id479986424?k=20&m=479986424&s=612x612&w=0&h=6INWCg7rK8XNKbtLle_WFYVKuQfR2waRJW3YRjqCUSk="
										alt="First slide">
								</div>
								<div class="carousel-item">
									<img class="d-block w-100"
										src="https://cdn.britannica.com/03/503-050-AEC26FB3/hens-egg-production-White-Leghorn-layer-house.jpg"
										alt="Second slide">
								</div>
							</div>
							<a class="carousel-control-prev" href="#carouselExampleControls" role="button"
								data-slide="prev">
								<span class="carousel-control-prev-icon" aria-hidden="true"></span>
								<span class="sr-only">Previous</span>
							</a>
							<a class="carousel-control-next" href="#carouselExampleControls" role="button"
								data-slide="next">
								<span class="carousel-control-next-icon" aria-hidden="true"></span>
								<span class="sr-only">Next</span>
							</a>
						</div>
					</div>
				</div>
			</div>

		</div>

	</div>

	<?php @include("includes/foot.php"); ?>

	<script>
		function onReady(callback) {
			var intervalID = window.setInterval(checkReady, 1000);

			function checkReady() {
				if (document.getElementsByTagName('body')[0] !== undefined) {
					window.clearInterval(intervalID);
					callback.call(this);
				}
			}
		}

		function show(id, value) {
			document.getElementById(id).style.display = value ? 'block' : 'none';
		}

		onReady(function() {
			show('page', true);
			show('loading', false);
		});
	</script>