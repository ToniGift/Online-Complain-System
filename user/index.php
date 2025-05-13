<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>Complaint System</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Merit Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- css -->
<link href="../css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="../css/style.css" type="text/css" media="all" />
<link href="../css/font-awesome.css" rel="stylesheet">		<!-- font-awesome icons -->

<!--// css -->
<!-- font -->
<link href="//fonts.googleapis.com/css?family=Montserrat+Alternates:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Libre+Franklin:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
<!-- //font -->
<script src="../js/jquery-1.11.1.min.js"></script>
<script src="../js/bootstrap.js"></script>
	
	<!-- start-smooth-scrolling -->
			<script type="text/javascript" src="../js/move-top.js"></script>
			<script type="text/javascript" src="../js/easing.js"></script>
			<script type="text/javascript">
				jQuery(document).ready(function($) {
					$(".scroll").click(function(event){		
					event.preventDefault();
					$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
				});
			});
			</script>
	<!-- //start-smoth-scrolling -->
		<!-- here stars scrolling icon -->
	<script type="text/javascript">
		$(document).ready(function() {
			/*
				var defaults = {
				containerID: 'toTop', // fading element id
				containerHoverID: 'toTopHover', // fading element hover id
				scrollSpeed: 1200,
				easingType: 'linear' 
				};
			*/
								
			$().UItoTop({ easingType: 'easeOutQuart' });
								
			});
	</script>
</head>
<body>
<div class="w3-banner-edu">
	<div class="agileits_top_menu">

   <div class="w3l_header_left">
				<ul>
					
					<img src="../images/logowsg.png" alt="Description of image">
					<!-- <li><i class="fa fa-phone" aria-hidden="true"></i> +48-573884647</li>
					<li><i class="fa fa-envelope-o" aria-hidden="true"></i> <a href="mailto:info@example.com">info@wsg.byd.pl</a></li> -->
				</ul>
			</div>
			<div class="w3l_header_right">
				<div class="w3ls-social-icons text-left">
					<a class="facebook" href="#"><i class="fa fa-facebook"></i></a>
					<a class="twitter" href="#"><i class="fa fa-twitter"></i></a>
					<a class="pinterest" href="#"><i class="fa fa-pinterest-p"></i></a>
					<a class="linkedin" href="#"><i class="fa fa-linkedin"></i></a>
				</div>
			</div>
			<div class="clearfix"> </div>
		</div>
   <div class="agileits_w3layouts_banner_nav">
			<nav class="navbar navbar-default">
				<div class="navbar-header navbar-left">
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
						<span class="sr-only">Toggle navigation</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
				<h1><a class="navbar-brand" href="index.html"><i class="fa fa-graduation-cap" aria-hidden="true"></i><span>Online Complaint System</span></a></h1>

				</div>
				 <ul class="agile_forms">
					<li><a class="active" href="" data-toggle="modal" data-target=""><i class="fa fa-user" aria-hidden="true"></i> <?php echo $_SESSION['student_id']?></a> </li>
					<!-- <li><a class="active" href="logout.php" data-toggle="modal" data-target=""><i class="fa fa-sign-in" aria-hidden="true"></i>Logout</a> </li> -->
					<a href="logout.php" class="active"><button>logout</button></a>
				</ul>
				<!-- Collect the nav links, forms, and other content for toggling -->
				<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
					<nav>
						<?php
						include 'header.php';
						?>
					</nav>

				</div>
			</nav>	
</div>
	<div class="clearfix"> </div> 
<div class="container" style="margin-top: 30px;">
		<form action="" method="post">
			<div class="row">
				<div class="col-md-3"></div>
				<div class="col-md-6">
					<?php
						include '../db/conn.php';
						if(isset($_POST['log'])){
							date_default_timezone_set('Europe/London');
							$c_title=$_POST['c_title'];
							$c_type=$_POST['c_type'];
							$c_body=$_POST['c_body'];
							$user=$_SESSION['student_id'];
							$date=date('l/d/m/Y');
							$time=date('h:ia');
							if(empty($c_title) || empty($c_body)){
								echo '<div class="alert alert-danger">some values are empty</div>';
							}
							
							elseif($c_type=='--Select Complain Type--'){
								echo '<div class="alert alert-danger">Select option is default</div>';
							}
							else{
						$query="INSERT INTO complaint_log VALUES (null,'$user','$c_title','$c_type','$c_body','open','awaiting reply','administator','$date','$time')";
						$result=$conn->query($query);
						
						if($result){
							echo '<div class="alert alert-success">Complaint logged Successfully</div>';
						}
						else{
							echo '<div class="alert alert-danger">Error occurred</div>';
						}
						}
					}
						?>
					<div class="form-group">
					<label style="color:white">Complaint Title</label>
					<input type="" class='form-control' name="c_title">
					</div>
					<div class="form-group">
					<label style="color:white">Complaint Type</label>
					<select class="form-control" name='c_type'>
						<option selected class="form-control">--Select Complain Type--</option>
						<option class="form-control">Administrative</option>
						<option lass="form-control">Departmental</option>
						<option class="form-control">General Complain</option>
						<option class="form-control">SUG Issues</option>
					</select>
					</div>
					<div class="form-group">
					<label style="color:white">Message Body</label>
					<textarea style="height: 320px;" class="form-control" name="c_body"></textarea>
					</div>
					<button class="btn btn-success btn-lg pull-right" name="log">Log Complain</button>
				</div>
				<div class="col-md-3"></div>
			</div>
		</form>
	</div>	


<!-- footer -->
			<?php include 'footer.html' ?>
			
<!-- //footer -->
			<!--  countdown-js -->  
	<script type="text/javascript" src=" ../js/moment.js"></script>
	<script type="text/javascript" src=" ../js/moment-timezone-with-data.js"></script>
	<script type="text/javascript" src="../js/timer.js"></script>
	<!-- //countdown-js -->   
									
	<!--light-box-files -->
<script src="../js/jquery.chocolat.js"></script>
<link rel="stylesheet" href="../css/chocolat.css" type="text/css" media="screen">
<!--//light-box-files -->
		<script type="text/javascript">
		$(function() {
			$('.gallery a').Chocolat();
		});
		</script>
<!-- //js -->
<script type="text/javascript" src="../js/numscroller-1.0.js"></script>
<script src="../js/particles.js"></script>

<!-- text-effect -->
		<script type="text/javascript" src="../js/jquery.transit.js"></script> 
		<script type="text/javascript" src="../js/jquery.textFx.js"></script> 
		<script type="text/javascript">
			$(document).ready(function() {
					$('.test').textFx({
						type: 'fadeIn',
						iChar: 100,
						iAnim: 1000
					});
			});
		</script>
<!-- //text-effect -->
<script src="../js/SmoothScroll.min.js"></script>
	<script type="text/javascript">
		/* init Jarallax */
		$('.jarallax').jarallax({
			speed: 0.5,
			imgWidth: 1366,
			imgHeight: 768
		})
	</script>
<script type="text/javascript">
					jQuery(document).ready(function($) {
						$(".scroll").click(function(event){		
							event.preventDefault();
							$('html,body').animate({scrollTop:$(this.hash).offset().top},1000);
						});
					});
				</script>

<!-- smooth scrolling -->
	<script type="text/javascript">
		$(document).ready(function() {
		/*
			var defaults = {
			containerID: 'toTop', // fading element id
			containerHoverID: 'toTopHover', // fading element hover id
			scrollSpeed: 1200,
			easingType: 'linear' 
			};
		*/								
		$().UItoTop({ easingType: 'easeOutQuart' });
		});
	</script>
	<a href="#home" id="toTop" style="display: block;"> <span id="toTopHover" style="opacity: 1;"> </span></a>
<!-- //smooth scrolling -->

</body>
</html>
<!-- livezilla.net PLACE SOMEWHERE IN BODY -->
<script type="text/javascript" id="20803717bf274c582f30f80916c596d3" src="http://localhost/sfs/livezilla/script.php?id=20803717bf274c582f30f80916c596d3" defer></script>
<!-- livezilla.net PLACE SOMEWHERE IN BODY -->