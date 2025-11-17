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
            Rules Updates
            <small>Reports</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                  <button type="button" class="btn btn-primary btn-flat">Send</button>
                  <button type="button" class="btn btn-primary btn-flat">Send Updates</button>
                  <button type="button" class="btn btn-primary btn-flat">Refresh</button>
                  <button type="button" class="btn btn-primary btn-flat">Defaults</button>
                </div>
                <div class="box-body">
                  <table class="table table-responsive">
                    <thead>
                    <tr>
                      <th>Select</th>
                      <th>Event Date</th>
                      <th>Activity</th>
                      <th>Event Type</th>
                      <th>Court Rule</th>
                      <th>Date Rule</th>
                      <th>Allee chance</th>
                      <th>Sdavis…</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>10/21/15</td>
                      <td>L/D to Serve Offer to Stipulate to entry of judgment</td>
                      <td>File and/or Serve</td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td>
                        OutLk: 1hr
                        <br>
                        Not. Day: 30,7,1
                      </td>
                      <td>None</td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>10/22/15</td>
                      <td>L/D to Serve Offer to Stipulate to entry of judgment</td>
                      <td>File and/or Serve</td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td>
                        None
                      </td>
                      <td>
                        OutLk: 30min
                        <br>
                        Not. Day: 0,10,0
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>10/23/15</td>
                      <td>L/D to Serve Offer to Stipulate to entry of judgment</td>
                      <td>File and/or Serve</td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td></td>
                      <td></td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>10/23/15</td>
                      <td>L/D to Serve Offer to Stipulate to entry of judgment</td>
                      <td>File and/or Serve</td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                      <td></td>
                      <td></td>
                    </tr>
                    </tbody>
                  </table>
                  <hr />
                  <div class="row">
                    <div class="col-md-6">
                      <div class="row">
                        <h3 class="text-center">Selected Events</h3>
                        <div class="col-md-5">
                          <table class="table table-responsive table-bordered">
                            <thead>
                            <tr>
                              <th>Date</th>
                              <th>Event</th>
                            </tr>
                            </thead>
                          </table>
                        </div>
                        <div class="col-md-2">
                          <button class="btn btn-default btn-block btn-flat">
                            <i class="fa fa-long-arrow-left"></i>
                          </button>
                          <button class="btn btn-default btn-block btn-flat">
                            <i class="fa fa-long-arrow-right"></i>
                          </button>
                          <button class="btn btn-default btn-block btn-flat">All</button>
                          <button class="btn btn-default btn-block btn-flat">None</button>
                        </div>
                        <div class="col-md-5">
                          <table class="table table-responsive table-bordered">
                            <thead>
                            <tr>
                              <th>Date</th>
                              <th>Event</th>
                            </tr>
                            </thead>
                          </table>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="row">
                        <h3 class="text-center">Selected Users</h3>
                        <div class="col-md-5">
                          <select class="form-control" multiple="multiple" style="height: 150px;">
                          </select>
                        </div>
                        <div class="col-md-2">
                          <button class="btn btn-default btn-block btn-flat">
                            <i class="fa fa-long-arrow-left"></i>
                          </button>
                          <button class="btn btn-default btn-block btn-flat">
                            <i class="fa fa-long-arrow-right"></i>
                          </button>
                          <button class="btn btn-default btn-block btn-flat">All</button>
                          <button class="btn btn-default btn-block btn-flat">None</button>
                        </div>
                        <div class="col-md-5">
                          <select class="form-control" multiple="multiple" style="height: 150px;">
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="row">
                    <div class="col-md-12">
                      <h4>Calendar Options</h4>
                      <form class="form-horizontal">
                        <div class="form-group">
                          <label class="col-md-3 control-label">Put on Calendar:</label>
                          <div class="col-md-9">
                            <select class="form-control auto-width">
                              <option>Yes</option>
                              <option>No</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="col-md-3 control-label">Outlook Reminder:</label>
                          <div class="col-md-9">
                            <select class="form-control auto-width">
                              <option>15min</option>
                            </select>
                          </div>
                        </div>
                        <div class="form-group">
                          <label class="col-md-3 control-label">Advanced Notification Days:</label>
                          <div class="col-md-3">
                            <div class="row">
                              <div class="col-md-3"><p class="detail">First:</p></div>
                              <div class="col-md-9"><input type="text" class="form-control auto-width" /></div>
                            </div>
                          </div>
                          <div class="col-md-3">
                            <div class="row">
                              <div class="col-md-3"><p class="detail">Second:</p></div>
                              <div class="col-md-9"><input type="text" class="form-control auto-width" /></div>
                            </div>
                          </div>
                          <div class="col-md-3">
                            <div class="row">
                              <div class="col-md-3"><p class="detail">Third:</p></div>
                              <div class="col-md-9"><input type="text" class="form-control auto-width" /></div>
                            </div>
                          </div>
                        </div>
                        <button class="btn btn-flat btn-primary">Apply</button>
                      </form>
                    </div>
                  </div>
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