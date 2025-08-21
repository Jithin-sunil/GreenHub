<?PHP
include("../Assets/Connection/Connection.php");
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <title>Admin-Dashboard</title>
  <!-- loader-->
  <link href="../Assets/Template/Admin/assets/css/pace.min.css" rel="stylesheet" />
  <script src="../Assets/Template/Admin/assets/js/pace.min.js"></script>
  <!--favicon-->
  <link rel="icon" href="../Assets/Template/Admin/assets/images/favicon.ico" type="image/x-icon">
  <!-- Vector CSS -->
  <link href="../Assets/Template/Admin/assets/plugins/vectormap/jquery-jvectormap-2.0.2.css" rel="stylesheet" />
  <!-- simplebar CSS-->
  <link href="../Assets/Template/Admin/assets/plugins/simplebar/css/simplebar.css" rel="stylesheet" />
  <!-- Bootstrap core CSS-->
  <link href="../Assets/Template/Admin/assets/css/bootstrap.min.css" rel="stylesheet" />
  <!-- animate CSS-->
  <link href="../Assets/Template/Admin/assets/css/animate.css" rel="stylesheet" type="text/css" />
  <!-- Icons CSS-->
  <link href="../Assets/Template/Admin/assets/css/icons.css" rel="stylesheet" type="text/css" />
  <!-- Sidebar CSS-->
  <link href="../Assets/Template/Admin/assets/css/sidebar-menu.css" rel="stylesheet" />
  <!-- Custom Style-->
  <link href="../Assets/Template/Admin/assets/css/app-style.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>


<body class="bg-theme bg-theme1">

  <!-- Start wrapper-->
  <div id="wrapper">

    <!--Start sidebar-wrapper-->
    <div id="sidebar-wrapper" data-simplebar="" data-simplebar-auto-hide="true">
      <div class="brand-logo">
        <a href="index.html">
          <img src="../Assets\Template\Admin\assets\images\Aimg\bf.jpg" class="logo-icon" alt="logo icon">
          <h5 class="logo-text"><p class="fst-italic">GREEN-HUB</h5></p>
        </a>
      </div>
      <ul class="sidebar-menu do-nicescrol">
        <li class="sidebar-header">MAIN NAVIGATION</li>
        <li>
          <a href="/dash">
            <i class="zmdi zmdi-view-dashboard"></i> <span>Dashboard</span>
          </a>
        </li>

         <li>
          <a href="Adminpage.php">
            <i class="zmdi zmdi-format-list-bulleted"></i> <span>profile</span>
          </a>
        </li>

        <li>
          <a href="District.php">
            <i class="zmdi zmdi-invert-colors"></i> <span>District</span>
          </a>
        </li>

        <li>
          <a href="Place.php">
            <i class="zmdi zmdi-lock"></i> <span>places</span>
          </a>
        </li>

         <li>
          <a href="Chargertype.php">
            <i class="zmdi zmdi-account-circle"></i> <span>charger-type</span>
          </a>
        </li>


        <li>
          <a href="Viewstation.php">
            <i class="zmdi zmdi-grid"></i> <span>Stations</span>
          </a>
        </li>

        <li>
          <a href="userfeedback.php">
            <i class="zmdi zmdi-calendar-check"></i> <span>feedback</span>
            <small class="badge float-right badge-light">New</small>
          </a>
        </li>

        <li>
          <a href="viewcomplaint.php">
            <i class="zmdi zmdi-face"></i> <span>complaints</span>
          </a>
        </li>


        <li class="sidebar-header">LABELS</li>
        <li><a href="javaScript:void();"><i class="zmdi zmdi-coffee text-danger"></i> <span>Important</span></a></li>
        <li><a href="javaScript:void();"><i class="zmdi zmdi-chart-donut text-success"></i> <span>Warning</span></a>
        </li>
        <li><a href="javaScript:void();"><i class="zmdi zmdi-share text-info"></i> <span>Information</span></a></li>

      </ul>

    </div>
    <!--End sidebar-wrapper-->

    <!--Start topbar header-->
    <header class="topbar-nav">
      <nav class="navbar navbar-expand fixed-top">
        <ul class="navbar-nav mr-auto align-items-center">
          <li class="nav-item">
            <a class="nav-link toggle-menu" href="javascript:void();">
              <i class="icon-menu menu-icon"></i>
            </a>
          </li>
                 <p> </p> <h6>WELCOME BACK <?php echo $_SESSION['name']?></h6>
        </ul>

        <ul class="navbar-nav align-items-center right-nav-link">
          
          <li class="nav-item">
            <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown" href="#">
              <span class="user-profile"><img src="" class="img-circle"
                  alt="user avatar"></span>

            </a>
            <ul class="dropdown-menu dropdown-menu-right">
              
            
              <li class="dropdown-item"><i class="icon-power mr-2"></i> <a href="">Logout</a></li>
            </ul>
          </li>
        </ul>
      </nav>
    </header>
    <!--End topbar header-->

    <div class="clearfix"></div>

    <div class="content-wrapper">
      <div class="container-fluid">
        

        <!--Start Dashboard Content-->

       <div id="dash"
         <div class="card-content" >
  <div class="row row-group m-0">
    
    <!-- District Card -->
    <div class="col-12 col-lg-6 col-xl-3 mb-3">
      <div class="card bg-dark text-white h-100 shadow-sm">
        <div class="card-body">
          <h5 class="mb-0">
            12+ 
            <span class="float-end">
              <i class="fas fa-map-marker-alt"></i>
            </span>
          </h5>
          <div class="progress my-3" style="height: 4px;">
            <div class="progress-bar bg-info" style="width: 55%"></div>
          </div>
          <p class="mb-0 small">Districts
            <span class="float-end text-success">
              +0.2% <i class="fas fa-arrow-up"></i>
            </span>
          </p>
        </div>
      </div>
    </div>

    <!-- EV Stations Card -->
    <div class="col-12 col-lg-6 col-xl-3 mb-3">
      <div class="card bg-dark text-white h-100 shadow-sm">
        <div class="card-body">
          <h5 class="mb-0">
            800+
            <span class="float-end">
              <i class="fas fa-charging-station"></i>
            </span>
          </h5>
          <div class="progress my-3" style="height: 4px;">
            <div class="progress-bar bg-success" style="width: 55%"></div>
          </div>
          <p class="mb-0 small">EV Stations
            <span class="float-end text-success">
              +0.2% <i class="fas fa-arrow-up"></i>
            </span>
          </p>
        </div>
      </div>
    </div>

    <!-- User Accounts Card -->
    <div class="col-12 col-lg-6 col-xl-3 mb-3">
      <div class="card bg-dark text-white h-100 shadow-sm">
        <div class="card-body">
          <h5 class="mb-0">
            6200
            <span class="float-end">
              <i class="fas fa-users"></i>
            </span>
          </h5>
          <div class="progress my-3" style="height: 4px;">
            <div class="progress-bar bg-warning" style="width: 55%"></div>
          </div>
          <p class="mb-0 small">User Accounts
            <span class="float-end text-success">
              +5.2% <i class="fas fa-arrow-up"></i>
            </span>
          </p>
        </div>
      </div>
    </div>

    <!-- Feedbacks Card -->
    <div class="col-12 col-lg-6 col-xl-3 mb-3">
      <div class="card bg-dark text-white h-100 shadow-sm">
        <div class="card-body">
          <h5 class="mb-0">
            400+
            <span class="float-end">
              <i class="fas fa-comments"></i>
            </span>
          </h5>
          <div class="progress my-3" style="height: 4px;">
            <div class="progress-bar bg-danger" style="width: 55%"></div>
          </div>
          <p class="mb-0 small">Feedbacks
            <span class="float-end text-success">
              +2.2% <i class="fas fa-arrow-up"></i>
            </span>
          </p>
        </div>
      </div>
    </div>

  </div>
</div>

        <div class="row">
          

          
        </div><!--End Row-->

        <div class="row">
          <div class="col-12 col-lg-12">
            <div class="card">
              <div class="card-header">Recent EV-Stations
                <div class="card-action">
                  <div class="dropdown">
                    <a href="javascript:void();" class="dropdown-toggle dropdown-toggle-nocaret" data-toggle="dropdown">
                      <i class="icon-options"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-right">
                      <a class="dropdown-item" href="javascript:void();">Action</a>
                      <a class="dropdown-item" href="javascript:void();">Another action</a>
                      <a class="dropdown-item" href="javascript:void();">Something else here</a>
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item" href="javascript:void();">Separated link</a>
                    </div>
                  </div>
                </div>
              </div>
              <div class="table-responsive">
                <table class="table align-items-center table-flush table-borderless">
                  <thead>
                    <tr>
                      <th>Stations</th>
                      <th>Photo</th>
                      <th>Contact</th>
                      <th>District</th>
                      <th>Date</th>
                      <th>Accept/reject</th>
                    </tr>
                  </thead>
                  <tbody>
                    <tr>
                      <td>GSA-chargeing</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev1.jpeg" class="product-img" alt="product img"></td>
                      <td>7860967543</td>
                      <td>Ernakullm</td>
                      <td>03 August 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 90%"></div>
                        </div>
                      </td>
                    </tr>

                    <tr>
                      <td>FAST-Ev</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev2.jpeg" class="product-img" alt="product img"></td>
                      <td>7564324567</td>
                      <td>Idukki</td>
                      <td>03 june 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 60%"></div>
                        </div>
                      </td>
                    </tr>

                    <tr>
                      <td>EV-FUTURE</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev4.jpeg" class="product-img" alt="product img"></td>
                      <td>9405830965</td>
                      <td>Kollam</td>
                      <td>03 july 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 70%"></div>
                        </div>
                      </td>
                    </tr>

                    <tr>
                      <td>EV-TURN</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev5.jpeg" class="product-img" alt="product img"></td>
                      <td>9405825865</td>
                      <td>adimally</td>
                      <td>03 may 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 100%"></div>
                        </div>
                      </td>
                    </tr>

                    <tr>
                      <td>CHARGING-POINT</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev6.jpeg" class="product-img" alt="product img"></td>
                      <td>8990546768</td>
                      <td>Ernakulam</td>
                      <td>03 march 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 40%"></div>
                        </div>
                      </td>
                    </tr>

                    <tr>
                      <td>RECHARGING-POINT</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev7.jpeg" class="product-img" alt="product img"></td>
                      <td>8576894392</td>
                      <td>Idukki</td>
                      <td>03 August 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 100%"></div>
                        </div>
                      </td>
                    </tr>
                    <tr>
                      <td>EVgo</td>
                      <td><img src="..\Assets\Template\Admin\assets\images\Aimg\ev8.jpeg" class="product-img" alt="product img"></td>
                      <td>7560956768</td>
                      <td>Kollam</td>
                      <td>25 August 2025</td>
                      <td>
                        <div class="progress shadow" style="height: 3px;">
                          <div class="progress-bar" role="progressbar" style="width: 100%"></div>
                        </div>
                      </td>
                    </tr>

                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div><!--End Row-->

        <!--End Dashboard Content-->

        <!--start overlay-->
        <div class="overlay toggle-menu"></div>
        <!--end overlay-->

      </div>
      <!-- End container-fluid-->

    </div><!--End content-wrapper-->
    <!--Start Back To Top Button-->
    <a href="javaScript:void();" class="back-to-top"><i class="fa fa-angle-double-up"></i> </a>
    <!--End Back To Top Button-->

    <!--Start footer-->
    <footer class="bg-dark text-white py-4 mt-5 shadow-sm">
  <div class="container text-center">
    <div class="mb-2">
      <i class="fas fa-bolt fa-lg text-warning me-2"></i>
      <strong>EV Station Admin Dashboard</strong>
    </div>
    <p class="mb-1 small">
      Managing your electric future, one station at a time ⚡
    </p>
    <p class="mb-0 small">
      &copy; <?= date('Y') ?> <span class="text-warning">EV Admin Panel</span>. B
    </p>
  </div>
</footer>

    <!--End footer-->

    <!--start color switcher-->
    <div class="right-sidebar">
      <div class="switcher-icon">
        <i class="zmdi zmdi-settings zmdi-hc-spin"></i>
      </div>
      <div class="right-sidebar-content">

        <p class="mb-0">Gaussion Texture</p>
        <hr>

        <ul class="switcher">
          <li id="theme1"></li>
          <li id="theme2"></li>
          <li id="theme3"></li>
          <li id="theme4"></li>
          <li id="theme5"></li>
          <li id="theme6"></li>
        </ul>

        <p class="mb-0">Gradient Background</p>
        <hr>

        <ul class="switcher">
          <li id="theme7"></li>
          <li id="theme8"></li>
          <li id="theme9"></li>
          <li id="theme10"></li>
          <li id="theme11"></li>
          <li id="theme12"></li>
          <li id="theme13"></li>
          <li id="theme14"></li>
          <li id="theme15"></li>
        </ul>

      </div>
    </div>
    <!--end color switcher-->

  </div><!--End wrapper-->

  <!-- Bootstrap core JavaScript-->
  <script src="../Assets/Template/Admin/assets/js/jquery.min.js"></script>
  <script src="../Assets/Template/Admin/assets/js/popper.min.js"></script>
  <script src="../Assets/Template/Admin/assets/js/bootstrap.min.js"></script>

  <!-- simplebar js -->
  <script src="../Assets/Template/Admin/assets/simplebar/js/simplebar.js"></script>
  <!-- sidebar-menu js -->
  <script src="../Assets/Template/Admin/assets/js/sidebar-menu.js"></script>
  <!-- loader scripts -->
  <script src="../Assets/Template/Admin/assets/js/jquery.loading-indicator.js"></script>
  <!-- Custom scripts -->
  <script src="../Assets/Template/Admin/assets/js/app-script.js"></script>
  <!-- Chart js -->

  <script src="../Assets/Template/Admin/assets/plugins/Chart.js/Chart.min.js"></script>

  <!-- Index js -->
  <script src="../Assets/Template/Admin/assets/js/index.js"></script>


</body>

</html>