<!DOCTYPE html>
<html>
  <head>
    <title>ICCARD REPORTING SYSTEM</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- jQuery UI -->
    <link href="<?php echo base_url('assets/admin/jquery/jquery-ui.css'); ?>" rel="stylesheet" media="screen">
    <!-- Bootstrap -->
    <link href="<?php echo base_url('assets/bootstrap/css/bootstrap.css'); ?>" rel="stylesheet">
    <link href="<?php echo base_url('assets/bootstrap/css/bootstrap-theme.css');?>" rel="stylesheet" >
    <!-- styles -->
    <!-- <link href="<?php echo base_url('assets/admin/css/styles.css'); ?>" rel="stylesheet"> -->
    <!-- DataTables -->
    <link href="<?php echo base_url('assets/datatables/css/dataTables.bootstrap.css'); ?>" rel="stylesheet" media="screen">
    <!-- Button DataTables -->
    <link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.dataTables.css');?>">
    <link rel="stylesheet" href="<?php echo base_url('assets/datatables/css/buttons.bootstrap.css');?>">
    <link rel="icon" type="image/png" href="<?php echo base_url('assets/image/logo_PST_1.png'); ?>">
    <link href="<?php echo base_url('assets/bootstrap/fonts/BalooBhai-Regular.ttf');?>" rel="stylesheet">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body>
    <nav class="navbar navbar-default navbar-fixed-top" >
      <div class="container-fluid">
        <!-- Brand and toggle get grouped for better mobile display -->
        <div class="navbar-header">
          <a class="navbar-brand" href="<?php echo base_url('Beranda'); ?>">ICCARD REPORTING APP</a>
          <button type="button" class="navbar-toggle glyphicon glyphicon-menu-hamburger" data-toggle="collapse" data-target="#bs-navbar-collapse-1">
        </div>

      <!-- Collect the nav links, forms, and other content for toggling -->
        <div class="collapse navbar-collapse" id="bs-navbar-collapse-1">
            <ul class="nav navbar-nav">
                <li <?php echo $m1 ?>><a href="<?php echo base_url('Beranda'); ?>">Beranda </a></li>
                <li <?php echo $m2 ?>><a href="<?php echo base_url('Beranda/sumsip'); ?>">Summary SIP </a></li>
                <li <?php echo $m3 ?>><a href="<?php echo base_url('Beranda/sumjf'); ?>">Summary JF </a></li>
      		      <li <?php echo $m4 ?>><a href="<?php echo base_url('Beranda/Other'); ?>">Others </a></li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
              <li><a href="<?php echo base_url('Login'); ?>">LOGIN</a></li>
            </ul>
        </div><!-- /.navbar-collapse -->
      </div><!-- /.container-fluid -->
    </nav>
    <br /><br /><br />
    <div class="page-content">
    	<div class="row">

		  <div class="container col-md-12">
          <!-- ISI content-->
          <?php include_once $page ?>

		  </div>

		</div>
    </div>
    <br /><br /><br /><br /><br />
    <footer style="background-color: #016653;" class="footer">
         <div class="container">
           <br />
            <div class="text-center">
               Copyright 2019 - <?php echo date("Y") ?> ADIT ITC Ext. 1233.
            </div>
         </div>
      </footer>

<style>
      .footer {
          position: fixed;
          left: 0;
          bottom: 0;
          width: 100%;
          height: 60px;
          text-align: center;
          color: white;
      }
</style>

    <!-- jQuery (necessary for Bootstrap's JavaScript plugins) -->
    <script src="<?php echo base_url('assets/jquery/jquery-3.3.1.js'); ?>"></script>
    <!-- jQuery UI -->
    <script src="<?php echo base_url('assets/jquery/jquery-ui.js'); ?>"></script>
    <!-- Include all compiled plugins (below), or include individual files as needed -->
    <script src="<?php echo base_url('assets/bootstrap/js/bootstrap.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jquery.dataTables.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/dataTables.bootstrap.js'); ?>"></script>
    <!-- <script src="<?php echo base_url(); ?>asset/js/tables.js"></script>
    <script src="<?php echo base_url(); ?>asset/js/custom.js"></script> -->
    <script src="<?php echo base_url('assets/datatables/js/dataTables.buttons.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.html5.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.print.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/buttons.colVis.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/jszip.js'); ?>"></script>
    <script src="<?php echo base_url('assets/datatables/js/pdfmake.js'); ?>"></script>
    <script src="<?php echo base_url('assets/jquery/number-divider.js'); ?>"></script>
  </body>
</html>
