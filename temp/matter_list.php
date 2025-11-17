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
    <link href="plugins/datatables/css/jquery.dataTables.css" rel="stylesheet" type="text/css" />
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
            Matter List
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="box box-primary">
            <div class="box-header">
              <div class="row">
                <div class="col-md-12">
                  <a href="matter_detail.php" class="btn btn-primary btn-flat">Detail</a>
                  <button type="button" class="btn btn-primary btn-flat">Delete</button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-primary btn-flat">Calendar</button>
                    <button type="button" class="btn btn-primary btn-flat dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                      <span class="caret"></span>
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                      <li><a href="calculate_new.php">New</a></li>
                      <li><a href="calculate_review.php">Review</a></li>
                      <li><a href="#">Report</a></li>
                    </ul>
                  </div>
                  <a href="matter_access.php" class="btn btn-primary btn-flat">Access</a>
                </div>
              </div>
            </div>
            <div class="box-body">
              <hr />
              <div class="row">
                <div class="col-md-12">
                  <form class="form-horizontal">
                    <div class="form-group">
                      <label class="col-md-3 col-xs-6 col-sm-3 control-label">Rules have Changed :</label>
                      <div class="col-md-9 col-xs-6 col-sm-9">
                        <p class="detail text-danger text-bold">
                          Yes
                        </p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-3 col-xs-6 col-sm-3 control-label">Automatic Matter Closures :</label>
                      <div class="col-md-9 col-xs-6 col-sm-9">
                        <p class="detail text-danger text-bold">
                          Yes
                        </p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-3 control-label">Filters :</label>
                      <div class="col-md-5">
                        <select class="form-control">
                          <option>My matters</option>
                          <option>Open matters</option>
                          <option>Closed matters</option>
                          <option>All matters</option>
                          <option>Matters with deadlines in 30 days</option>
                          <option>Impacted by Rule Changes</option>
                          <option>Automatic Closures</option>
                        </select>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
              <hr />
              <div class="table-responsive">
                <table id="matter_list" class="table table-bordered">
                  <thead>
                  <tr>
                    <th>
                      <label>
                        <input type="checkbox">
                      </label>
                    </th>
                    <th>Matter #</th>
                    <th width="300">Matter Name</th>
                    <th>Court</th>
                    <th>Client</th>
                    <th>Principal Attorney</th>
                    <th>Rule Change</th>
                    <th>Status</th>
                  </tr>
                  </thead>
                  <tfoot>
                  <tr>
                    <th></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                    <th><input type="text" class="form-control input-sm" /></th>
                  </tr>
                  </tfoot>
                  <tbody>
                  <tr>
                    <td>
                      <label>
                        <input type="checkbox">
                      </label>
                    </td>
                    <td>OGC-12-1234</td>
                    <td>CSU vs Smith</td>
                    <td>Superior Court of California - Los Angeles</td>
                    <td>San Luis Obispo</td>
                    <td>Andrea Gunn Eaton</td>
                    <td></td>
                    <td>Open</td>
                  </tr>
                  <tr>
                    <td>
                      <label>
                        <input type="checkbox">
                      </label>
                    </td>
                    <td>OGC-12-1235 </td>
                    <td>CSU vs Owens</td>
                    <td></td>
                    <td>San Jose</td>
                    <td>Ben</td>
                    <td>Impacted!</td>
                    <td>Closed</td>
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
                    <td>Open</td>
                  </tr>
                  </tbody>
                </table>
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
    <script src="plugins/datatables/js/jquery.dataTables.js" type="text/javascript"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <!-- page script -->
    <script type="text/javascript">
      $(document).ready(function(){
        // DataTable
        var table = $('#matter_list').DataTable({
          //"bFilter": false,
          "bLengthChange": false,
          "sDom": 'ltipr'
        });
        // Apply the search
        table.columns().eq(0).each(function(colIdx) {
          $('input', table.column(colIdx).footer()).on('keyup change', function () {
            table
              .column(colIdx)
              .search(this.value)
              .draw();
          });
        });
        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });
      });
    </script>

  </body>
</html>