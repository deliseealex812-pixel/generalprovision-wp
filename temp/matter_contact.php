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
  <body class="skin-blue sidebar-collapse sidebar-open">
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
            Matter Contact
          </h1>
          <ol class="breadcrumb">
            <li>Alexander Pierce</li>
          </ol>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                  <div class="row">
                    <div class="col-md-12">
                      <button type="button" class="btn btn-primary">Save</button>
                      <a href="matter_detail.php" class="btn btn-primary">Send</a>
                      <button type="button" class="btn btn-primary">Send Updates</button>
                      <button class="btn btn-primary">Refresh</button>
                      <button class="btn btn-primary">Details</button>
                    </div>
                  </div>
                </div>
                <div class="box-body">
                  <table class="table table-responsive">
                    <thead>
                    <tr>
                      <th>Select</th>
                      <th>Group</th>
                      <th>Email Address</th>
                      <th>Matter Admin</th>
                      <th>View</th>
                      <th>Date Rule</th>
                      <th>#</th>
                      <th>#</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td></td>
                      <td>Allee.chance@yahoo.com</td>
                      <td>Y/N</td>
                      <td>Y/N</td>
                      <td><a class="btn btn-success btn-sm">View</a></td>
                      <td>
                        OutLk: 1 hr Not.<br>
                        Day: 30,7,1
                      </td>
                      <td>None</td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td><a class="btn btn-success btn-sm">View</a></td>
                      <td>None</td>
                      <td>
                        OutLk: 30min<br>
                        Not. Day: 0,10,0
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td></td>
                      <td><a class="btn btn-success btn-sm">View</a></td>
                      <td>(blank because not modified)</td>
                      <td></td>
                    </tr>
                    </tbody>
                  </table>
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
    <script src="dist/js/app.min.js" type="text/javascript"></script>

  </body>
</html>