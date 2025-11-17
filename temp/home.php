<!DOCTYPE html>
<html>
  <head>
    <meta charset="UTF-8">
    <title>eCounsel</title>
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
            Home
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
                  <h2>Matter List</h2>
                </div>
                <div class="box-body">
                  <div class="row">
                    <div class="col-md-12">
                      <div class="btn-group">
                        <button type="button" class="btn btn-primary">Calendar</button>
                        <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                          <span class="caret"></span>
                          <span class="sr-only">Toggle Dropdown</span>
                        </button>
                        <ul class="dropdown-menu" role="menu">
                          <li><a href="calculate_new.php">New</a></li>
                          <li><a href="calculate_events.php">Review</a></li>
                          <li><a href="calculate_recalculate.php">Recalculate</a></li>
                          <li><a href="#">Report</a></li>
                        </ul>
                      </div>
                      <button class="btn btn-primary">Contacts</button>
                      <button class="btn btn-primary">Send</button>
                    </div>
                  </div>
                  <hr />
                  <table id="matter_list" class="table table-responsive">
                    <thead>
                    <tr>
                      <th>Select</th>
                      <th>Matter Number</th>
                      <th>Matter Name</th>
                      <th>Court</th>
                      <th>Client</th>
                      <th>Principal Attorney</th>
                      <th>Rule Change</th>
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
                      <td>OGC-12-1234</td>
                      <td>CSU vs Smith</td>
                      <td></td>
                      <td>Long Beach</td>
                      <td>Beth</td>
                      <td></td>
                      <td>
                        <button class="btn btn-success">View</button>
                        <button class="btn btn-success">Edit</button>
                        <button class="btn btn-success">Participants</button>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>OGC-12-1235</td>
                      <td>CSU vs Owens</td>
                      <td></td>
                      <td>San Jose</td>
                      <td>Ben</td>
                      <td>Impacted!</td>
                      <td>
                        <button class="btn btn-success">View</button>
                        <button class="btn btn-success">Edit</button>
                        <button class="btn btn-success">Participants</button>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox">
                        </label>
                      </td>
                      <td>OGC-12-1236</td>
                      <td>CSU vs James</td>
                      <td></td>
                      <td>CO</td>
                      <td>Barbara</td>
                      <td></td>
                      <td>
                        <button class="btn btn-success">View</button>
                        <button class="btn btn-success">Edit</button>
                        <button class="btn btn-success">Participants</button>
                      </td>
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
    <!-- DATA TABES SCRIPT -->
    <script src="plugins/datatables/jquery.dataTables.js" type="text/javascript"></script>
    <script src="plugins/datatables/dataTables.bootstrap.js" type="text/javascript"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.min.js" type="text/javascript"></script>
    <!-- page script -->
    <script type="text/javascript">
      $(function () {
        $('#matter_list').dataTable({
          "bPaginate": true,
          "bLengthChange": false,
          "bFilter": true,
          "bSort": true,
          "bInfo": true,
          "bAutoWidth": false
        });
      });
    </script>

  </body>
</html>