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
            Matter Access
          </h1>
        </section>

        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                </div>
                <div class="box-body">
                  <table id="matter_list" class="table table-responsive">
                    <thead>
                    <tr>
                      <th>Participants</th>
                      <th>Email</th>
                      <th>Access</th>
                      <th>Receive Notifications</th>
                      <th>Receive Appointments</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td>
                        <input type="text" class="form-control" value="Allee Chance" />
                      </td>
                      <td>
                        <input type="email" class="form-control" value="allee.chance@yahoo.com" />
                      </td>
                      <td>
                        <select class="form-control">
                          <option>Administer</option>
                          <option>Edit</option>
                          <option>View</option>
                          <option>No Access</option>
                        </select>
                      </td>
                      <td>
                        <select class="form-control">
                          <option>Yes</option>
                          <option>No</option>
                        </select>
                      </td>
                      <td>
                        <select class="form-control">
                          <option>Yes</option>
                          <option>No</option>
                        </select>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <input type="text" class="form-control" value="Scott Davis" />
                      </td>
                      <td>
                        <input type="email" class="form-control" value="sdavis@calendarrules.com" />
                      </td>
                      <td>
                        <select class="form-control">
                          <option>Administer</option>
                          <option>Edit</option>
                          <option>View</option>
                          <option>No Access</option>
                        </select>
                      </td>
                      <td>
                        <select class="form-control">
                          <option>Yes</option>
                          <option>No</option>
                        </select>
                      </td>
                      <td>
                        <select class="form-control">
                          <option>Yes</option>
                          <option>No</option>
                        </select>
                      </td>
                    </tr>
                    </tbody>
                  </table>
                </div>
                <div class="box-footer">
                  <a class="btn btn-primary btn-flat" href="matter_list.php">Save</a>
                  <a class="btn btn-default btn-flat" href="matter_list.php">Cancel</a>
                </div>
              </div>
            </div>
          </div>
        </section>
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