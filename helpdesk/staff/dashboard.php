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
     <div class="col_1">
      <div class=" span_4">
         <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
        <div class="panel-heading">
          <h2>::Complain Log</h2>
          <div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span></div>
        </div>
        <div class="panel-body no-padding" style="display: block;">
          <table class="table table-striped">
            <thead>
              <form method="post" action="">
              <tr class="">
                <th>#</th>
                <th>Title</th>
                <th>Status</th>
                <th>A.instruction</th>
                <th>Reply</th>
                <th>Date</th>
                <th>Time</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
               $s_id=$_SESSION['staff_id'];
                $query="SELECT * FROM tbl_assign LEFT JOIN complaint_log ON tbl_assign.c_id=complaint_log.c_id WHERE staff_id='$s_id' ORDER BY tbl_assign.c_id DESC";
                $result=$conn->query($query);
              while($row=$result->fetch_assoc()){
               
                echo "<tr>
                <td>".''.$row['student_id']."
                <td>".''.$row['c_title']."
                <td>".$row['status']."</td>
                <td>".$row['instruction']."</td>
                <td>".$row['reply']."</td>
                <td>".$row['date_logged']."</td>
                <td>".$row['time_logged']."</td>";

                echo "<td><a class='btn btn-danger' href='reply.php?id=".$row['a_id']."'> <i class='fa fa-mail-reply'></i> Respond</a> | <a class='btn btn-primary' href='Reply.php?id=".$row['c_id']."'><i class='fa fa-arrow-right'></i> Reply</a></td>
              </tr>";
              
              }
              
            ?>
            </form>  
            </tbody>
          </table>
        </div>
      </div>
           </div>
      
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
