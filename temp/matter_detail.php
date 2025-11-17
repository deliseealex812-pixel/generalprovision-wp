<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>Litigation Calendaring</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />    
    <!-- FontAwesome 4.3.0 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
    <!-- DATA TABLES -->
    <link href="plugins/datatables/dataTables.bootstrap.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.css" rel="stylesheet" type="text/css" />
    <!-- AdminLTE Skins. Choose a skin from the css/skins 
         folder instead of downloading all of them to reduce the load. -->
    <link href="dist/css/skins/_all-skins.css" rel="stylesheet" type="text/css" />

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  </head>
  <body class="skin-blue">
    <div class="wrapper">

      <!-- Left side column. contains the logo and sidebar -->
      <?php
        include("left_sidebar.php");
      ?>

      <!-- Right side column. Contains the navbar and content of the page -->
      <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <h1>
            Matter Detail
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                </div>
                <div class="box-body">
                  <form class="form-horizontal">
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Matter Number :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">OGC-12-1234</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Short Matter Name :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Long Matter Name :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Legal Section :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Matter Type :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Client :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Case/Docket# :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Court/Jursdiction :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">California Superior Court Contra Costa</p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-3 control-label">Status :</label>
                      <div class="col-md-10 col-sm-9">
                        <p class="detail">Sample</p>
                      </div>
                    </div>
                  </form>
                </div>
                <div class="box-footer">
                  <a href="matter_list.php" class="btn btn-primary btn-flat">Back</a>
                </div>
              </div>
            </div>
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
    </div><!-- ./wrapper -->

    <!-- jQuery 2.1.3 -->
    <script src="plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- jQuery UI 1.11.2 -->
    <script src="http://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.js" type="text/javascript"></script>

  </body>
</html>