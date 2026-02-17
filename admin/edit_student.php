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
<style>
.profile-preview {
    width: 100px;
    height: 100px;
    border: 2px dashed #ccc;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 10px 0;
    border-radius: 10px;
    background-color: #f9f9f9;
    position: relative;
}
.profile-preview img {
    max-width: 100%;
    max-height: 100%;
    border-radius: 8px;
    object-fit: cover;
}
.profile-preview .default-avatar {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 24px;
    font-weight: bold;
}
.student-profile-pic {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    object-fit: cover;
}
.student-profile-pic.default {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 18px;
}
.avatar-options {
    margin: 10px 0;
}
.avatar-options label {
    margin-right: 15px;
    cursor: pointer;
}
.file-input-wrapper {
    position: relative;
    overflow: hidden;
    display: inline-block;
}
.file-input-wrapper input[type=file] {
    position: absolute;
    left: -9999px;
}
.file-input-label {
    background-color: #007bff;
    color: white;
    padding: 8px 16px;
    border-radius: 4px;
    cursor: pointer;
    display: inline-block;
    transition: background-color 0.3s;
}
.file-input-label:hover {
    background-color: #0056b3;
}
</style>
</head>
<body>
<div id="wrapper">
<?php
include 'header.php';
?>

      <div class="col_1">
        <form method="post" action="" enctype="multipart/form-data">
		    <div class="col-md-4 span_7">	
          <div class="panel panel-primary" data-widget="{&quot;draggable&quot;: &quot;false&quot;}" data-widget-static="">
        <div class="panel-heading">
          <h2>Add Student</h2>
          <div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span></div>
        </div>
        <div class="panel-body no-padding" style="display: block;">
            <div class="input-group">
            <label>Student Name</label>
            <input type="text" class='form-control1' name="sname" id="sname" required onchange="updatePreview()">
            </div>
            <div class="input-group">
            <label>Student Number</label>
            <input type="text" class='form-control1' name="snumber" required>
            </div>
            <div class="input-group">
            <label>Student Department</label>
            <select name='student_dept' class="form-control1" required>
              <option value="">--select an option--</option>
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
            <div class="avatar-options">
                <label>
                    <input type="radio" name="avatar_type" value="default" checked onchange="toggleAvatarType()"> Use Default Avatar
                </label>
                <label>
                    <input type="radio" name="avatar_type" value="upload" onchange="toggleAvatarType()"> Upload Custom Image
                </label>
            </div>
            <div class="file-input-wrapper" id="fileInputWrapper" style="display: none;">
                <input type="file" name="profile_picture" id="profilePicture" accept="image/*" onchange="previewImage(this)">
                <label for="profilePicture" class="file-input-label">
                    <i class="fa fa-upload"></i> Choose Image
                </label>
            </div>
            <div class="profile-preview" id="imagePreview">
                <div class="default-avatar" id="defaultAvatar">?</div>
            </div>
            </div>
            <button name='submit' class="btn btn-danger btn-lg pull-right"><span><i class="fa fa-save"></i></span> Save</button>
          </form>
            <?php
            if(isset($_POST['submit'])){
              $snumber = mysqli_real_escape_string($conn, $_POST['snumber']);
              $sname = mysqli_real_escape_string($conn, $_POST['sname']);
              $student_dept = mysqli_real_escape_string($conn, $_POST['student_dept']);
              $avatar_type = $_POST['avatar_type'];
              
              // Validate required fields first
              if(empty($snumber) || empty($sname) || empty($student_dept)){
                 echo '<div class="alert alert-danger">All fields are required</div>';
              }
              else{
                  // Check if student number already exists
                  $check_query = "SELECT student_id FROM student WHERE student_id = '$snumber'";
                  $check_result = $conn->query($check_query);
                  
                  if($check_result->num_rows > 0) {
                      echo '<div class="alert alert-danger">Student number already exists</div>';
                  } else {
                      // Handle profile picture upload
                      $profile_picture = null; // null means use default avatar
                      
                      if($avatar_type == 'upload' && isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
                          $upload_dir = '../uploads/student_profiles/';
                          
                          // Create directory if it doesn't exist
                          if(!is_dir($upload_dir)) {
                              mkdir($upload_dir, 0777, true);
                          }
                          
                          $file_extension = strtolower(pathinfo($_FILES['profile_picture']['name'], PATHINFO_EXTENSION));
                          $allowed_extensions = array('jpg', 'jpeg', 'png', 'gif');
                          
                          if(in_array($file_extension, $allowed_extensions)) {
                              $file_size = $_FILES['profile_picture']['size'];
                              $max_size = 5 * 1024 * 1024; // 5MB
                              
                              if($file_size <= $max_size) {
                                  $new_filename = 'student_' . $snumber . '_' . time() . '.' . $file_extension;
                                  $upload_path = $upload_dir . $new_filename;
                                  
                                  if(move_uploaded_file($_FILES['profile_picture']['tmp_name'], $upload_path)) {
                                      $profile_picture = $new_filename;
                                  } else {
                                      echo '<div class="alert alert-danger">Error uploading profile picture.</div>';
                                  }
                              } else {
                                  echo '<div class="alert alert-danger">File size too large. Maximum 5MB allowed.</div>';
                              }
                          } else {
                              echo '<div class="alert alert-danger">Invalid file type. Only JPG, JPEG, PNG, and GIF allowed.</div>';
                          }
                      }
                      
                      // First, check your table structure to determine the correct INSERT query
                      // This is for debugging - you can remove this later
                      $columns_query = "SHOW COLUMNS FROM student";
                      $columns_result = $conn->query($columns_query);
                      
                      $columns = array();
                      while($column = $columns_result->fetch_assoc()) {
                          $columns[] = $column['Field'];
                      }
                      
                      // Build INSERT query based on your table structure
                      // Common variations:
                      
                      // Option 1: If your table has columns: student_id, name, dept, password
                      if(count($columns) == 4 && !in_array('profile_picture', $columns)) {
                          $query = "INSERT INTO student (student_id, name, dept, password) VALUES ('$snumber','$sname','$student_dept','1234567')";
                      }
                      // Option 2: If your table has columns: student_id, name, dept, password, profile_picture
                      else if(in_array('profile_picture', $columns)) {
                          if($profile_picture) {
                              $query = "INSERT INTO student (student_id, name, dept, password, profile_picture) VALUES ('$snumber','$sname','$student_dept','1234567', '$profile_picture')";
                          } else {
                              $query = "INSERT INTO student (student_id, name, dept, password, profile_picture) VALUES ('$snumber','$sname','$student_dept','1234567', NULL)";
                          }
                      }
                      // Option 3: If your table has an auto-increment ID column at the beginning
                      else if(in_array('id', $columns) && in_array('profile_picture', $columns)) {
                          if($profile_picture) {
                              $query = "INSERT INTO student (student_id, name, dept, password, profile_picture) VALUES ('$snumber','$sname','$student_dept','1234567', '$profile_picture')";
                          } else {
                              $query = "INSERT INTO student (student_id, name, dept, password, profile_picture) VALUES ('$snumber','$sname','$student_dept','1234567', NULL)";
                          }
                      }
                      // Fallback: Use your original approach (this might cause the error)
                      else {
                          $query = "INSERT INTO student VALUES ('$snumber','$sname','$student_dept','1234567')";
                      }
                      
                      $result = $conn->query($query);
                      
                      if($result){
                        echo '<div class="alert alert-success">Student added successfully</div>';
                        // Clear form
                        echo '<script>
                            document.querySelector("form").reset(); 
                            document.getElementById("imagePreview").innerHTML = "<div class=\'default-avatar\' id=\'defaultAvatar\'>?</div>";
                            document.getElementById("fileInputWrapper").style.display = "none";
                            document.querySelector("input[value=\'default\']").checked = true;
                        </script>';
                      }
                      else{
                        echo '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
                        // Debug information
                        echo '<div class="alert alert-info">Table Columns: ' . implode(', ', $columns) . '</div>';
                        echo '<div class="alert alert-info">Query: ' . $query . '</div>';
                      }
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
          <h2>Student Details</h2>
          <div class="panel-ctrls" data-actions-container="" data-action-collapse="{&quot;target&quot;: &quot;.panel-body&quot;}"><span class="button-icon has-bg"><i class="ti ti-angle-down"></i></span></div>
        </div>
        <div class="panel-body no-padding" style="display: block;">
          <table class="table table-striped">
            <thead>
              <tr class="">
                <th>#</th>
                <th>Profile</th>
                <th>Student Name</th>
                <th>Department Name</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $query="SELECT * FROM student ORDER BY student_id";
              $result=$conn->query($query);
              while($row=$result->fetch_assoc()){
                $profile_pic = isset($row['profile_picture']) ? $row['profile_picture'] : null;
                
                if($profile_pic && file_exists('../uploads/student_profiles/' . $profile_pic)) {
                    // Custom uploaded image
                    $profile_display = "<img src='../uploads/student_profiles/" . $profile_pic . "' alt='Profile' class='student-profile-pic'>";
                } else {
                    // Default avatar with student's initials
                    $initials = '';
                    $name_parts = explode(' ', trim($row['name']));
                    foreach($name_parts as $part) {
                        if(!empty($part)) {
                            $initials .= strtoupper(substr($part, 0, 1));
                        }
                    }
                    if(strlen($initials) > 2) {
                        $initials = substr($initials, 0, 2);
                    }
                    if(empty($initials)) {
                        $initials = '?';
                    }
                    $profile_display = "<div class='student-profile-pic default'>" . $initials . "</div>";
                }
                
                echo "<tr>
                <td>".$row['student_id']."</td>
                <td>".$profile_display."</td>
                <td>".$row['name']."</td>
                <td>".$row['dept']."</td>
                <td><a class='btn btn-primary btn-sm' href='edit_student.php?id=".$row['student_id']."'><i class='fa fa-edit'></i></a> | <a class='btn btn-danger btn-sm' href='delete_student.php?id=".$row['student_id']."' onclick='return confirm(\"Are you sure you want to delete this student?\")'><span><i class='fa fa-trash'></i></span></a></td>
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
    
    <script>
    function toggleAvatarType() {
        const avatarType = document.querySelector('input[name="avatar_type"]:checked').value;
        const fileInputWrapper = document.getElementById('fileInputWrapper');
        const preview = document.getElementById('imagePreview');
        
        if (avatarType === 'upload') {
            fileInputWrapper.style.display = 'block';
        } else {
            fileInputWrapper.style.display = 'none';
            // Reset file input
            document.getElementById('profilePicture').value = '';
            // Show default avatar
            updatePreview();
        }
    }
    
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            };
            
            reader.readAsDataURL(input.files[0]);
        } else {
            updatePreview();
        }
    }
    
    function updatePreview() {
        const avatarType = document.querySelector('input[name="avatar_type"]:checked').value;
        const preview = document.getElementById('imagePreview');
        
        if (avatarType === 'default') {
            const name = document.getElementById('sname').value.trim();
            let initials = '?';
            
            if (name) {
                const nameParts = name.split(' ');
                initials = '';
                for (let i = 0; i < nameParts.length && i < 2; i++) {
                    if (nameParts[i].length > 0) {
                        initials += nameParts[i][0].toUpperCase();
                    }
                }
                if (initials === '') {
                    initials = '?';
                }
            }
            
            preview.innerHTML = '<div class="default-avatar" id="defaultAvatar">' + initials + '</div>';
        }
    }
    
    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        updatePreview();
    });
    </script>
</body>
</html>