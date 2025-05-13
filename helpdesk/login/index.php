<?php
session_start();
?>
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Login</title>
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
</head>

<body>
    <h1 class="title-agile text-center">login form</h1>
    <div class="content-w3ls">
        <div class="agileits-grid">
            <div class="content-top-agile">
                <h2>Student Login/Guest Login</h2>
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
        echo '<div style="color: red; margin-bottom:-27px"><strong>Invalid!</strong> username or password</div>';
      }
    }
      ?>
            <div class="content-bottom user">
                <form action="#" method="post">
                    <div class="field_w3ls">

                        <div class="field-group">
                            <input id="text1" type="text" name="username" value="" placeholder="Matric Number" required>
                        </div>
                        <div class="field-group">
                            <input id="password-field" type="password" name="password" class="form-control" name="password" value="" placeholder="Password">
                            <span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
                        </div>
                    </div>
                    <div class="wthree-field">
                        <input id="saveForm" name="submit" type="submit" value="Login" />
                    </div>
                    <ul class="list-login">
                        <li>
                            <a href="#" class="text-right">forgot password?</a> 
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
                            <input name="text1" id="text1" type="text" value="" placeholder="guest name" required>
                        </div>
                    </div>
                    <div class="wthree-field">
                        <input id="saveForm" name="saveForm" type="submit" value="Login" />
                    </div>
                    <ul class="list-login">
                        <li>
                            <a href="#" class="text-right">Login as Student</a>
                        </li>
                        <li class="clearfix"></li>
                    </ul>
                </form>
            </div>
            <!-- //content bottom Two -->
        </div>
    </div>
    <input type="text" name="" class="w">
    <button class="btn">aa</button>
    <div class="copyright text-center">
        <p>© 2018 Complaint Management System All rights reserved | Design by
            Zealarax Technologies      </p>
    </div>
    <!--//copyright-->
    <script src="js/jquery-2.2.3.min.js"></script>
    <!-- script for show password -->
    <script>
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