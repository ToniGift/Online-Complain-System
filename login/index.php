<?php
session_start();

// Language configuration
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

// Set current language
$current_lang = isset($_GET['lang']) ? $_GET['lang'] : (isset($_SESSION['lang']) ? $_SESSION['lang'] : 'en');
if (array_key_exists($current_lang, $languages)) {
    $_SESSION['lang'] = $current_lang;
} else {
    $current_lang = 'en';
    $_SESSION['lang'] = 'en';
}

// Translations
$translations = [
    'en' => [
        'page_title' => 'Login',
        'main_title' => 'login form',
        'student_login' => 'Student Login',
        'student_number' => 'Student Number',
        'password' => 'Password',
        'login_button' => 'Login',
        'forgot_password' => 'forgot password?',
        'guest_name' => 'guest name',
        'login_as_student' => 'Login as Student',
        'invalid_credentials' => 'Invalid! username or password',
        'copyright' => '© 2025 Complaint Management System All rights reserved | Design by ToniDev'
    ],
    'pl' => [
        'page_title' => 'Logowanie',
        'main_title' => 'formularz logowania',
        'student_login' => 'Logowanie Studenta',
        'student_number' => 'Numer Studenta',
        'password' => 'Hasło',
        'login_button' => 'Zaloguj',
        'forgot_password' => 'zapomniałeś hasła?',
        'guest_name' => 'nazwa gościa',
        'login_as_student' => 'Zaloguj jako Student',
        'invalid_credentials' => 'Nieprawidłowe! nazwa użytkownika lub hasło',
        'copyright' => '© 2025 System Zarządzania Skargami Wszelkie prawa zastrzeżone | Projekt: ToniDev'
    ],
    'uk' => [
        'page_title' => 'Увійти',
        'main_title' => 'форма входу',
        'student_login' => 'Вхід Студента',
        'student_number' => 'Номер Студента',
        'password' => 'Пароль',
        'login_button' => 'Увійти',
        'forgot_password' => 'забули пароль?',
        'guest_name' => 'ім\'я гостя',
        'login_as_student' => 'Увійти як Студент',
        'invalid_credentials' => 'Невірно! ім\'я користувача або пароль',
        'copyright' => '© 2025 Система Управління Скаргами Всі права захищені | Дизайн: ToniDev'
    ]
];

$t = $translations[$current_lang];
?>
<!DOCTYPE html>
<html lang="<?php echo $current_lang; ?>">

<head>
    <title><?php echo $t['page_title']; ?></title>
    <!-- Meta-Tags -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="utf-8">
    <meta name="keywords" content="Core Login Form a Responsive Web Template, Bootstrap Web Templates, Flat Web Templates, Android Compatible Web Template, Smartphone Compatible Web Template, Free Webdesigns for Nokia, Samsung, LG, Sony Ericsson, Motorola Web Design">
    <script>
        addEventListener("load", function () {
            setTimeout(hideURLbar, 0);
        }, false);

        function hideURLbar() {
            window.scrollTo(0, 1);
        }
    </script>
    <!-- //Meta-Tags -->
    <!-- Index-Page-CSS -->
    <link rel="stylesheet" href="css/style.css" type="text/css" media="all">
    <!-- //Custom-Stylesheet-Links -->
    <!--fonts -->
    <link href="//fonts.googleapis.com/css?family=Mukta+Mahee:200,300,400,500,600,700,800" rel="stylesheet">
    <!-- //fonts -->
    <!-- Font-Awesome-File -->
    <link rel="stylesheet" href="css/font-awesome.css" type="text/css" media="all">
    <!-- Language Switcher Styles -->
    <style>
        .language-switcher {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }
        
        .language-switcher select {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: white;
            font-size: 14px;
            cursor: pointer;
        }
        
        .lang-flag {
            width: 20px;
            height: 15px;
            margin-right: 5px;
            vertical-align: middle;
        }
        
        .language-switcher option {
            padding: 5px;
        }
        
        @media (max-width: 768px) {
            .language-switcher {
                position: relative;
                top: 10px;
                right: 10px;
                text-align: center;
                margin-bottom: 20px;
            }
        }
    </style>
</head>

<body>
    <!-- Language Switcher -->
    <div class="language-switcher">
        <select onchange="changeLanguage(this.value)">
            <?php foreach ($languages as $code => $lang): ?>
                <option value="<?php echo $code; ?>" <?php echo ($code == $current_lang) ? 'selected' : ''; ?>>
                    <?php echo $lang['name']; ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <h1 class="title-agile text-center"><?php echo $t['main_title']; ?></h1>
    <div class="content-w3ls">
        <div class="agileits-grid">
            <div class="content-top-agile">
                <h2><?php echo $t['student_login']; ?></h2>
            </div>
            <?php
            include '../db/conn.php';
            if(isset($_POST['submit'])){
                $username=$_POST['username'];
                $password=$conn->real_escape_string($_POST['password']);
                $query="SELECT * FROM student WHERE student_id='$username' AND pass='$password'";
                $result=$conn->query($query);
                $row=$result->num_rows;
                $row2=$result->fetch_assoc();
                if($row>0){
                    header('location: ../user/index.php');
                    $_SESSION['student_id']=$username;
                }
                else{
                    echo '<div style="color: red; margin-bottom:-27px"><strong>' . $t['invalid_credentials'] . '</strong></div>';
                }
            }
            ?>
            <div class="content-bottom user">
                <form action="#" method="post">
                    <div class="field_w3ls">
                        <div class="field-group">
                            <input id="text1" type="text" name="username" value="" placeholder="<?php echo $t['student_number']; ?>" required>
                        </div>
                        <div class="field-group">
                            <input id="password-field" type="password" name="password" class="form-control" value="" placeholder="<?php echo $t['password']; ?>">
                            <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                        </div>
                    </div>
                    <div class="wthree-field">
                        <input id="saveForm" name="submit" type="submit" value="<?php echo $t['login_button']; ?>" />
                    </div>
                    <ul class="list-login">
                        <li>
                            <a href="#" class="text-right"><?php echo $t['forgot_password']; ?></a> 
                        </li>
                        <li class="clearfix"></li>
                    </ul>
                </form>
            </div>
            
            <!-- //content bottom One -->
            <div class="content-bottom guest">
                <form action="#" method="post">
                    <div class="field_w3ls">
                        <div class="field-group">
                            <input name="text1" id="text1" type="text" value="" placeholder="<?php echo $t['guest_name']; ?>" required>
                        </div>
                    </div>
                    <div class="wthree-field">
                        <input id="saveForm" name="saveForm" type="submit" value="<?php echo $t['login_button']; ?>" />
                    </div>
                    <ul class="list-login">
                        <li>
                            <a href="#" class="text-right"><?php echo $t['login_as_student']; ?></a>
                        </li>
                        <li class="clearfix"></li>
                    </ul>
                </form>
            </div>
            <!-- //content bottom Two -->
        </div>
    </div>
    <input type="hidden" name="" class="w">
    <!-- <button class="btn">aa</button> -->
    <div class="copyright text-center">
        <p><?php echo $t['copyright']; ?></p>
    </div>
    <!--//copyright-->
    <script src="js/jquery-2.2.3.min.js"></script>
    <!-- script for show password -->
    <script>
        // Language switcher function
        function changeLanguage(lang) {
            window.location.href = '?lang=' + lang;
        }
        
        $('.btn').click(function(){
             var x= $('.w').val()
             var w=x*4
                alert(w);
        });
       
        $(".toggle-password").click(function () {
            $(this).toggleClass("fa-eye fa-eye-slash");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");
            } else {
                input.attr("type", "password");
            }
        });
        
        $(document).ready(function(){
            $('.guest').hide();
            $('.guest_link').click(function(){
                $('.guest').show();
                $('.user').hide();
            });
        });
    </script>
    <!-- /script for show password -->

</body>
<!-- //Body -->

</html>
<!-- livezilla.net PLACE SOMEWHERE IN BODY -->
<script type="text/javascript" id="20803717bf274c582f30f80916c596d3" src="http://localhost/sfs/livezilla/script.php?id=20803717bf274c582f30f80916c596d3" defer></script>
<!-- livezilla.net PLACE SOMEWHERE IN BODY -->