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
    <!-- iCheck -->
    <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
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
            Calculate New
          </h1>
        </section>

        <!-- Main content -->
        <section class="content">
          <div class="row">
            <div class="col-md-12">
              <div class="box box-primary">
                <div class="box-header">
                </div>
                <div class="box-body">
                  <div class="clearfix"></div>
                  <form class="form-horizontal">
                    <div class="box-body">
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Matter Name :</label>
                        <div class="col-md-10 col-sm-9">
                          <p class="detail">CSU vs Smith</p>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Jurisdiction :</label>
                        <div class="col-md-10 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Superior Court of California – Los Angeles</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Trigger :</label>
                        <div class="col-md-10 col-sm-9">
                          <select class="form-control auto-width pull-left">
                            <option>Arbitration--Assignment to Arbitration</option>
                          </select>
                          <a class="btn btn-primary btn-flat pull-left" href="#" data-toggle="modal" data-target="#modalAdvancedSearch" style="margin-left: 5px;"><i class="fa fa-search"></i></a>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Trigger Date :</label>
                        <div class="col-md-3 col-sm-3">
                          <div class="input-group">
                            <input type="text" class="form-control datepicker" data-date-format="mm/dd/yyyy"/>
                            <div class="input-group-addon">
                              <i class="fa fa-clock-o"></i>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Trigger Time :</label>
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
                        <label class="col-md-2 col-sm-3 control-label">Service Type :</label>
                        <div class="col-md-10 col-sm-9">
                          <select class="form-control  auto-width">
                            <option>Personally (By Hand)</option>
                            <option>By Mail</option>
                            <option>By Fax</option>
                            <option>Electronically</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Category :</label>
                        <div class="col-md-10 col-sm-9">
                          <select class="form-control auto-width">
                            <option>Court Rules</option>
                            <option>TBD</option>
                          </select>
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-md-2 col-sm-3 control-label">Text :</label>
                        <div class="col-md-10 col-sm-9">
                          <textarea class="form-control"></textarea>
                        </div>
                      </div>
                    </div>
                    <div class="box-footer">
                      <a href="calculate_review.php" class="btn btn-primary btn-flat">Continue</a>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </section><!-- /.content -->
      </div><!-- /.content-wrapper -->
    </div><!-- ./wrapper -->

    <div class="modal fade" id="modalAdvancedSearch" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
            <h4 class="modal-title">Advanced Search</h4>
          </div>
          <div class="modal-body">
            <div class="row">
              <div class="col-md-12">
                <p>Search through the following for trigger suggestions:</p>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" />
                    Triggers
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" />
                    Events
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" />
                    Rule Text
                  </label>
                </div>
                <div class="checkbox">
                  <label>
                    <input type="checkbox" />
                    Rule ID
                  </label>
                </div>
                <div class="row">
                  <div class="col-md-2">
                    <p class="detail">Phrase:</p>
                  </div>
                  <div class="col-md-10">
                    <input type="text" class="form-control" />
                  </div>
                </div>
                <button class="btn btn-primary btn-flat">Search</button>
                <hr />
                <div class="row">
                  <div class="col-md-12 table-responsive">
                    <table class="table table-bordered">
                      <thead>
                      <tr>
                        <th width="50">Sel</th>
                        <th>Trigger</th>
                      </tr>
                      </thead>
                      <tbody>
                      <tr>
                        <td>
                          <label>
                            <input type="checkbox" />
                          </label>
                        </td>
                        <td>
                          Test 123
                        </td>
                      </tr>
                      <tr>
                        <td>
                          <label>
                            <input type="checkbox" />
                          </label>
                        </td>
                        <td>
                          Test 123
                        </td>
                      </tr>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-primary btn-flat" data-dismiss="modal">Select</button>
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
    <!-- FastClick -->
    <script src='plugins/fastclick/fastclick.min.js'></script>
    <!-- AdminLTE App -->
    <script src="dist/js/app.js" type="text/javascript"></script>
    <!-- iCheck -->
    <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>

    <!-- Page script -->
    <script type="text/javascript">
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
      });
    </script>
  </body>
</html>