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
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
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
            User Detail
            <small>Program Options</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-6 col-sm-12">
              <div class="box box-primary">
                <div class="box-header">
                </div>
                <div class="box-body">
                  <form class="form-horizontal">
                    <div class="box-body">
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">First, MI, Last :</label>
                        <div class="col-md-9 col-sm-9">
                          <div class="row">
                            <div class="col-md-4 col-xs-4 col-sm-4"><input type="text" class="form-control" value="Allee" /></div>
                            <div class="col-md-4 col-xs-4 col-sm-4"><input type="text" class="form-control" value="" /></div>
                            <div class="col-md-4 col-xs-4 col-sm-4"><input type="text" class="form-control" value="Chance" /></div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Organization :</label>
                        <div class="col-md-9 col-sm-9">
                          <div class="row">
                            <div class="col-md-4">
                              <input type="text" class="form-control" value="" />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Phone :</label>
                        <div class="col-md-9 col-sm-9">
                          <div class="row">
                            <div class="col-md-4">
                              <input type="text" class="form-control" value="" />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Email Address :</label>
                        <div class="col-md-9 col-sm-9">
                          <div class="row">
                            <div class="col-md-8">
                              <input type="text" class="form-control" value="allee.chance@yahoo.com" />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">User ID :</label>
                        <div class="col-md-9 col-sm-9">
                          <div class="row">
                            <div class="col-md-4">
                              <input type="text" class="form-control" value="achance" />
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Type :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Internal</option>
                            <option>External</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Initial Password :</label>
                        <div class="col-md-5 col-sm-5">
                          <input type="password" class="form-control" />
                        </div>
                        <div class="col-md-4 col-sm-4">
                          <div class="checkbox">
                            <label>
                              <input type="checkbox" />
                              Force Password Change
                            </label>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Status :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Active</option>
                            <option>Deactive</option>
                          </select>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-5 col-sm-5 col-xs-5">
                          <h3 class="text-center">Groups</h3>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2">
                        </div>
                        <div class="col-md-5 col-sm-5 col-xs-5">
                          <h3 class="text-center">Member of</h3>
                        </div>
                      </div>
                      <div class="row">
                        <div class="col-md-5 col-sm-5">
                          <select class="form-control" multiple="multiple" style="height: 150px;">
                            <option value="">Everyone</option>
                            <option value="">Internal Staff</option>
                            <option value="">Leadership</option>
                          </select>
                        </div>
                        <div class="col-md-2 col-sm-2">
                          <button class="btn btn-default btn-block btn-flat">
                            <i class="fa fa-long-arrow-left"></i>
                          </button>
                          <button class="btn btn-default btn-block btn-flat">
                            <i class="fa fa-long-arrow-right"></i>
                          </button>
                          <button class="btn btn-default btn-block btn-flat">All</button>
                          <button class="btn btn-default btn-block btn-flat">None</button>
                        </div>
                        <div class="col-md-5 col-sm-5">
                          <select class="form-control" multiple="multiple" style="height: 150px;">
                            <option value="">Everyone</option>
                            <option value="">Internal Staff</option>
                          </select>
                        </div>
                      </div>
                    </div>
                    <div class="box-footer">
                      <button class="btn btn-primary btn-flat">Save</button>
                      <a class="btn btn-default btn-flat" href="options_users.php">Back</a>
                    </div>
                  </form>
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
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <script>
      $(function () {
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>

  </body>
</html>