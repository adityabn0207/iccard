<!DOCTYPE html>
<html>
  <head>
    <title>Login Page</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- jQuery UI -->
    <link href="<?php echo base_url(); ?>assets/admin/jquery/jquery-ui.css" rel="stylesheet" media="screen">
    <!-- Bootstrap -->
    <link href="<?php echo base_url(); ?>assets/admin/bootstrap/css/bootstrap.css" rel="stylesheet">
    <!-- styles -->
    <link href="<?php echo base_url(); ?>assets/admin/css/styles.css" rel="stylesheet">
    <!-- DataTables -->
    <link href="<?php echo base_url(); ?>assets/datatables/css/dataTables.bootstrap.css" rel="stylesheet" media="screen">
    <!-- Button DataTables -->
    <link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">
    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="login-bg">


	<div class="page-content container">
		<div class="row">
			<div class="col-md-4 col-md-offset-4">
				<div class="login-wrapper">
			        <div class="box">
			            <div class="content-wrap">
			                <h6>SIGN IN</h6>
                      <form action="<?php echo base_url(); ?>Login/signin" method="post" autocomplete="off">
                        <?php
                          $data=$this->session->flashdata('error');
                          if($data!="")
                          {
                        ?>
                             <div class="alert alert-danger"><strong> Error! </strong> <?=$data;?></div>
                        <?php
                           }
                        ?>
			                <input class="form-control" type="text" name="username" id="username" placeholder="Username">
			                <input class="form-control" type="password" name="password" id="password" placeholder="Password">
			                <button class="btn btn-primary btn-lg btn-block" type="submit">Login</button>
                      <a class="btn btn-info btn-lg btn-block" href="<?php echo base_url(); ?>Beranda">Back</a>
			               

                    </form>
			            </div>
			        </div>


			    </div>
			</div>
		</div>
	</div>

  <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
  <script src="<?php echo base_url(); ?>assets/jquery/jquery-3.3.1.js"></script>
  <!-- jQuery UI -->
  <script src="<?php echo base_url(); ?>assets/jquery/jquery-ui.js"></script>
  <!-- Include all compiled plugins (below), or include individual files as needed -->
  <script src="<?php echo base_url(); ?>assets/bootstrap/js/bootstrap.js"></script>
  <script src="<?php echo base_url(); ?>assets/datatables/js/jquery.dataTables.js"></script>
  <script src="<?php echo base_url(); ?>assets/datatables/js/dataTables.bootstrap.js"></script>
  <!-- <script src="<?php echo base_url(); ?>asset/js/tables.js"></script>
  <script src="<?php echo base_url(); ?>asset/js/custom.js"></script> -->
  <script src="<?php echo base_url('assets/datatables/js/dataTables.buttons.js'); ?>"></script>
  <script src="<?php echo base_url('assets/datatables/js/buttons.html5.js'); ?>"></script>
  <script src="<?php echo base_url('assets/datatables/js/buttons.print.js'); ?>"></script>
  <script src="<?php echo base_url('assets/datatables/js/buttons.colVis.js'); ?>"></script>
  <script src="<?php echo base_url('assets/datatables/js/jszip.js'); ?>"></script>
  <script src="<?php echo base_url('assets/datatables/js/pdfmake.js'); ?>"></script>
  </body>
</html>
