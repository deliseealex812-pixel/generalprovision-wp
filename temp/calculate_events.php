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
            Calculate Events
            <small>Calculate Deadlines</small>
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
                </div>
                <div class="box-body">
                  <table class="table table-responsive">
                    <tbody>
                    <tr>
                      <th>Task</th>
                      <th>Appointment</th>
                      <th>Event Date</th>
                      <th>Activity</th>
                      <th>Event Type</th>
                      <th>Reminder</th>
                      <th>Court Rule</th>
                      <th>Date Rule</th>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>05/24/2013</td>
                      <td>L/D to service Notice to Deposition(to Aovid Protective Order Based on Lack)</td>
                      <td>Appear or Attend</td>
                      <td>
                        <select class="form-control">
                          <option>None</option>
                          <option>0 minutes</option>
                          <option>5 minutes</option>
                          <option>10 minutes</option>
                          <option>15 minutes</option>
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
                      </td>
                      <td><button class="btn btn-block btn-success">View</button></td>
                      <td><button class="btn btn-block btn-success">View</button></td>
                    </tr>
                    <tr>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>
                        <label>
                          <input type="checkbox"/>
                        </label>
                      </td>
                      <td>05/24/2013</td>
                      <td>L/D to service Notice to Deposition(to Aovid Protective Order Based on Lack)</td>
                      <td>Appear or Attend</td>
                      <td>
                        <select class="form-control">
                          <option>None</option>
                          <option>0 minutes</option>
                          <option>5 minutes</option>
                          <option>10 minutes</option>
                          <option>15 minutes</option>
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
                      </td>
                      <td><button class="btn btn-block btn-success">View</button></td>
                      <td><button class="btn btn-block btn-success">View</button></td>
                    </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                  <h2>ADD CHECKED EVENTS</h2>
                </div>
                <div class="box-body">
                  <form class="form-horizontal">
                    <div class="box-body">
                      <div class="form-group">
                        <label class="col-md-4 control-label">Jurisdiction :</label>
                        <div class="col-md-8">
                          <select class="form-control">
                            <option>TBD values</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Trigger :</label>
                        <div class="col-md-8">
                          <select class="form-control">
                            <option>TBD values</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Trigger Date :</label>
                        <div class="col-md-4">
                          <div class="input-group">
                            <input type="text" class="form-control datepicker" data-date-format="mm/dd/yyyy"/>
                            <div class="input-group-addon">
                              <i class="fa fa-clock-o"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Trigger Time :</label>
                        <div class="col-md-4">
                          <div class="bootstrap-timepicker">
                            <div class="input-group">
                              <input type="text" class="form-control timepicker"/>
                              <div class="input-group-addon">
                                <i class="fa fa-clock-o"></i>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Service Type :</label>
                        <div class="col-md-8">
                          <select class="form-control">
                            <option>Personally (By Hand)</option>
                            <option>By Mail</option>
                            <option>By Fax</option>
                            <option>Electronically</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Category :</label>
                        <div class="col-md-8">
                          <select class="form-control">
                            <option>Court Rules</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Case Name :</label>
                        <div class="col-md-6">
                          <select class="form-control">
                          </select>
                        </div>
                        <div class="col-md-2">
                          <button class="btn btn-success btn-block">Cases</button>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 control-label">Text :</label>
                        <div class="col-md-8">
                          <textarea class="form-control"></textarea>
                        </div>
                      </div>
                    </div>
                    <div class="box-footer">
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
    <script src="dist/js/app.min.js" type="text/javascript"></script>

  </body>
</html>