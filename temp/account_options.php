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
            Options
            <small>Account</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                  <h2>General</h2>
                </div>
                <div class="box-body">
                  <form class="form-horizontal">
                    <div class="box-body">
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Default Jurisdiction :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Superior Court of California - Los Angeles</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Appointment & Task :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>All rules events are appointments</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Add Court Rule to Body :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Rule Text</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Add Date Rule to Body :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Yes</option>
                            <option>No</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Recalculated Events :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Update event dates only</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Show Excluded Events :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Yes</option>
                            <option>No</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                  <h2>Appointment</h2>
                </div>
                <div class="box-body">
                  <form class="form-horizontal">
                    <div class="box-body">
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Appointment Length (minutes) :</label>
                        <div class="col-md-9 col-sm-9">
                          <input type="number" class="form-control auto-width" maxlength="2" min="0" step="1" value="60" />
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Reminder (minutes) :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>None</option>
                            <option>0 minutes</option>
                            <option>5 minutes</option>
                            <option>10 minutes</option>
                            <option selected>15 minutes</option>
                            <option>30 minutes</option>
                            <option>1 hour</option>
                            <option>2 hours</option>
                            <option>3 hours</option>
                            <option>4 hours</option>
                            <option>5 hours</option>
                            <option>6 hours</option>
                            <option>7 hours</option>
                            <option>8 hours</option>
                            <option>9 hours</option>
                            <option>10 hours</option>
                            <option>11 hours</option>
                            <option>0.5 days</option>
                            <option>1 day</option>
                            <option>2 days</option>
                            <option>3 days</option>
                            <option>4 days</option>
                            <option>1 week</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Advance Notice (days) :</label>
                        <div class="col-md-3 col-sm-9">
                          <div class="row">
                            <div class="col-md-3 col-sm-1"><p class="detail">First:</p></div>
                            <div class="col-md-9 col-sm-9"><input type="text" class="form-control auto-width" value="30" /></div>
                          </div>
                        </div>
                        <div class="col-md-3 col-sm-9 col-md-offset-0 col-sm-offset-3">
                          <div class="row">
                            <div class="col-md-3 col-sm-1"><p class="detail">Second:</p></div>
                            <div class="col-md-9 col-sm-9"><input type="text" class="form-control auto-width" value="7" /></div>
                          </div>
                        </div>
                        <div class="col-md-3 col-sm-9 col-md-offset-0 col-sm-offset-3">
                          <div class="row">
                            <div class="col-md-3 col-sm-1"><p class="detail">Third:</p></div>
                            <div class="col-md-9 col-sm-9"><input type="text" class="form-control auto-width" value="1" /></div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Default Category :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Court Rules</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">All Day Appointment Status :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Free</option>
                            <option>Working Elsewhere</option>
                            <option>Tentative</option>
                            <option>Busy</option>
                            <option>Out of Office</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Appointment w/Time Status :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Free</option>
                            <option>Working Elsewhere</option>
                            <option>Tentative</option>
                            <option>Busy</option>
                            <option>Out of Office</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Case Name Location :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Append to Body</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-3 col-sm-3 control-label">Custom Text Location :</label>
                        <div class="col-md-9 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Append to Body</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </form>
                </div>
                <div class="box-footer">
                  <a class="btn btn-primary btn-flat" href="matter_list.php">Save</a>
                  <a class="btn btn-default btn-flat" href="matter_list.php">Cancel</a>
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