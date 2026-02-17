<?php
session_start();

// Define languages with flag images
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

<style>
/* Profile picture styles */
.student-profile-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 20px;
    color: white;
}
.student-profile-pic {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid white;
    object-fit: cover;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    float: left;
    margin-right: 15px;
}

/* Default avatar styles */
.default-avatar {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    border: 3px solid white;
    box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    float: left;
    margin-right: 15px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    font-weight: bold;
    color: white;
    text-transform: uppercase;
    background: linear-gradient(45deg, #FF6B6B, #4ECDC4);
}

.student-info h3 {
    margin: 0;
    color: white;
    font-weight: bold;
}
.student-info p {
    margin: 5px 0;
    opacity: 0.9;
}
.profile-container {
    overflow: hidden;
    padding: 10px 0;
}

/* Language Translator Styles */
.language-translator {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;
}

.language-selector {
    display: flex;
    gap: 8px;
    align-items: center;
}

.lang-flag-btn {
    display: flex;
    align-items: center;
    gap: 5px;
    padding: 6px 10px;
    border: 2px solid transparent;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    border-radius: 6px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 500;
    transition: all 0.3s ease;
    text-decoration: none;
    backdrop-filter: blur(10px);
}

.lang-flag-btn:hover {
    background: rgba(64, 158, 255, 0.3); /* Blue hover effect */
    border-color: rgba(64, 158, 255, 0.5);
    color: white;
    text-decoration: none;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(64, 158, 255, 0.3);
}

.lang-flag-btn.active {
    background: rgba(64, 158, 255, 0.4); /* Blue active state */
    border-color: rgba(64, 158, 255, 0.7);
    color: white;
    box-shadow: 0 2px 8px rgba(64, 158, 255, 0.4);
}

.flag-image {
    width: 20px;
    height: 15px;
    border-radius: 2px;
    object-fit: cover;
    box-shadow: 0 1px 3px rgba(0,0,0,0.3);
}

.lang-name {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

/* Success message styles for different languages */
.alert-success-multilang {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
    font-weight: 500;
    animation: slideInDown 0.5s ease-out;
}

@keyframes slideInDown {
    from {
        transform: translateY(-20px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Google Translate Widget Styling */
.goog-te-banner-frame.skiptranslate {
    display: none !important;
}

body {
    top: 0px !important;
}

.goog-te-gadget {
    display: none;
}

/* Responsive design for language selector */
@media (max-width: 768px) {
    .language-translator {
        justify-content: center;
        margin: 10px 0;
    }
    
    .lang-flag-btn {
        padding: 4px 8px;
        font-size: 10px;
    }
    
    .flag-image {
        width: 16px;
        height: 12px;
    }
}
</style>

<!-- Translation Script -->
<script>
// Translation data
const translations = {
    en: {
        'complaint_system': 'Online Complaint System',
        'submit_complaint': 'Submit New Complaint',
        'complaint_title': 'Complaint Title',
        'complaint_type': 'Complaint Type',
        'select_type': '--Select Complaint Type--',
        'administrative': 'Administrative',
        'departmental': 'Departmental',
        'general_complaint': 'General Complaint',
        'ais_issues': 'AIS Issues',
        'message_body': 'Message Body',
        'message_placeholder': 'Please describe your complaint in detail...',
        'submit_btn': 'Submit Complaint',
        'student_id': 'Student ID',
        'department': 'Department',
        'welcome_msg': 'Welcome to the Online Complaint System',
        'logout': 'Logout',
        'translate': 'Translate',
        'success_message': 'Complaint logged successfully',
        'error_empty': 'Some values are empty',
        'error_select_type': 'Please select a complaint type'
    },
    pl: {
        'complaint_system': 'System Skarg Online',
        'submit_complaint': 'Złóż Nową Skargę',
        'complaint_title': 'Tytuł Skargi',
        'complaint_type': 'Typ Skargi',
        'select_type': '--Wybierz Typ Skargi--',
        'administrative': 'Administracyjna',
        'departmental': 'Wydziałowa',
        'general_complaint': 'Skarga Ogólna',
        'ais_issues': 'Problemy z AIS',
        'message_body': 'Treść Wiadomości',
        'message_placeholder': 'Proszę opisać szczegółowo swoją skargę...',
        'submit_btn': 'Wyślij Skargę',
        'student_id': 'ID Studenta',
        'department': 'Wydział',
        'welcome_msg': 'Witamy w Systemie Skarg Online',
        'logout': 'Wyloguj',
        'translate': 'Przetłumacz',
        'success_message': 'Skarga została pomyślnie zarejestrowana',
        'error_empty': 'Niektóre wartości są puste',
        'error_select_type': 'Proszę wybrać typ skargi'
    },
    uk: {
        'complaint_system': 'Онлайн Система Скарг',
        'submit_complaint': 'Подати Нову Скаргу',
        'complaint_title': 'Назва Скарги',
        'complaint_type': 'Тип Скарги',
        'select_type': '--Оберіть Тип Скарги--',
        'administrative': 'Адміністративна',
        'departmental': 'Факультетська',
        'general_complaint': 'Загальна Скарга',
        'ais_issues': 'Проблеми з AIS',
        'message_body': 'Текст Повідомлення',
        'message_placeholder': 'Будь ласка, детально опишіть вашу скаргу...',
        'submit_btn': 'Надіслати Скаргу',
        'student_id': 'ID Студента',
        'department': 'Факультет',
        'welcome_msg': 'Ласкаво просимо до Онлайн Системи Скарг',
        'logout': 'Вийти',
        'translate': 'Перекласти',
        'success_message': 'Скаргу успішно зареєстровано',
        'error_empty': 'Деякі значення порожні',
        'error_select_type': 'Будь ласка, оберіть тип скарги'
    }
};

let currentLang = 'en';

function translatePage(lang) {
    currentLang = lang;
    
    // Update active button
    document.querySelectorAll('.lang-flag-btn').forEach(btn => {
        btn.classList.remove('active');
    });
    document.querySelector(`[onclick="translatePage('${lang}')"]`).classList.add('active');
    
    // Translate elements with data-translate attribute
    document.querySelectorAll('[data-translate]').forEach(element => {
        const key = element.getAttribute('data-translate');
        if (translations[lang] && translations[lang][key]) {
            if (element.tagName === 'INPUT' && (element.type === 'text' || element.type === 'search')) {
                element.placeholder = translations[lang][key];
            } else if (element.tagName === 'TEXTAREA') {
                element.placeholder = translations[lang][key];
            } else if (element.tagName === 'OPTION') {
                element.textContent = translations[lang][key];
            } else {
                element.textContent = translations[lang][key];
            }
        }
    });
    
    // Store language preference
    localStorage.setItem('preferredLanguage', lang);
    
    // Update any existing alert messages
    updateAlertMessages(lang);
}

function updateAlertMessages(lang) {
    // Update existing alert messages if any
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        if (alert.classList.contains('alert-success')) {
            alert.innerHTML = '<i class="fa fa-check-circle"></i> ' + translations[lang]['success_message'];
        }
    });
}

function showSuccessMessage(lang) {
    const alertDiv = document.createElement('div');
    alertDiv.className = 'alert alert-success alert-success-multilang';
    alertDiv.innerHTML = '<i class="fa fa-check-circle"></i> ' + translations[lang]['success_message'];
    
    // Insert the alert at the top of the form
    const formContainer = document.querySelector('.col-md-6');
    const firstChild = formContainer.firstChild;
    formContainer.insertBefore(alertDiv, firstChild);
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        if (alertDiv.parentNode) {
            alertDiv.style.transition = 'opacity 0.5s ease-out';
            alertDiv.style.opacity = '0';
            setTimeout(() => {
                if (alertDiv.parentNode) {
                    alertDiv.parentNode.removeChild(alertDiv);
                }
            }, 500);
        }
    }, 5000);
}

// Load preferred language on page load
document.addEventListener('DOMContentLoaded', function() {
    const savedLang = localStorage.getItem('preferredLanguage') || 'en';
    if (savedLang !== 'en') {
        setTimeout(() => translatePage(savedLang), 100);
    } else {
        // Set English as active by default
        currentLang = 'en';
        document.querySelector(`[onclick="translatePage('en')"]`).classList.add('active');
    }
});

// Form submission handler
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            // Store current language before form submission
            const currentLanguage = localStorage.getItem('preferredLanguage') || 'en';
            
            // Create a hidden input to pass the current language
            const langInput = document.createElement('input');
            langInput.type = 'hidden';
            langInput.name = 'current_language';
            langInput.value = currentLanguage;
            form.appendChild(langInput);
        });
    }
});
</script>
	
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
					
				</ul>
			</div>
			<div class="w3l_header_right">
				<!-- Language Translator -->
				<div class="language-translator">
					<div class="language-selector">
						<?php foreach ($languages as $langCode => $langData): ?>
							<a href="#" class="lang-flag-btn" onclick="translatePage('<?php echo $langCode; ?>')" data-lang="<?php echo $langCode; ?>">
								<img src="../<?php echo $langData['flag_image']; ?>" alt="<?php echo $langData['name']; ?>" class="flag-image">
								<span class="lang-name"><?php echo $langCode; ?></span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
				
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
				<h1><a class="navbar-brand" href="index.php"><i class="fa fa-graduation-cap" aria-hidden="true"></i><span data-translate="complaint_system">Online Complaint System</span></a></h1>

				</div>
				<?php
				// Get student profile information
				include '../db/conn.php';
				$student_id = $_SESSION['student_id'];
				$query = "SELECT * FROM student WHERE student_id = '$student_id'";
				$result = $conn->query($query);
				$student = $result->fetch_assoc();
				
				// Function to generate initials from name
				function getInitials($name) {
					$words = explode(' ', trim($name));
					$initials = '';
					
					foreach ($words as $word) {
						if (!empty($word)) {
							$initials .= strtoupper($word[0]);
						}
					}
					
					// Limit to 2 characters maximum
					return substr($initials, 0, 2);
				}
				
				// Function to generate avatar color based on name
				function getAvatarColor($name) {
					$colors = [
						'linear-gradient(45deg, #FF6B6B, #4ECDC4)',
						'linear-gradient(45deg, #667eea, #764ba2)',
						'linear-gradient(45deg, #f093fb, #f5576c)',
						'linear-gradient(45deg, #4facfe, #00f2fe)',
						'linear-gradient(45deg, #43e97b, #38f9d7)',
						'linear-gradient(45deg, #fa709a, #fee140)',
						'linear-gradient(45deg, #a8edea, #fed6e3)',
						'linear-gradient(45deg, #ffecd2, #fcb69f)',
						'linear-gradient(45deg, #ff8a80, #ea4c89)',
						'linear-gradient(45deg, #8360c3, #2ebf91)'
					];
					
					// Generate a consistent color based on name
					$hash = crc32($name);
					$index = abs($hash) % count($colors);
					return $colors[$index];
				}
				
				// Set profile picture path
				$profile_pic = !empty($student['profile_picture']) ? $student['profile_picture'] : '';
				$profile_path = '../uploads/student_profiles/' . $profile_pic;
				
				// Check if custom profile picture exists
				$has_custom_pic = !empty($profile_pic) && file_exists($profile_path);
				
				// Get student name and initials for default avatar
				$student_name = $student['name'] ?? 'Student';
				$initials = getInitials($student_name);
				$avatar_color = getAvatarColor($student_name);
				?>
				 <ul class="agile_forms">
					<li>
						<a class="active" href="" data-toggle="modal" data-target="">
							<i class="fa fa-user" aria-hidden="true"></i> <?php echo $_SESSION['student_id']?>
						</a> 
					</li>
					<a href="logout.php" class="active"><button data-translate="logout">Logout</button></a>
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

<!-- Student Profile Section -->
<div class="container" style="margin-top: 20px;">
	<div class="student-profile-section">
		<div class="profile-container">
			<?php if ($has_custom_pic): ?>
				<!-- Display custom profile picture -->
				<img src="<?php echo $profile_path; ?>" alt="Student Profile" class="student-profile-pic" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
				<!-- Hidden default avatar as fallback -->
				<div class="default-avatar" style="display: none; background: <?php echo $avatar_color; ?>;">
					<?php echo $initials; ?>
				</div>
			<?php else: ?>
				<!-- Display default avatar with initials -->
				<div class="default-avatar" style="background: <?php echo $avatar_color; ?>;">
					<?php echo $initials; ?>
				</div>
			<?php endif; ?>
			
			<div class="student-info">
				<h3><?php echo htmlspecialchars($student['name'] ?? 'Student Name'); ?></h3>
				<p><i class="fa fa-id-card"></i> <span data-translate="student_id">Student ID</span>: <?php echo htmlspecialchars($student_id); ?></p>
				<p><i class="fa fa-graduation-cap"></i> <span data-translate="department">Department</span>: <?php echo htmlspecialchars($student['dept'] ?? 'Not specified'); ?></p>
				<p><i class="fa fa-calendar"></i> <span data-translate="welcome_msg">Welcome to the Online Complaint System</span></p>
			</div>
		</div>
	</div>
</div>

<div class="container" style="margin-top: 30px;">
		<form action="" method="post">
			<div class="row">
				<div class="col-md-3"></div>
				<div class="col-md-6">
					<?php
						if(isset($_POST['log'])){
							date_default_timezone_set('Europe/London');
							$c_title = mysqli_real_escape_string($conn, $_POST['c_title']);
							$c_type = mysqli_real_escape_string($conn, $_POST['c_type']);
							$c_body = mysqli_real_escape_string($conn, $_POST['c_body']);
							$user = $_SESSION['student_id'];
							$date = date('l/d/m/Y');
							$time = date('h:ia');
							$current_language = isset($_POST['current_language']) ? $_POST['current_language'] : 'en';
							
							if(empty($c_title) || empty($c_body)){
								echo '<div class="alert alert-danger" data-error-type="empty">';
								echo '<i class="fa fa-exclamation-triangle"></i> ';
								if($current_language == 'pl') {
									echo 'Niektóre wartości są puste';
								} elseif($current_language == 'uk') {
									echo 'Деякі значення порожні';
								} else {
									echo 'Some values are empty';
								}
								echo '</div>';
							}
							elseif($c_type=='--Select Complain Type--' || $c_type=='--Wybierz Typ Skargi--' || $c_type=='--Оберіть Тип Скарги--'){
								echo '<div class="alert alert-danger" data-error-type="select">';
								echo '<i class="fa fa-exclamation-triangle"></i> ';
								if($current_language == 'pl') {
									echo 'Proszę wybrać typ skargi';
								} elseif($current_language == 'uk') {
									echo 'Будь ласка, оберіть тип скарги';
								} else {
									echo 'Please select a complaint type';
								}
								echo '</div>';
							}
							else{
								$query = "INSERT INTO complaint_log VALUES (null,'$user','$c_title','$c_type','$c_body','open','awaiting reply','administrator','$date','$time')";
								$result = $conn->query($query);
								
								if($result){
									echo '<div class="alert alert-success alert-success-multilang" data-success="true">';
									echo '<i class="fa fa-check-circle"></i> ';
									if($current_language == 'pl') {
										echo 'Skarga została pomyślnie zarejestrowana';
									} elseif($current_language == 'uk') {
										echo 'Скаргу успішно зареєстровано';
									} else {
										echo 'Complaint logged successfully';
									}
									echo '</div>';
									// Clear form after successful submission and maintain language
									echo '<script>
										setTimeout(function(){
											document.querySelector("form").reset();
											// Restore language after form reset
											const savedLang = localStorage.getItem("preferredLanguage") || "en";
											if(savedLang !== "en") {
												setTimeout(() => translatePage(savedLang), 100);
											}
										}, 2000);
									</script>';
								}
								else{
									echo '<div class="alert alert-danger">Error occurred: ' . $conn->error . '</div>';
								}
							}
						}
					?>
					<div class="panel panel-default">
						<div class="panel-heading">
							<h4><i class="fa fa-exclamation-triangle"></i> <span data-translate="submit_complaint">Submit New Complaint</span></h4>
						</div>
						<div class="panel-body">
							<div class="form-group">
								<label style="color:black"><i class="fa fa-header"></i> <span data-translate="complaint_title">Complaint Title</span></label>
								<input type="text" class='form-control' name="c_title" required>
							</div>
							<div class="form-group">
								<label style="color:black"><i class="fa fa-list"></i> <span data-translate="complaint_type">Complaint Type</span></label>
								<select class="form-control" name='c_type' required>
									<option value="" data-translate="select_type">--Select Complaint Type--</option>
									<option value="Administrative" data-translate="administrative">Administrative</option>
									<option value="Departmental" data-translate="departmental">Departmental</option>
									<option value="General Complain" data-translate="general_complaint">General Complaint</option>
									<option value="AIS Issues" data-translate="ais_issues">AIS Issues</option>
								</select>
							</div>
							<div class="form-group">
								<label style="color:black"><i class="fa fa-comment"></i> <span data-translate="message_body">Message Body</span></label>
								<textarea style="height: 320px;" class="form-control" name="c_body" data-translate="message_placeholder" placeholder="Please describe your complaint in detail..." required></textarea>
							</div>
							<button class="btn btn-primary btn-lg pull-right" name="log">
								<i class="fa fa-paper-plane"></i> <span data-translate="submit_btn">Submit Complaint</span>
							</button>
							<div class="clearfix"></div>
						</div>
					</div>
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