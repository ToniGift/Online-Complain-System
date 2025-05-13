     <!-- Navigation -->
    
     
        <nav class="top1 navbar navbar-default navbar-static-top" style="background-color: #f76519;" role="navigation" style="margin-bottom: 0">
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="dashboard.php">Online Campus Helpdesk System</a>
            </div>
            <!-- /.navbar-header -->
            <ul class="nav navbar-nav navbar-right" >
				
			    <li class="dropdown">
	        		<a href="#" class="dropdown-toggle avatar" data-toggle="dropdown"><i class="fa fa-user"></i><span class="badge"></span></a>
	        		<ul class="dropdown-menu">
						<li class="dropdown-menu-header text-center">
							<strong>(<?php echo $_SESSION['staff']?>)Account</strong>
						</li>
						<li class="m_2"><a href="#"><i class="fa fa-envelope-o"></i> Messages <span class="label label-success"></span></a></li>
						<li class="divider"></li>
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
                            <a href="Manage.php"><i class="fa fa-user fa-fw nav_icon"></i>Manage Account</a>
                        </li>
                        
                       
                    </ul>
                </div>
                <!-- /.sidebar-collapse -->
            </div>
            <!-- /.navbar-static-side -->
        <?php
        include '../db/conn.php';
        $s_id=$_SESSION['staff_id'];
        $query="SELECT * FROM tbl_assign WHERE staff_id='$s_id'";
        $result=$conn->query($query);
        $row=$result->num_rows;
        ?>

        </nav>
        <div id="page-wrapper">
        <div class="graphs">
     	<div class="col_3">
        	<div class="col-md-3 widget widget1">
        		<div class="r3_counter_box">
                    <i class="pull-left fa fa-male icon-rounded"></i>
                    <div class="stats">
                      <h5><strong><?php echo $row?></strong></h5>
                      <span>Assigned Complaints</span>
                    </div>
                </div>
        	</div>
        	
        	
        	<div class="clearfix"> </div>
           
      </div>