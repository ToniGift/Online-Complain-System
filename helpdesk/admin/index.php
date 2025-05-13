<?php
session_start();
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Admin Panel| Login</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Modern Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
 <!-- Bootstrap Core CSS -->
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- jQuery -->
<script src="js/jquery.min.js"></script>
<!----webfonts--->
<link href='http://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900' rel='stylesheet' type='text/css'>
<!---//webfonts--->  
<!-- Bootstrap Core JavaScript -->
<script src="js/bootstrap.min.js"></script>
</head>
<body id="login">
  <div class="login-logo">
    
  </div>
  <h2 class="form-heading">Admin login</h2>
  <div class="app-cam">
	  <form method="post" action="">
      <?php
      include '../db/conn.php';
      if(isset($_POST['submit'])){
      $username=$conn->real_escape_string($_POST['username']);
      $password=$conn->real_escape_string($_POST['password']);
      $query="SELECT * FROM admin_user WHERE username='$username' AND password='$password'";
      $result=$conn->query($query);
      $row=$result->num_rows;
      $row2=$result->fetch_assoc();
      if($row>0){
        header('location: dashboard.php');
        $_SESSION['admin_id']=$row['admin_id'];
        $_SESSION['username']=$username;
      }
      else{
        echo '<div class="alert alert-danger"><strong>Invalid!</strong> username or password</div>';
      }
    }
      ?>
		<input type="text" class="text" name='username' value="Username" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = '';}">
		<input type="password" name='password' value="Password" onfocus="this.value = '';" onblur="if (this.value == '') {this.value = 'Password';}">
		<div class="submit"><input type="submit" name='submit' onclick="myFunction()" value="Login"></div>
	</form>
  </div>
   <div class="copy_layout login">
      <p>Copyright &copy; 2018. All Rights Reserved | Design by Zealarax Technologies</a> </p>
   </div>
</body>
</html>
