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
  <div class="col-md-3"></div>
  <div class="col-md-6">
      <div class="col_1">
			<div class=" span_4">
         <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
        <div class="panel-heading">
          <h2>::Staff Reply Complaint</h2>
          <div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span></div>
        </div>
        <div class="panel-body no-padding" style="display: block;">
          <div class="input-group">
            <form method="post" action="#">
             <?php
                include '../db/conn.php';
                $c_id=$_GET['id'];
                $query="SELECT * FROM complaint_log where c_id='$c_id'";
                $result=$conn->query($query);
                $row=$result->fetch_assoc();
                if(isset($_POST['submit'])){
                    $reply=$_POST['reply'];
                    $query2="UPDATE complaint_log SET reply='$reply',status='closed' WHERE c_id='$c_id'";
                    $result2=$conn->query($query2);
                    if($result2){
                      echo " <script type='text/javascript'>
              alert('Message Sent');
            </script>";
            
          }
            else{
                 echo " <script type='text/javascript'>
              alert('Something went wrong');
            </script>";
            }
                }
                ?>
            <label>Complaint ID</label>
            <input type="text" name='c_id' class='form-control1' name="" readonly="true" value=<?php echo 'COMP00'.$_GET['id']?> >
          </div>
          <div class="input-group">
            <label>Student ID</label>
            <input class="form-control1"  readonly value=<?php echo $row['student_id']?>/>
          </div>
          <div class="input-group">
            <label>Message</label>
            <textarea class="form-control1" style="min-height: 100px" readonly><?php echo $row['c_body']?> </textarea>
          </div>
          <div class="input-group">
            <label>Your Reply</label>
            <textarea name="reply" class="form-control1" style="min-height: 100px"></textarea>
          </div>
          <button class="btn btn-info btn-block" name="submit">Reply</button>
        </div>
      </div>
           </div>
          </form>  
		  
		</div>
    </div>
    <div class="col-md-3"></div>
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
