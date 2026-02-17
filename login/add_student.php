<?php
session_start();
include '../db/conn.php'; 
?>
<!DOCTYPE HTML>
<html>
<head>
<title>Admin | Dashboard</title>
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
<link href="css/font-awesome.min.css" rel="stylesheet">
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
        <form method="post" action="">
		    <div class="col-md-4 span_7">	
          <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
        <div class="panel-heading">
          <h2>Add Student</h2>
          <div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span></div>
        </div>
        <div class="panel-body no-padding" style="display: block;">
            <div class="input-group">
            <label>Student Name</label>
            <input type="text" class='form-control1' name="sname">
            </div>
            <div class="input-group">
            <label>Student Number</label>
            <input type="text" class='form-control1' name="snumber">
            </div>
            <div class="input-group">
            <label>Student Department</label>
            <select name='student_dept' class="form-control1">
              <option selected="true">--select an option--</option>
              <?php
              $query="SELECT * FROM dept";
              $result=$conn->query($query);
              while($row=$result->fetch_assoc()){
                echo "
                <option value='".$row['dept']."'>".$row['dept']."</option>";
              }
              ?>
            </select>
            </div>
            <div class="input-group">
            <label>Profile Picture</label>
            <input type="file" name="maid" class='form-control1'>
            </div>
            <button name='submit' class="btn btn-danger btn-lg pull-right"><span><i class="fa fa-save"></i></span> Save</button>
          </form>
            <?php
            if(isset($_POST['submit'])){
              $snumber=$_POST['snumber'];
              $sname=$_POST['sname'];
              $student_dept=$_POST['student_dept'];
              $query="INSERT INTO student VALUES ('$snumber','$sname','$student_dept','1234567')";
              $result=$conn->query($query);
              if(empty($snumber) || empty($sname) || empty($student_dept)){
                 echo '<div class="text-danger">Some values are empty</div>';
              }
              else{
                  if($result){
                    echo '<div class="text-success">Saved Successfully</div>';
                  }
                  else{
                    die ($conn->error);
                  }
            }
            }
            ?>
          </div>
          </div>
        </div>
			<div class="col-md-8 span_4">
         <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
        <div class="panel-heading">
          <h2>Department Details</h2>
          <div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span></div>
        </div>
        <div class="panel-body no-padding" style="display: block;">
          <table class="table table-striped">
            <thead>
              <tr class="">
                <th>#</th>
                <th>Student Name</th>
                <th>Department Name</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query="SELECT * FROM student";
              $result=$conn->query($query);
              while($row=$result->fetch_assoc()){
                echo "<tr>
                <td>".$row['student_id']."</td>
                <td>".$row['name']."</td>
                <td>".$row['dept']."</td>
                <td><a class='btn btn-danger' href='edit_student.php'><i class='fa fa-edit'></i></a> | <a class='btn btn-danger' href='delete_student.php'><span><i class='fa fa-trash'></i></span></a></td>
              </tr>";
              }
            ?>
              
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
