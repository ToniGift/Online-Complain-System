<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<title>View Complaint System</title>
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
				<h1><a class="navbar-brand" href="index.php"><i class="fa fa-graduation-cap" aria-hidden="true"></i><span>Online Complaint System</span></a></h1>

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
	<link rel="stylesheet" type="text/css" href="../datatable/datatable.min.css">
	<script type="text/javascript" src="../datatable/datatables.min.js"></script>
	<script type="text/javascript">
		$(document).ready( function () {
    		$('#table').DataTable();
		} );	
	</script>
	<div class="container" style="margin-top: 50px;">
		<form action="" method="post">
			<style type="text/css">
				table{
					border-color: #00A0E3 !important;
				}
				tr:nth-child(even){
					background-color: #00A0E3;
				}
			</style>
			<table class="table table-bordered" id='table'>
				<thead style="background-color: white; color:#1ed88b; font-weight: bold">
					<tr>
						<td>#</td>
						<td>Title</td>
						<td>Type</td>
						<td>status</td>
						<td>Assigned To</td>
						<td>Date</td>
						<td>Time</td>
						<td>Action</td>
					</tr>
				</thead>

				<tbody>
					<?php
						include '../db/conn.php';
						$my_id=$_SESSION['student_id'];
						$query="SELECT * FROM complaint_log WHERE student_id='$my_id'";
						$result=$conn->query($query);
						while($row=$result->fetch_assoc()){
							if($row['reply']=='awaiting reply'){
								$a='Awaiting Reply';
								$b='false';
							}
							else{
								$a='Read Message';
								$b='true';
							}
							echo '<tr>
						<td>'.'#WSGCOMP00'.$row["c_id"].'</td>
						<td>'.$row["c_title"].'</td>
						<td>'.$row["c_type"].'</td>
						<td>'.$row["status"].'</td>
						<td>'.$row["assigned_staff"].'</td>
						<td>'.$row["date_logged"].'</td>
						<td>'.$row["time_logged"].'</td>
						<td><a href="view.php?id='.$row["c_id"].'" id="btn" class="btn btn-default"><span><i class="fa fa-eye"></i></i></span>'.$a.'</a></td>
					</tr>';
						}
						?>
					
					
				</tbody>
			</table>
		</form>
	</div>						

<!-- footer -->
			<?php include 'footer.html' ?>
			
<!-- //footer -->
<!-- datatable -->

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