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
    <!-- Bootstrap date Picker -->
    <link href="plugins/datepicker/datepicker3.css" rel="stylesheet"/>
    <!-- Bootstrap time Picker -->
    <link href="plugins/timepicker/bootstrap-timepicker.min.css" rel="stylesheet"/>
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
        <section class="content-header full-width">
          <a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button">
            <span class="sr-only">Toggle navigation</span>
          </a>
          <h1>
            Review Calculated Events
            <small>Calculate Deadlines</small>
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary full-width">
                <div class="box-header">
                  <button type="button" class="btn btn-primary btn-flat">New Trigger</button>
                  <a class="btn btn-primary btn-flat" href="calculate_new.php">New Activity</a>
                  <button type="button" class="btn btn-primary btn-flat">Save</button>
                  <button type="button" class="btn btn-primary btn-flat">Delete</button>
                  <button type="button" class="btn btn-primary btn-flat">Send</button>
                  <button type="button" class="btn btn-primary btn-flat">Send Updates</button>
                  <button type="button" class="btn btn-primary btn-flat">Refresh</button>
                  <button type="button" class="btn btn-primary btn-flat">Defaults</button>
                  <a href="matter_access.php" class="btn btn-primary btn-flat">Matter Access</a>
                  <button type="button" class="btn btn-primary btn-flat">Export</button>
                  <div class="btn-group">
                    <button type="button" class="btn btn-primary btn-flat">Options</button>
                    <button type="button" class="btn btn-primary btn-flat dropdown-toggle" data-toggle="dropdown" aria-expanded="false">
                      <span class="caret"></span>
                      <span class="sr-only">Toggle Dropdown</span>
                    </button>
                    <ul class="dropdown-menu" role="menu">
                      <li><a href="#" data-toggle="modal" data-target="#modalCalendarTree">Calendar Tree</a></li>
                      <li><a href="#" data-toggle="modal" data-target="#modalTrigger">View/Recalculate Trigger</a></li>
                      <li><a href="#" data-toggle="modal" data-target="#modalCustomNotification">Notifications</a></li>
                      <li><a href="#" data-toggle="modal" data-target="#modalCustomColumn">Columns</a></li>
                    </ul>
                  </div>
                  <form class="form-horizontal">
                    <div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label">Rules have Changed :</label>
                      <div class="col-md-10 col-sm-10">
                        <p class="detail text-danger text-bold">
                          Yes. Recalculate to see changes or view report
                        </p>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label">Matter Closed :</label>
                      <div class="col-md-4 col-sm-4">
                        <p class="detail text-danger text-bold">
                          Yes. Cancel remaining appointments?
                        </p>
                      </div>
                      <div class="col-md-6 col-sm-6">
                        <button type="button" class="btn btn-default btn-flat">Yes</button>
                        <button type="button" class="btn btn-default btn-flat">No</button>
                      </div>
                    </div>
                    <div class="form-group">
                      <label class="col-md-2 col-sm-2 control-label">Program Notification Defaults:</label>
                      <div class="col-md-10 col-sm-10">
                        Outlook Reminder 15 minutes. Advance Notification Days 30, 7, 1
                      </div>
                    </div>
                  </form>
                </div>
                <hr />
                <div class="box-body">

                  <hr />
                  <div class="table-responsive scrollable" style="margin-top: 10px;">
                    <table class="table table-bordered" id="tbl_review_list">
                      <thead>
                      <tr>
                        <th width="50">
                          Sel
                          <label>
                            <input type="checkbox"/>
                          </label>
                        </th>
                        <th width="100">Matter ID</th>
                        <th width="500">Matter Name</th>
                        <th>Client</th>
                        <th>Trigger Date</th>
                        <th>Trigger</th>
                        <th>Event Date</th>
                        <th width="80">Event<br>Date<br>Changed</th>
                        <th>Activity</th>
                        <th>Event Type</th>
                        <th>Event Status</th>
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
                        <td>12-1234</td>
                        <td>WXYZ v. CSULA et al, George Jones v. CSULA, Chris Cross and Santa Maria</td>
                        <td>San Luis Obispo</td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/21/2015" data-date-format="mm/dd/y"/></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" /></td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/21/2015" data-date-format="mm/dd/y"/></td>
                        <td><a href="#" data-toggle="modal" data-target="#modalEventDateChanged" data-tooltip="tooltip" title="Opposing counsel requested date changed">Yes</a></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" value="L/D to Serve Offer to Stipulate to entry of judgment" /></td>
                        <td>File and/or Serve</td>
                        <td>
                          <select class="form-control">
                            <option></option>
                            <option>Closed</option>
                          </select>
                        </td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: 1hr
                            <br>
                            Not. Day: 30,7,1
                          </a>
                        </td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">None</a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <label>
                            <input type="checkbox"/>
                          </label>
                        </td>
                        <td>12-1234</td>
                        <td>WXYZ v. CSULA et al, George Jones v. CSULA, Chris Cross and Santa Maria</td>
                        <td>San Luis Obispo</td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/21/2015" data-date-format="mm/dd/y"/></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" /></td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/22/2015" data-date-format="mm/dd/y"/></td>
                        <td><a href="#" data-toggle="modal" data-target="#modalEventDateChanged" data-tooltip="tooltip" title="Opposing counsel requested date changed">Yes</a></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" value="L/D to Serve Offer to Stipulate to entry of judgment" /></td>
                        <td>File and/or Serve</td>
                        <td>
                          <select class="form-control">
                            <option></option>
                            <option>Closed</option>
                          </select>
                        </td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: none
                            <br>
                            Not. Day: none
                          </a>
                        </td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: none
                            <br>
                            Not. Day: none
                          </a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <label>
                            <input type="checkbox"/>
                          </label>
                        </td>
                        <td>12-1234</td>
                        <td>WXYZ v. CSULA et al, George Jones v. CSULA, Chris Cross and Santa Maria</td>
                        <td>San Luis Obispo</td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/21/2015" data-date-format="mm/dd/y"/></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" /></td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/23/2015" data-date-format="mm/dd/y"/></td>
                        <td><a href="#" data-toggle="modal" data-target="#modalEventDateChanged" data-tooltip="tooltip" title="Opposing counsel requested date changed">Yes</a></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" value="L/D to Serve Offer to Stipulate to entry of judgment" /></td>
                        <td>File and/or Serve</td>
                        <td>
                          <select class="form-control">
                            <option></option>
                            <option>Closed</option>
                          </select>
                        </td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: 15 min
                            <br>
                            Not. Day: 30,7,1
                          </a>
                        </td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: 15 min
                            <br>
                            Not. Day: 30,7,1
                          </a>
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <label>
                            <input type="checkbox"/>
                          </label>
                        </td>
                        <td>12-1234</td>
                        <td>WXYZ v. CSULA et al, George Jones v. CSULA, Chris Cross and Santa Maria</td>
                        <td>San Luis Obispo</td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/21/2015" data-date-format="mm/dd/y"/></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" /></td>
                        <td><input type="text" class="form-control auto-width datepicker" value="10/23/2015" data-date-format="mm/dd/y"/></td>
                        <td><a href="#" data-toggle="modal" data-target="#modalEventDateChanged" data-tooltip="tooltip" title="Opposing counsel requested date changed">Yes</a></td>
                        <td><input type="text" class="form-control" style="min-width: 262px;" value="L/D to Serve Offer to Stipulate to entry of judgment" /></td>
                        <td>File and/or Serve</td>
                        <td>
                          <select class="form-control">
                            <option></option>
                            <option>Closed</option>
                          </select>
                        </td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: 15 min
                            <br>
                            Not. Day: 30,7,1
                          </a>
                        </td>
                        <td>
                          <a href="#" data-toggle="modal" data-target="#modalUserColumn">
                            OutLk: 15 min
                            <br>
                            Not. Day: 30,7,1
                          </a>
                        </td>
                      </tr>
                      </tbody>
                    </table>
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

    <div class="modal fade" id="modalCalendarTree" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Calendar Tree</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-5">
                <select class="form-control" multiple>
                  <option>All Matters</option>
                  <option>CSU vs Jones</option>
                  <option>CSU vs Smith</option>
                  <option>CSU vs Ward</option>
                </select>
              </div>
              <div class="col-md-7">
                <select class="form-control" multiple>
                  <option>All triggers</option>
                  <option>2015-02-01 Arbitration--Assignment to Arbitration</option>
                  <option>2015-03-01 Arbitration--Appointment to Arbitration</option>
                  <option>2015-06-01 Arbitration--Application to Correct Contractual Arbitration Award Delivered or Mailed</option>
                </select>
              </div>
            </div>
            <form class="form-horizontal" style="margin-top: 5px;">
              <div class="form-group">
                <label class="col-md-4 col-sm-4 control-label">Date From :</label>
                <div class="col-md-3 col-sm-3">
                  <input type="text" class="form-control datepicker" data-date-format="mm/dd/y"/>
                </div>
                <label class="col-md-2 col-sm-2 control-label">To :</label>
                <div class="col-md-3 col-sm-3">
                  <input type="text" class="form-control datepicker" data-date-format="mm/dd/y"/>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4 col-sm-4 control-label">User Name :</label>
                <div class="col-md-8 col-sm-8">
                  <select class="form-control auto-width">
                    <option></option>
                    <option>Allee Chance</option>
                    <option>Scott Davis</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4 col-sm-4 control-label">Appointments :</label>
                <div class="col-md-8 col-sm-8">
                  <select class="form-control auto-width">
                    <option>All</option>
                    <option>Sent</option>
                    <option>Not Sent</option>
                  </select>
                </div>
              </div>
              <div class="form-group">
                <label class="col-md-4 col-sm-4 control-label">Rule Updates Only :</label>
                <div class="col-md-8 col-sm-8">
                  <label>
                    <input type="checkbox" />
                  </label>
                </div>
              </div>
            </form>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-flat btn-primary" data-dismiss="modal">Apply</button>
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Cancel</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <div class="modal fade" id="modalTrigger" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">View/Recalculate Trigger</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <form class="form-horizontal">
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Matter Name :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        CSU vs Smith
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Jurisdiction :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        Superior Court of California – Los Angeles
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Trigger :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        Arbitration--Assignment to Arbitration
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Trigger Date :</label>
                    <div class="col-md-3 col-sm-3">
                      <div class="input-group">
                        <input type="text" class="form-control datepicker" data-date-format="mm/dd/y"/>
                        <div class="input-group-addon">
                          <i class="fa fa-clock-o"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Trigger Time :</label>
                    <div class="col-md-3 col-sm-3">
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
                    <label class="col-md-4 col-sm-4 control-label">Reason for Recalculation :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        Lorem ipsum dolor sit amet, consectetur adipiscing
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Service Type :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        Service by Hand
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Category :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        Court Rule
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Text :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus semper metus arcu, eget dictum risus vulputate ac. Proin lacinia nulla ut congue egestas. Sed semper ultrices mauris, at consectetur sapien consequat at. Integer non auctor mi. Nunc aliquam dapibus aliquet. Sed fermentum consectetur ornare. Pellentesque luctus et lectus laoreet ullamcorper. Nulla ut dui lacus. Aliquam convallis porttitor lacinia.
                      </p>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="col-md-4 col-sm-4 control-label">Appointments Sent :</label>
                    <div class="col-md-8 col-sm-8">
                      <p class="detail">
                        No
                      </p>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-flat btn-primary" data-dismiss="modal">Recalculate</button>
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Cancel</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <div class="modal fade" id="modalCustomColumn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Columns</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-8 col-sm-8">
                <select class="form-control" multiple="multiple" style="height: 150px;">
                  <option>Event Type</option>
                  <option>Court Rule</option>
                  <option>Date Rule</option>
                  <option>All Participants</option>
                  <option>Allee Chance</option>
                  <option>Scott Davis</option>
                </select>
              </div>
              <div class="col-md-4 col-sm-4">
                <button class="move_un btn btn-default btn-block">Move Up</button>
                <button class="move_un btn btn-default btn-block">Move Down</button>
                <label style="margin-top: 10px;">
                  <input type="checkbox" />
                  Hide
                </label>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-flat btn-primary" data-dismiss="modal">Apply</button>
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Cancel</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <div class="modal fade" id="modalCustomNotification" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Notifications</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <p>To change the notifications for selected users or events, select the events of interest and then build a list of users you want impacted by the change. This tool can be used to change notifications or remove them entirely</p>
                <div class="row">
                  <div class="col-md-5 col-sm-5"><h3 class="text-center">Selected Users</h3></div>
                  <div class="col-md-2 col-sm-2"></div>
                  <div class="col-md-5 col-sm-5"><h3 class="text-center">All Users</h3></div>
                </div>
                <div class="row">
                  <div class="col-md-5 col-sm-5">
                    <select class="form-control" multiple="multiple" style="height: 150px;">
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
                    <input type="text" class="form-control" />
                    <select class="form-control" multiple="multiple" style="height: 110px; margin-top: 5px;">
                    </select>
                  </div>
                </div>
                <div class="row">
                  <div class="col-md-12">
                    <h4>Calendar Options</h4>
                    <form class="form-horizontal">
                      <div class="form-group">
                        <label class="col-md-4 col-sm-4 control-label">Put on Calendar:</label>
                        <div class="col-md-8 col-sm-8">
                          <select class="form-control auto-width">
                            <option>Yes</option>
                            <option>No</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 col-sm-4 control-label">Outlook Reminder:</label>
                        <div class="col-md-8 col-sm-8">
                          <select class="form-control auto-width">
                            <option>15min</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-4 col-sm-4 control-label">Advanced Notification Days:</label>
                        <div class="col-md-8 col-sm-8">
                          <div class="row">
                            <div class="col-md-3"><p class="detail">First:</p></div>
                            <div class="col-md-9"><input type="text" class="form-control auto-width" /></div>
                            <div class="col-md-3"><p class="detail">Second:</p></div>
                            <div class="col-md-9"><input type="text" class="form-control auto-width" /></div>
                            <div class="col-md-3"><p class="detail">Third:</p></div>
                            <div class="col-md-9"><input type="text" class="form-control auto-width" /></div>
                          </div>
                        </div>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-flat btn-primary" data-dismiss="modal">Apply</button>
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Cancel</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <div class="modal fade" id="modalEventDateChanged" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Event Date Changed Reason</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <textarea class="form-control">Opposing counsel requested date changed</textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary btn-flat">Save</button>
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Cancel</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <div class="modal fade" id="modalUserColumn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title"></h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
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
                        <div class="col-md-9"><input type="text" class="form-control" /></div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="row">
                        <div class="col-md-3"><p class="detail">Second:</p></div>
                        <div class="col-md-9"><input type="text" class="form-control" /></div>
                      </div>
                    </div>
                    <div class="col-md-3">
                      <div class="row">
                        <div class="col-md-3"><p class="detail">Third:</p></div>
                        <div class="col-md-9"><input type="text" class="form-control" /></div>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary btn-flat" data-dismiss="modal">Save</button>
            <button type="button" class="btn btn-default btn-flat" data-dismiss="modal">Cancel</button>
          </div>
        </div><!-- /.modal-content -->
      </div><!-- /.modal-dialog -->
    </div><!-- /.modal -->

    <!-- jQuery 2.1.3 -->
    <script src="plugins/jQuery/jQuery-2.1.3.min.js"></script>
    <!-- jQuery UI 1.11.2 -->
    <script src="http://code.jquery.com/ui/1.11.2/jquery-ui.min.js" type="text/javascript"></script>
    <!-- Bootstrap 3.3.2 JS -->
    <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
    <!-- bootstrap date picker -->
    <script src="plugins/datepicker/bootstrap-datepicker.js" type="text/javascript"></script>
    <!-- bootstrap time picker -->
    <script src="plugins/timepicker/bootstrap-timepicker.min.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.js" type="text/javascript"></script>

    <!-- Page script -->
    <script type="text/javascript">
      $(document).ready(function() {
        $('.btn-widget').on('click', function(e) {
          e.preventDefault();
          var link = $(this).attr('data-link');
          $('.widget').addClass('hide');
          $('.widget[data-link="' + link + '"]').removeClass('hide');
        });
      });

      $(function () {
        //Datepicker
        $('.datepicker').datepicker({
          format: 'mm/dd/yyyy'
        })

        //Timepicker
        $(".timepicker").timepicker({
          showInputs: false
        });

        $('input').iCheck({
          checkboxClass: 'icheckbox_square-blue',
          radioClass: 'iradio_square-blue',
          increaseArea: '20%' // optional
        });

        $('#btn_new').on('click', function() {
          var tr =
            '<tr class="new-column">' +
              '<td>' +
                '<label>' +
                  '<input type="checkbox"/>' +
                '</label>' +
              '</td>' +
              '<td>' +
                '<input type="text" class="form-control" />' +
              '</td>' +
              '<td>' +
                '<input type="text" class="form-control" />' +
              '</td>' +
              '<td>' +
                '<input type="text" class="form-control" />' +
              '</td>' +
              '<td>' +
                '<input type="text" class="form-control auto-width datepicker" value="" data-date-format="mm/dd/y"/>' +
              '</td>' +
              '<td>' +
                '<a href="#" data-toggle="modal" data-target="#modalEventDateChanged">Yes</a>' +
              '</td>' +
              '<td>' +
                '<input type="text" class="form-control input-sm" value="" />' +
              '</td>' +
              '<td>' +
                '<input type="text" class="form-control input-sm" value="" />' +
              '</td>' +
              '<td>' +
                '<select class="form-control">' +
                  '<option></option>' +
                  '<option>Closed</option>' +
                '</select>' +
              '</td>' +
              '<td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>' +
              '<td><a href="#" class="btn btn-default btn-block btn-flat">View</a></td>' +
              '<td></td>' +
              '<td></td>' +
            '</tr>';

          $('#tbl_review_list tbody').append(tr);

          $('.new-column input').iCheck({
            checkboxClass: 'icheckbox_square-blue',
            radioClass: 'iradio_square-blue',
            increaseArea: '20%' // optional
          });

          $('.new-column .datepicker').datepicker({
            format: 'mm/dd/yyyy'
          });

          $('.new-column').removeClass('new-column');
        });
      });
    </script>

  </body>
</html>