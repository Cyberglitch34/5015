<?php 
	session_start();
	if ($_SESSION["RegState"] != 4) {
		$_SESSION["RegState"] = 0;
		$_SESSION["Message"] = "Please login first. ";
		header("location:index.php");
		exit();
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab 9: Web Form and Data Collection</title>

    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/all.css" rel="stylesheet">
    <link href="css/lab.css" rel="stylesheet">
    <link href="css/link.css" rel="stylesheet">
    <link href="css/dashboard.css" rel="stylesheet">
    <script src="js/jquery-3.3.1.slim.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/feather.min.js"></script>
    <script src="js/Chart.min.js"></script>
    <script src="js/fontawesome.min.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="js/lab9.js"></script>
</head>
<body>

    <nav class="navbar navbar-expand-md navbar-dark sticky-top bg-dark flex-md-nowrap p-0">
        <a class="navbar-brand col-sm-3 col-md-2 mr-0" href="#">
			tug59843: 
			<?php
				print $_SESSION["Message"];
				$_SESSION["Message"] = "";
			?>
		
		</a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarsExampleDefault" aria-controls="navbarsExampleDefault" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div id="navbarsExampleDefault" class="collapse navbar-collapse">
            <input class="form-control form-control-dark w-100" type="text" placeholder="Search" aria-label="Search">
            <ul class="navbar-nav px-3">
                <li class="nav-item text-nowrap">
                    <a class="nav-link" href="php/clearAll.php">Sign out</a> 
                </li>
            </ul>
        </div>
    </nav>

    <button class="openbtn" onclick="openNav()">☰ Open Sidebar</button>  

    <div class="container-fluid">
        <div class="row">
            <nav id="mySidebar" class="sidebar">
                <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" id="showAll">
                            <i data-feather="home"></i>
                            Hide Dashboard <span class="sr-only">(current)</span>
                        </a>
                    </li>
                    <li class="nav-item" id="run61">
                        <a class="nav-link" href="#">
                            <i data-feather="crosshair"></i>
                            Hide Lab 6.1
                        </a>
                    </li>
                    <li class="nav-item" id="run62">
                        <a class="nav-link" href="#">
                            <i data-feather="crosshair"></i>
                            Hide Lab 6.2
                        </a>
                    </li>
                    <li class="nav-item" id="report">
                        <a class="nav-link" href="#">
                            <i data-feather="layers"></i>
                            Show Report
                        </a>
                    </li>
                </ul>
            </nav>

            <main id="main" role="main" class="col-md-12 ml-sm-auto col-lg-12 pt-3 px-4">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pb-2 mb-3 border-bottom">
                    <h1 class="h2">CIS 5015: Web Service Scripting</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group mr-2">
                            <button type="button" class="btn btn-outline-secondary">Share</button>
                            <button type="button" class="btn btn-outline-secondary">Export</button>
                        </div>
                        <button type="button" class="btn btn-outline-secondary">
                            <i class="fas fa-calendar-alt"></i> This week
                        </button>
                    </div>
                </div>

                <div id="Lab62">
                    <h2 class="h2">Lab 6.2 Online</h2>
                    <div class="card" style="width: 100%;">
                        <div class="card-header">Locality Mystery</div>
                        <div class="card-body">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <span class="btn btn-primary btn-block" data-toggle="collapse" href="#correctMonitor">Loop Order Correctness Investigation</span>
                                </li>
                                <div class="collapse" id="correctMonitor">
                                    <div class="card card-body text-center">
                                        <form>
                                            Size(3-20): <input type="number" name="mSize" min="3" max="20" required>
                                            <button id="lab41a" class="btn btn-medium btn-primary">Run</button>
                                        </form>
                                        <hr>
                                        <div id="runtimeCorrectMonitor" class="card-body text-center">Results:</div>
                                    </div>
                                </div>

                                <li class="list-group-item">
                                    <span class="btn btn-primary btn-block" data-toggle="collapse" href="#bestLoopOrder">Best Performing Order Investigation</span>
                                </li>
                                <div class="collapse" id="bestLoopOrder">
                                    <div class="card card-body text-center">
                                        <form>
                                            Size(100-2000): 
                                            <input type="number" name="mSize2" min="100" max="2000" required>
                                            Repeat(2-5): 
                                            <input type="number" name="mRep" min="2" max="5" required>
                                            <button id="lab41b" class="btn btn-medium btn-primary">
                                                Run
                                            </button>
                                        </form>
                                        <hr>
                                        <div id="loopOrderMonitor" class="card-body text-center">Results:</div>
                                        <hr>
                                        <button id="plot41b" class="btn btn-primary btn-block">Plot</button>
                                        <canvas class="my-4" id="myChart" width="900" height="380"></canvas>
                                    </div>
                                </div>

                                <li class="list-group-item">
                                    <span class="btn btn-primary btn-block" data-toggle="collapse" href="#bestOrderScalability">Best Order Scalability Investigation</span>
                                </li>
                                <div class="collapse" id="bestOrderScalability">
                                    <div class="card card-body text-center">
                                        <form>
                                            Loop Order:
                                            <input type="text" list="orders" class="mb-2 form-control d-inline-block w-50 mx-auto" name="Order">
                                            <datalist id="orders">
                                                <option value="ijk">
                                                <option value="ikj">
                                                <option value="jik">
                                                <option value="jki">
                                                <option value="kij">
                                                <option value="kji">
                                            </datalist>
                                            <div class="row justify-content-center">
                                                <input type="number" name="SSize" min="100" max="2000" class="col-3 form-control mx-2" placeholder="Start(N): 100-800" required autofocus>
                                                <input type="number" name="ESize" min="100" max="2000" class="col-3 form-control mx-2" placeholder="End(N): 100-800">
                                                <input type="number" name="Step" min="50" max="100" class="col-3 form-control mx-2" placeholder="Step: 50-100">
                                            </div>
                                            <button id="lab41c" class="btn btn-primary btn-block mt-2">Run</button>
                                        </form>
                                        <hr>
                                        <div id="bestOrderMonitor" class="card-body text-center">Results:</div>
                                        <hr>
                                        <button id="plot41c" class="btn btn-primary btn-block">Plot</button>
                                        <canvas class="my-4" id="myChart2" width="900" height="380"></canvas>
                                    </div>
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>

                <div id="Lab61">
                    <h2 class="h2">Lab 6.1 Online</h2>
                    <div class="card" style="width: 100%;">
                        <div class="card-header">Sort Magic</div>
                        <div class="card-body">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <span class="btn btn-primary btn-block" data-toggle="collapse" href="#bubbleSort">Magic of Bubble Sorting</span>
                                </li>
                                <div id="bubbleSort" class="collapse">
                                    <form class="form-signin text-center">
                                        <div class="row justify-content-center">
                                            <input type="number" name="sSize" min="1000" max="9000" class="col-5 form-control mx-2" placeholder="Sort size(N) [1000-9000]" required>
                                            <input type="number" name="sRep" min="1" max="5" class="col-5 form-control mx-2" placeholder="Repeat[1-5]" required>
                                        </div>
                                        <button id="lab42" class="btn btn-primary btn-block mt-2">Run</button>
                                    </form>
                                    <hr>
                                    <div id="bubbleMonitor" class="card-body text-center">Results:</div>
                                    <hr>
                                    <button id="plot42" class="btn btn-primary btn-block">Plot</button>
                                    <canvas class="my-4" id="myChart3" width="900" height="380"></canvas>
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>

                <div id="Report">
                    <h2 class="h2">Lab 6 Report</h2>
                    <div class="card" style="width: 100%;">
                        <div class="card-header">Myra Nguyen 11/06/2024</div>
                        <div class="card-body">
                            <ul class="list-group">
                                <li class="list-group-item">
                                    <span class="btn btn-primary btn-block" data-toggle="collapse" href="#projectReport">Details</span>
                                </li>
                                <div id="projectReport" class="collapse">
                                    <a href="report/Nguyen Lab 6 Report.pdf" target="_blank" class="link">Click To View Report</a>
                                </div>
                            </ul>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="js/popper.min.js"></script>
    <script>
        feather.replace();
    </script>
    <script src="js/Chart.min.js"></script>
</body>
</html>
