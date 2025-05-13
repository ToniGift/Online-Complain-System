<!--A Design by W3layouts
Author: W3layout
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/
-->
<!DOCTYPE html>
<html lang="en">
<head>
<title>Complaint system</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Merit Responsive web template, Bootstrap Web Templates, Flat Web Templates, Android Compatible web template, 
Smartphone Compatible web template, free webdesigns for Nokia, Samsung, LG, SonyEricsson, Motorola web design" />
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ window.scrollTo(0,1); } </script>
<!-- css -->
<link href="css/bootstrap.css" rel="stylesheet" type="text/css" media="all" />
<link rel="stylesheet" href="css/style.css" type="text/css" media="all" />
<link href="css/font-awesome.css" rel="stylesheet">		<!-- font-awesome icons -->
<link href="alertify/alertify.min.css" rel="stylesheet">		<!-- font-awesome icons -->

<!--// css -->
<!-- font -->
<link href="//fonts.googleapis.com/css?family=Montserrat+Alternates:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Libre+Franklin:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
<link href="//fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i,800,800i" rel="stylesheet">
<!-- //font -->
<script src="js/jquery-1.11.1.min.js"></script>
<script src="js/bootstrap.js"></script>
<script src="alertify/alertify.min.js"></script>
	
	<!-- start-smooth-scrolling -->
			<script type="text/javascript" src="js/move-top.js"></script>
			<script type="text/javascript" src="js/easing.js"></script>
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
			<img src="images/logowsg.png" alt="Description of image">
						<!-- <ul>
							
							<li><i class="fa fa-phone" aria-hidden="true"></i> +48-573884647</li>
							<li><i class="fa fa-envelope-o" aria-hidden="true"></i> <a href="mailto:info@example.com">info@wsg.byd.pl</a></li>
						</ul> -->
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
						<h1><a class="navbar-brand" href="index.php"><i class="fa fa-graduation-cap" aria-hidden="true"></i><span>Online Complaint  System</span></a></h1>

						</div>
						<ul class="agile_forms">
							<li><a class="active" href="login/" data-toggle="modal" data-target=""><i class="fa fa-sign-in" aria-hidden="true"></i> Sign In</a> </li>
							<li><a class="active scroll" href="#about"><i class="fa fa-sign-in" aria-hidden="true"></i> Guest</a> </li>
						</ul>
						<!-- Collect the nav links, forms, and other content for toggling -->
						<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
							<nav>
								<ul class="nav navbar-nav">
									<li class="active"><a href="index.php" class="hvr-underline-from-center">Home</a></li>
									<li><a href="#about"  class="scroll hvr-underline-from-center"> Contact Us </a></li>
								</ul>
							</nav>

						</div>
					</nav>	
					
			<div class="clearfix"> </div> 
</div> 
	<div class="banner">
		<h3>The best learning institutions</h3>
		<h2 class="test">Welco Of Economy Bydgoszcz (WSG) </h2>
		<p>Talk, lets listen</p>
		
	</div>
</div>
<!-- About -->
	<div id="about" class="about">
	<div class="container">
	<div class="w3-about-head">
		<h3>Contact Us</h3>
		</div>
		<div class="w3-agileitsline">
		<h3>Welcome to <span>"University Of Economy Bydgoszcz"</span> where we hear you talk and we listen. </h3>
		<p>Accustom yourself with the simple environment</p> 
		</div>
			
	

			</div>
			<div class="col-md-3 "></div>
			<div class="col-md-6 w3-edu-online-form w3_mail_grids">
			<h3>Guest Contact Form</h3>
			
			<form action="#" method="post">
				<?php
				include 'db/conn.php';
				if(isset($_POST['submit'])){
					$name=$_POST['name'];
					$email=$_POST['email'];
					$phone=$_POST['phone'];
					$cat=$_POST['cat'];
					$msg=$_POST['msg'];
					
					$query="INSERT INTO guest VALUES (null,'$name','$email','$phone','$cat','$msg')";
					$result=$conn->query($query);
					if($result){
						echo '<script type="text/javascript">
							
					alert("Complaint Logged")
				</script>';
					}
					else{
						echo '<div class="alert alert-danger">Something went wrong</div>';
					}
				}
				?>

				<div class="w3_agile_mail_grid">
					<input type="text" placeholder="Your Name"  name='name' required="">
					<input type="email" placeholder="Your Email" name='email' required="">
					<input type="tel" placeholder="Your Phone Number" name='phone' required="">
					<select id="category1" required="" name='cat'>
						<option value="">Complaint Type*</option>
						<option value="Enquiry">Enquiry</option>
						<option value="Admission">Admission</option>
						<option value="Registration">Registration</option>
						<option value="Career Guidance">Career Guidance</option>
					</select>

					<textarea placeholder="Your Message" name='msg' required=""></textarea>
					<button class='btn btn-success' name="submit">Submit</button>
				</div>
			</form>

			</div>
			<div class="clearfix"></div>
			
	</div>
	</div>
	
<!-- coureses online -->	
	<!-- footer-top -->	
	<div class="footer-top">
		<div class="container">
		<div class="w3-edu-footer-grids foot-left1">
			<div class="col-md-4 foot-left">
				<h3>About Us</h3>
			
				<p>Complaint Handling.</p>
			</div>
			<div class="col-md-4 foot-left">
					<h3>Get In Touch</h3>
					<p>University Of Economy Bydgoszcz </p>
				
						<div class="contact-btm">
							<i class="fa fa-map-marker" aria-hidden="true"></i> 
							<p>Bydgoszcz</p>
							
							
						</div>
						<div class="contact-btm">
							<i class="fa fa-phone" aria-hidden="true"></i>
							<p>+48-573884647</p>
						<div class="contact-btm">
						</div>
							<span class="fa fa-envelope-o" aria-hidden="true"></span>
							<p><a href="mailto:example@email.com">info@wsg.byd.pl</a></p>
						</div>
						<div class="clearfix"></div>

			</div>
			<div class="col-md-4 foot-left">
			
			</div>
				<div class="clearfix"></div>
		</div>

		</div>
	</div>
<!-- /footer-top -->							

<!-- footer -->
			<div class="copy-right">
				<p>&copy; 2025 Merit. All rights reserved | Design by  ToniGift</a></p>
			</div>
			
<!-- //footer -->
			<!--  countdown-js -->  
	<script type="text/javascript" src=" js/moment.js"></script>
	<script type="text/javascript" src=" js/moment-timezone-with-data.js"></script>
	<script type="text/javascript" src="js/timer.js"></script>
	<!-- //countdown-js -->   
									
	<!--light-box-files -->
<script src="js/jquery.chocolat.js"></script>
<link rel="stylesheet" href="css/chocolat.css" type="text/css" media="screen">
<!--//light-box-files -->
		<script type="text/javascript">
		$(function() {
			$('.gallery a').Chocolat();
		});
		</script>
<!-- //js -->
<script type="text/javascript" src="js/numscroller-1.0.js"></script>
<script src="js/particles.js"></script>

<!-- text-effect -->
		<script type="text/javascript" src="js/jquery.transit.js"></script> 
		<script type="text/javascript" src="js/jquery.textFx.js"></script> 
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
<script src="js/SmoothScroll.min.js"></script>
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