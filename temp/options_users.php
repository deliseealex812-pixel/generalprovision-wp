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
    <!-- jsTree style -->
    <link href="plugins/jsTree/themes/default/style.css" rel="stylesheet" type="text/css" />
    <link href="plugins/jsTree/themes/default-dark/style.css" rel="stylesheet" type="text/css" />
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
            Users
            <small>Program Options</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                  <button type="button" class="btn btn-primary btn-flat">New</button>
                  <a href="options_user_detail.php" class="btn btn-primary btn-flat">Detail</a>
                  <button type="button" class="btn btn-primary btn-flat">Delete</button>
                  <a href="matter_list.php" class="btn btn-primary btn-flat">Matters</a>
                </div>
                <div class="box-body">
                  <table id="matter_list" class="table table-responsive">
                    <thead>
                    <tr>
                      <th>Select</th>
                      <th>User Name</th>
                      <th>User ID</th>
                      <th>Email Address</th>
                      <th>Type</th>
                      <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>Allee Chance</td>
                      <td>achance</td>
                      <td>allee.chance@yahoo.com</td>
                      <td>Internal</td>
                      <td>Active</td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>Sue Westover</td>
                      <td>swestover</td>
                      <td>swestover@calstate.edu</td>
                      <td>Internal</td>
                      <td>Active</td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>Andy Jones</td>
                      <td>gajones</td>
                      <td>gajones@calstate.edu</td>
                      <td>Internal</td>
                      <td>Active</td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>Fred Astaire</td>
                      <td></td>
                      <td>fred@astaire.com</td>
                      <td>External</td>
                      <td>Active</td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>Ray Gunn</td>
                      <td></td>
                      <td>ray@gunn.com</td>
                      <td>External</td>
                      <td>Deactivated</td>
                    </tr>
                    </tbody>
                  </table>
                </div>
                <div class="box-footer">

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