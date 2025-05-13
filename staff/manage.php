<?php
session_start();
include '../db/conn.php'; 
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Staff | Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Modern Responsive web template, Bootstrap Web Templates, Flat Web Templates, Andriod Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyErricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
 <!-- Bootstrap Core CSS -->
<link href="css/bootstrap.min.css" rel='stylesheet' type='text/css' />
<!-- Custom CSS -->
<link href="css/style.css" rel='stylesheet' type='text/css' />
<!-- Graph CSS -->
<link href="css/lines.css" rel='stylesheet' type='text/css' />
<link href="css/font-awesome.css" rel="stylesheet"> 
<!-- jQuery -->
<script src="js/jquery.min.js"></script>
<!----webfonts--->
<link href='http://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700,900' rel='stylesheet' type='text/css'>
<!---//webfonts--->  
<!-- Nav CSS -->
<link href="css/custom.css" rel="stylesheet">
<!-- Metis Menu Plugin JavaScript -->
<script src="js/metisMenu.min.js"></script>
<script src="js/custom.js"></script>

<!-- Graph JavaScript -->
<script src="js/d3.v3.js"></script>
<script src="js/rickshaw.js"></script>
</head>
<body>
<div id="wrapper">
<?php
include 'header.php';
?>
    <div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-6">
      <form method="post" action="">
      <h2>Manage your details</h2>
      <?php
        if(isset($_POST['change'])){
        include '../db/conn.php';
        $old=$_POST['old'];
        $new=$_POST['new'];
        $c_new=$_POST['c_new'];
        $user=$_SESSION['staff_id'];
        $query="SELECT password FROM staff WHERE staff_id='$user'";
        $result=$conn->query($query);
        $row=$result->fetch_assoc();
        if($row['password']==$old){
          $query="UPDATE staff SET password='$new' WHERE staff_id='$user'";
          $result=$conn->query($query);
          if($result){
            echo '<div class="alert alert-success">successful</div>';
          }
          else{
            echo '<div class="alert alert-danger">something went wrong</div>';
          }
        }
        else{
          echo '<div class="alert alert-danger">Password dont match</div>';
        }
      }
        ?>
      <div class="form-group">
      <label>Old Password</label>
      <input type="password" name="old" class='form-control1' >
      </div>
      <div class="form-group">
      <label>password</label>
      <input type="password" name="new" class='form-control1' >
      </div>
      <div class="form-group">
      <label>new password</label>
      <input type="password" name="c_new" class='form-control1' >
      </div>
      <button name='change' class="btn btn-warning">Change Password</button>
      </form>
    </div>
    <div class="clearfix"> </div>
      </div>
      
		<?php
        include 'footer.html';
        ?>
       </div>
      <!-- /#page-wrapper -->
   </div>
    <!-- /#wrapper -->
    <!-- Bootstrap Core JavaScript -->
    <script src="js/bootstrap.min.js"></script>
</body>
</html>
