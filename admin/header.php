     <!-- Navigation -->
     <?php
     if(empty($_SESSION['username']) || ($_SESSION['username']!='admin')){
        
        header('location:index.php');
     }
     ?>
     
        <nav class="top1 navbar navbar-default navbar-static-top" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="dashboard.php">Online Complaint System</a>
            </div>
            <!-- /.navbar-header -->
            <ul class="nav navbar-nav navbar-right">
				<li class="dropdown">
	        		<a href="#" class="dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><i class="fa fa-comments-o"></i><span class="badge">4</span></a>
	        		<ul class="dropdown-menu">
						<li class="dropdown-menu-header">
							<strong>Messages</strong>
							<div class="progress thin">
							  <div class="progress-bar progress-bar-success" role="progressbar" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100" style="width: 40%">
							    <span class="sr-only">40% Complete (success)</span>
							  </div>
							</div>
						</li>
						
						<li class="dropdown-menu-footer text-center">
							<a href="#">View all messages</a>
						</li>	
	        		</ul>
	      		</li>
			    <li class="dropdown">
	        		<a href="#" class="dropdown-toggle avatar" data-toggle="dropdown"><i class="fa fa-user"></i><span class="badge">9</span></a>
	        		<ul class="dropdown-menu">
						<li class="dropdown-menu-header text-center">
							<strong>(<?php echo $_SESSION['username']?>)Account</strong>
						</li>
						<li class="m_2"><a href="#"><i class="fa fa-envelope-o"></i> Messages <span class="label label-success">42</span></a></li>
						<li class="divider"></li>
						<li class="m_2"><a href="#"><i class="fa fa-shield"></i> Lock Profile</a></li>
						<li class="m_2"><a href="logout.php"><i class="fa fa-lock"></i> Logout</a></li>	
	        		</ul>
	      		</li>
			</ul>
            <div class="navbar-default sidebar" role="navigation">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li>
                            <a href="Dashboard.php"><i class="fa fa-dashboard fa-fw nav_icon"></i>Dashboard</a>
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-university"></i> Departments<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="department.php">Add | View department</a>
                                </li>
                                <!-- <li>
                                    <a href="typography.html">Typography</a>
                                </li> -->
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                         <li>
                            <a href="#"><i class="fa fa-users"></i> Staffs<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="add_staff.php">Teaching & Non teaching Staff</a>
                                </li>
                                <!-- <li>
                                    <a href="typography.html">Typography</a>
                                </li> -->
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                        <li>
                            <a href="#"><i class="fa fa-user nav_icon"></i> Student Tab<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <li>
                                    <a href="add_student.php"><i class="fa fa-book nav_icon"></i> Add/View Student</a>
                                </li>
                                <li>
                                    <a href="complaint.php"><i class="fa fa-copy nav_icon"></i> View Student Complaints</a>
                                </li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                       <li>
                            <a href="#"><i class="fa fa-user nav_icon"></i> Guest Tab<span class="fa arrow"></span></a>
                            <ul class="nav nav-second-level">
                                <!-- <li>
                                    <a href="add_student.php"><i class="fa fa-book nav_icon"></i> Add/View Student</a>
                                </li> -->
                                <li>
                                    <a href="guest.php"><i class="fa fa-copy nav_icon"></i> View Guest Complaints</a>
                                </li>
                            </ul>
                            <!-- /.nav-second-level -->
                        </li>
                    
                       
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        <?php
        include '../db/conn.php';
        $query="SELECT dept_id FROM dept";
        $result=$conn->query($query);
        $row=$result->num_rows;
        ?>
         <?php
        include '../db/conn.php';
        $query="SELECT staff_id FROM staff";
        $result=$conn->query($query);
        $staff=$result->num_rows;
        ?>
         <?php
        include '../db/conn.php';
        $query="SELECT student_id FROM student";
        $result=$conn->query($query);
        $student=$result->num_rows;
        ?>
        <?php
        include '../db/conn.php';
        $query="SELECT c_id FROM complaint_log WHERE status='open'";
        $result=$conn->query($query);
        $com=$result->num_rows;
        ?>
        </nav>
        <div id="page-wrapper">
        <div class="graphs">
     	<div class="col_3">
        	<div class="col-md-3 widget widget1">
        		<div class="r3_counter_box">
                    <i class="pull-left fa fa-male icon-rounded"></i>
                    <div class="stats">
                      <h5><strong><?php echo $student?></strong></h5>
                      <span>Registered Students</span>
                    </div>
                </div>
        	</div>
        	<div class="col-md-3 widget widget1">
        		<div class="r3_counter_box">
                    <i class="pull-left fa fa-users user1 icon-rounded"></i>
                    <div class="stats">
                      <h5><strong><?php echo $staff?></strong></h5>
                      <span>Registered Staff</span>
                    </div>
                </div>
        	</div>
        	<div class="col-md-3 widget widget1">
        		<div class="r3_counter_box">
                    <i class="pull-left fa fa-comment user2 icon-rounded"></i>
                    <div class="stats">
                      <h5><strong><?php echo $com?></strong></h5>
                      <span>Pending Complaints</span>
                    </div>
                </div>
        	</div>
        	<div class="col-md-3 widget">
        		<div class="r3_counter_box">
                    <i class="pull-left fa fa-university dollar1 icon-rounded"></i>
                    <div class="stats">
                      <h5><strong><?php echo $row?> </strong></h5>
                      <span>Registered Departments</span>
                    </div>
                </div>
        	 </div>
        	<div class="clearfix"> </div>
           
      </div>