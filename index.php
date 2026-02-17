<!--A Design by W3layouts
Author: W3layout
Author URL: http://w3layouts.com
License: Creative Commons Attribution 3.0 Unported
License URL: http://creativecommons.org/licenses/by/3.0/ -->


<?php
// Language configuration
session_start();

// Set default language if not set
if (!isset($_SESSION['language'])) {
    $_SESSION['language'] = 'en';
}

// Handle language switching
if (isset($_GET['lang'])) {
    $allowed_languages = ['en', 'pl', 'uk'];
    if (in_array($_GET['lang'], $allowed_languages)) {
        $_SESSION['language'] = $_GET['lang'];
    }
}

$current_language = $_SESSION['language'];

// Language configurations
$languages = [
    'en' => [
        'name' => 'English',
        'flag_image' => 'images/uk.jpg',
        'code' => 'en'
    ],
    'pl' => [
        'name' => 'Polski',
        'flag_image' => 'images/pl.jpg',
        'code' => 'pl'
    ],
    'uk' => [
        'name' => 'Українська',
        'flag_image' => 'images/ua.jpg',
        'code' => 'uk'
    ]
];

// Translations
$translations = [
    'en' => [
        'complaint_system' => 'Online Complaint System',
        'sign_in' => 'Sign In',
        'guest' => 'Guest',
        'home' => 'Home',
        'contact_us' => 'Contact Us',
        'best_learning' => 'The best learning institutions',
        'welcome_wsg' => 'Welcome to University of Economy Bydgoszcz (WSG)',
        'talk_listen' => 'Talk, lets listen',
        'welcome_to' => 'Welcome to',
        'university_name' => 'University Of Economy Bydgoszcz',
        'hear_you' => 'where we hear you talk and we listen.',
        'simple_environment' => 'Accustom yourself with the simple environment',
        'guest_contact_form' => 'Guest Contact Form',
        'your_name' => 'Your Name',
        'your_email' => 'Your Email',
        'your_phone' => 'Your Phone Number',
        'complaint_type' => 'Complaint Type*',
        'enquiry' => 'Enquiry',
        'admission' => 'Admission',
        'registration' => 'Registration',
        'career_guidance' => 'Career Guidance',
        'your_message' => 'Your Message',
        'submit' => 'Submit',
        'about_us' => 'About Us',
        'complaint_handling' => 'Complaint Handling.',
        'get_in_touch' => 'Get In Touch',
        'higher_school' => 'Higher School Of Economy',
        'complaint_logged' => 'Complaint Logged'
    ],
    'pl' => [
        'complaint_system' => 'system skarg online',
        'sign_in' => 'Zaloguj się',
        'guest' => 'Gość',
        'home' => 'Strona główna',
        'contact_us' => 'Skontaktuj się z nami',
        'best_learning' => 'Najlepsze instytucje edukacyjne',
        'welcome_wsg' => 'Witamy w Wyższej Szkole Gospodarki w Bydgoszczy (WSG)',
        'talk_listen' => 'Mów, będziemy słuchać',
        'welcome_to' => 'Witamy w',
        'university_name' => 'Wyższa Szkoła Gospodarki w Bydgoszczy',
        'hear_you' => 'gdzie słuchamy tego, co masz do powiedzenia.',
        'simple_environment' => 'Przyzwyczaj się do prostego środowiska',
        'guest_contact_form' => 'Formularz kontaktowy dla gości',
        'your_name' => 'Twoje imię',
        'your_email' => 'Twój email',
        'your_phone' => 'Twój numer telefonu',
        'complaint_type' => 'Typ skargi*',
        'enquiry' => 'Zapytanie',
        'admission' => 'Przyjęcie',
        'registration' => 'Rejestracja',
        'career_guidance' => 'Doradztwo zawodowe',
        'your_message' => 'Twoja wiadomość',
        'submit' => 'Wyślij',
        'about_us' => 'O nas',
        'complaint_handling' => 'Obsługa skarg.',
        'get_in_touch' => 'Skontaktuj się',
        'higher_school' => 'Wyższa Szkoła Gospodarki',
        'complaint_logged' => 'Skarga została zarejestrowana'
    ],
    'uk' => [
        'complaint_system' => 'онлайн-система скарг',
        'sign_in' => 'Увійти',
        'guest' => 'Гість',
        'home' => 'Головна',
        'contact_us' => 'Зв\'яжіться з нами',
        'best_learning' => 'Найкращі навчальні заклади',
        'welcome_wsg' => 'Ласкаво просимо до Вищої школи економіки в Бидгощі (WSG)',
        'talk_listen' => 'Говоріть, ми слухаємо',
        'welcome_to' => 'Ласкаво просимо до',
        'university_name' => 'Вища школа економіки в Бидгощі',
        'hear_you' => 'де ми чуємо ваші слова і слухаємо.',
        'simple_environment' => 'Звикайте до простого середовища',
        'guest_contact_form' => 'Контактна форма для гостей',
        'your_name' => 'Ваше ім\'я',
        'your_email' => 'Ваш email',
        'your_phone' => 'Ваш номер телефону',
        'complaint_type' => 'Тип скарги*',
        'enquiry' => 'Запит',
        'admission' => 'Вступ',
        'registration' => 'Реєстрація',
        'career_guidance' => 'Кар\'єрне консультування',
        'your_message' => 'Ваше повідомлення',
        'submit' => 'Відправити',
        'about_us' => 'Про нас',
        'complaint_handling' => 'Обробка скарг.',
        'get_in_touch' => 'Зв\'яжіться',
        'higher_school' => 'Вища школа економіки',
        'complaint_logged' => 'Скаргу зареєстровано'
    ]
];

// Function to get translated text
function translate($key) {
    global $translations, $current_language;
    return isset($translations[$current_language][$key]) ? 
           $translations[$current_language][$key] : $key;
}
?>
<!DOCTYPE html>
<html lang="<?php echo $current_language; ?>">
<head>
<title><?php echo translate('complaint_system'); ?></title>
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
<link href="css/language-switcher.css" rel="stylesheet">		<!-- language switcher styles -->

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
				
			</div>
			<div class="w3l_header_right">
				<!-- Language Switcher Section -->
				<div class="language-switcher">
					<?php foreach ($languages as $lang_code => $lang_info): ?>
						<a href="?lang=<?php echo $lang_code; ?>" 
						   class="language-link <?php echo ($current_language == $lang_code) ? 'active' : ''; ?>">
							<img src="<?php echo $lang_info['flag_image']; ?>" 
								 alt="<?php echo $lang_info['name']; ?> flag" 
								 class="flag-image">
							<span class="lang-code"><?php echo strtoupper($lang_code); ?></span>
						</a>
					<?php endforeach; ?>
				</div>

				<!-- Social Icons Section -->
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
						<h1><a class="navbar-brand" href="index.php"><i class="fa fa-graduation-cap" aria-hidden="true"></i><span><?php echo translate('complaint_system'); ?></span></a></h1>

						</div>
						<ul class="agile_forms">
							<li><a class="active-fa" href="login/" data-toggle="modal" data-target=""><i class="fa fa-sign-in" aria-hidden="true"></i> <?php echo translate('sign_in'); ?></a> </li>
							<li><a class="active-fa scroll" href="#about"><i class="fa fa-sign-in" aria-hidden="true"></i> <?php echo translate('guest'); ?></a> </li>
						</ul>
						<!-- Collect the nav links, forms, and other content for toggling -->
						<div class="collapse navbar-collapse navbar-right" id="bs-example-navbar-collapse-1">
							<nav>
								<ul class="nav navbar-nav">
									<li class="active"><a href="index.php" class="hvr-underline-from-center"><?php echo translate('home'); ?></a></li>
									<li><a href="#about"  class="scroll hvr-underline-from-center"><?php echo translate('contact_us'); ?></a></li>
								</ul>
							</nav>

						</div>
					</nav>	
					
			<div class="clearfix"> </div> 
</div> 
	<div class="banner">
		<h3><?php echo translate('best_learning'); ?></h3>
		<h2 class="test"><?php echo translate('welcome_wsg'); ?></h2>
		<p><?php echo translate('talk_listen'); ?></p>
		
	</div>
</div>
<!-- About -->
	<div id="about" class="about">
	<div class="container-fluid">
	<div class="w3-about-head">
		<h3><?php echo translate('contact_us'); ?></h3>
		</div>
		<div class="w3-agileitsline">
		<h3><?php echo translate('welcome_to'); ?> <span>"<?php echo translate('university_name'); ?>"</span> <?php echo translate('hear_you'); ?> </h3>
		<p><?php echo translate('simple_environment'); ?></p> 
		</div>
			
			</div>
			<div class="col-md-3 "></div>
			<div class="col-md-6 w3-edu-online-form w3_mail_grids">
			<h3><?php echo translate('guest_contact_form'); ?></h3>
			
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
							alert("' . translate('complaint_logged') . '")
						</script>';
					}
					else{
						echo '<div class="alert alert-danger">Something went wrong</div>';
					}
				}
				?>

				<div class="w3_agile_mail_grid">
					<input type="text" placeholder="<?php echo translate('your_name'); ?>"  name='name' required="">
					<input type="email" placeholder="<?php echo translate('your_email'); ?>" name='email' required="">
					<input type="tel" placeholder="<?php echo translate('your_phone'); ?>" name='phone' required="">
					<select id="category1" required="" name='cat'>
						<option value=""><?php echo translate('complaint_type'); ?></option>
						<option value="Enquiry"><?php echo translate('enquiry'); ?></option>
						<option value="Admission"><?php echo translate('admission'); ?></option>
						<option value="Registration"><?php echo translate('registration'); ?></option>
						<option value="Career Guidance"><?php echo translate('career_guidance'); ?></option>
					</select>

					<textarea placeholder="<?php echo translate('your_message'); ?>" name='msg' required=""></textarea>
					<button class='btn btn-primary' name="submit"><?php echo translate('submit'); ?></button>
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
				<h3><?php echo translate('about_us'); ?></h3>
			
				<p><?php echo translate('complaint_handling'); ?></p>
			</div>
			<div class="col-md-4 foot-left">
					<h3><?php echo translate('get_in_touch'); ?></h3>
					<p><?php echo translate('higher_school'); ?></p>
				
						<div class="contact-btm">
							<i class="a fa fa-map-marker" aria-hidden="true"></i> 
							<p><a href="map:">ul. Garbary 2, 85-229 Bydgoszcz</a></p>
							
						</div>
						<div class="contact-btm">
							<i class="fa fa-phone" aria-hidden="true"></i>
							<p><a href="tel:+48-52 567 00 00">52 567 00 00</a></p>
						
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
				<p>&copy; 2025 Merit. All rights reserved | Design by  ToniDev</a></p>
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