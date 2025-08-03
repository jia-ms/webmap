<!DOCTYPE html>
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<?php include('auth.php');?>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no">
    <title>Dashboard | Self Assesmend Web Application for Employee Development </title>
    <link rel="icon" type="image/x-icon" href="../src/assets/img/favicon.ico"/>
    <link href="../layouts/modern-light-menu/css/light/loader.css" rel="stylesheet" type="text/css" />
    <link href="../layouts/modern-light-menu/css/dark/loader.css" rel="stylesheet" type="text/css" />
    <script src="../layouts/modern-light-menu/loader.js"></script>
    <!-- BEGIN GLOBAL MANDATORY STYLES -->
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700" rel="stylesheet">
    <link href="../src/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="../layouts/modern-light-menu/css/light/plugins.css" rel="stylesheet" type="text/css" />
    <link href="../layouts/modern-light-menu/css/dark/plugins.css" rel="stylesheet" type="text/css" />
    <!-- END GLOBAL MANDATORY STYLES -->
    <link href="../src/assets/css/light/scrollspyNav.css" rel="stylesheet" type="text/css" />
    <link href="../src/assets/css/dark/scrollspyNav.css" rel="stylesheet" type="text/css" />
</head>

<?php
error_reporting(0);
// Database connection
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'officenav';

$db = mysqli_connect($hostname, $username, $password, $database);

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}
// ... (Your existing code)
// Handle form submission
if (isset($_POST['generate_qr'])) {
    if (isset($_POST['college'], $_POST['place'])) {
        $collegeName = mysqli_real_escape_string($db, $_POST['college']);
        $placeName = mysqli_real_escape_string($db, $_POST['place']);

        // Retrieve latitude, longitude, and place ID for the selected place
        $queryPlace = "SELECT id, lati, longi FROM hplaces WHERE id = '$placeName'";
        $resultPlace = mysqli_query($db, $queryPlace);

    if ($resultPlace && $rowPlace = mysqli_fetch_assoc($resultPlace)) {
        $placeId = $rowPlace['id'];
        $latitude = $rowPlace['lati'];
        $longitude = $rowPlace['longi'];

        // Generate map direction link
        $mapLink = "https://www.google.com/maps/dir/?api=1&destination=$latitude,$longitude";

        // Generate a unique identifier for the QR code (you can use the place ID)
        $placeIdForQR = $placeId;

        // Generate QR code
        require('qrlib.php');
        $qrData = "Map Link: $mapLink"; // You can customize the data you want to encode in the QR code
        $qrFilename = "uploads/qr_$placeIdForQR.png";
        QRcode::png($qrData, $qrFilename);

        // Store the QR code information in the database
        $insertQRQuery = "INSERT INTO qr_codes (place,qr) VALUES ('$placeId', '$qrFilename')";
        $resultInsertQR = mysqli_query($db, $insertQRQuery);

        if ($resultInsertQR) {
            echo "QR Code generated and stored successfully!";
        } else {
            echo "Error storing QR Code information in the database: " . mysqli_error($db);
        }
    }else{
        ?><script>alert('qwe');</script><?php
    }
    }else {
        echo "Invalid input. College and place must be set.";
    }




}
?>

<body class="layout-boxed">
    <!-- BEGIN LOADER -->
    <div id="load_screen"> <div class="loader"> <div class="loader-content">
        <div class="spinner-grow align-self-center"></div>
    </div></div></div>
    <!--  END LOADER -->

    <!--  BEGIN NAVBAR  -->
    <div class="header-container container-xxl">
        <header class="header navbar navbar-expand-sm expand-header">

            <a href="javascript:void(0);" class="sidebarCollapse">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-menu"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
            </a>

            <div class="search-animated toggle-search">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                <form class="form-inline search-full form-inline search" role="search">
                    <div class="search-bar">
                        <input type="text" class="form-control search-form-control  ml-lg-auto" placeholder="Search...">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x search-close"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </div>
                </form>
                <span class="badge badge-secondary">Ctrl + /</span>
            </div>

            <ul class="navbar-item flex-row ms-lg-auto ms-0">

               

                <li class="nav-item theme-toggle-item">
                    <a href="javascript:void(0);" class="nav-link theme-toggle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-moon dark-mode"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-sun light-mode"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
                    </a>
                </li>

               
                <li class="nav-item dropdown user-profile-dropdown  order-lg-0 order-1">
                    <a href="javascript:void(0);" class="nav-link dropdown-toggle user" id="userProfileDropdown" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <div class="avatar-container">
                            <div class="avatar avatar-sm avatar-indicators avatar-online">
        <b>ADMIN     </b>                      </div>
                        </div>
                    </a>

                    <div class="dropdown-menu position-absolute" aria-labelledby="userProfileDropdown">
                        <div class="user-profile-section">
                            <div class="media mx-auto">
                                <div class="emoji me-2">
                                    &#x1F44B;
                                </div>
                                <div class="media-body">
                                    <h5><?php echo $_SESSION['username'];?></h5>
                                    <p>Adminstrator</p>
                                </div>
                            </div>
                        </div>
                       
                        
                        
                        <div class="dropdown-item">
                            <a href="logout.php">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-log-out"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path><polyline points="16 17 21 12 16 7"></polyline><line x1="21" y1="12" x2="9" y2="12"></line></svg> <span>Log Out</span>
                            </a>
                        </div>
                    </div>
                    
                </li>
            </ul>
        </header>
    </div>
    <!--  END NAVBAR  -->

    <!--  BEGIN MAIN CONTAINER  -->
    <div class="main-container" id="container">

        <div class="overlay"></div>
        <div class="search-overlay"></div>

        <!--  BEGIN SIDEBAR  -->
        <div class="sidebar-wrapper sidebar-theme">

            <nav id="sidebar">

                <div class="navbar-nav theme-brand flex-row  text-center">
                    <div class="nav-logo">
                        <div class="nav-item theme-logo">
                            <a href="./index.html">
                                <img src="../src/assets/img/logo.svg" class="navbar-logo" alt="logo">
                            </a>
                        </div>
                        <div class="nav-item theme-text">
                            <a href="#" class="nav-link"> OfficeNav </a>
                        </div>
                    </div>
                    <div class="nav-item sidebar-toggle">
                        <div class="btn-toggle sidebarCollapse">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-chevrons-left"><polyline points="11 17 6 12 11 7"></polyline><polyline points="18 17 13 12 18 7"></polyline></svg>
                        </div>
                    </div>
                </div>

                <div class="profile-info">
                    <div class="user-info">
                        
                        <div class="profile-content">
                            <h6 class=""><?php echo $_SESSION['username'];?></h6>
                            <p class="">ADMIN</p>
                        </div>
                    </div>
                </div>
                                
                <div class="shadow-bottom"></div>
                <ul class="list-unstyled menu-categories" id="accordionExample">
                    
                    <li class="menu ">
                        <a href="dashboard.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-home"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
                                <span>Dashboard</span>
                            </div>
                        </a>
                    </li>
                   

                    <li class="menu ">
                        <a href="addplace.php" aria-expanded="false" class="dropdown-toggle">
                        <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-book">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 22H19a2.5 2.5 0 0 1 2.5 2.5M19 2H6.5C4 2 2 4 2 6.5v11C2 19 4 21 6.5 21H19a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"></path>
                                    <line x1="6" y1="9" x2="18" y2="9"></line>
                                    <line x1="6" y1="13" x2="18" y2="13"></line>
                                    <line x1="6" y1="17" x2="15" y2="17"></line>
                                </svg>
                                <span> Add College</span>
                            </div>
                        </a>
                    </li>

                    <li class="menu ">
                        <a href="college.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-book">
                                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 22H19a2.5 2.5 0 0 1 2.5 2.5M19 2H6.5C4 2 2 4 2 6.5v11C2 19 4 21 6.5 21H19a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2z"></path>
                                    <line x1="6" y1="9" x2="18" y2="9"></line>
                                    <line x1="6" y1="13" x2="18" y2="13"></line>
                                    <line x1="6" y1="17" x2="15" y2="17"></line>
                                </svg>
                                <span>Manage College</span>
                            </div>
                        </a>
                    </li>
                    <li class="menu ">
                        <a href="addhospital.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-hospital">
                                    <path d="M12 2c-5.523 0-10 4.477-10 10v7a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-3h16v3a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-7c0-5.523-4.477-10-10-10z"></path>
                                    <polyline points="12 2 12 12 15 12"></polyline>
                                </svg>
                                <span> Add Hospital</span>
                            </div>
                        </a>
                    </li>

                    <!-- Manage Hospital Menu -->
                    <li class="menu ">
                        <a href="managehospital.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-hospital">
                                    <path d="M12 2c-5.523 0-10 4.477-10 10v7a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-3h16v3a1 1 0 0 0 1 1h1a1 1 0 0 0 1-1v-7c0-5.523-4.477-10-10-10z"></path>
                                    <polyline points="12 2 12 12 15 12"></polyline>
                                </svg>
                                <span> Manage Hospital</span>
                            </div>
                        </a>
                    </li>
                    <li class="menu ">
    <a href="addward.php" aria-expanded="false" class="dropdown-toggle">
        <div class="">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clipboard">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <polyline points="16 2 16 9 22 9"></polyline>
            </svg>
            <span> Add Ward</span>
        </div>
    </a>
</li>

<!-- Manage Ward Menu -->
<li class="menu ">
    <a href="manageward.php" aria-expanded="false" class="dropdown-toggle">
        <div class="">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-clipboard">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <polyline points="16 2 16 9 22 9"></polyline>
            </svg>
            <span> Manage Ward</span>
        </div>
    </a>
</li>
                    <li class="menu">
                        <a href="addsub.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-plus-circle">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="8" x2="12" y2="16"></line>
                                    <line x1="8" y1="12" x2="16" y2="12"></line>
                                </svg>
                                <span>Add Place</span>
                            </div>
                        </a>
                    </li>
                    
                    <li class="menu ">
                        <a href="manageplace.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-square"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                <span>Manage Place</span>
                            </div>
                        </a>
                    </li>

                  

                    <li class="menu ">
                        <a href="addqr.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            <span>Add QR</span>
                            </div>
                        </a>
                    </li>
                    <li class="menu active">
                        <a href="addqr1.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg>
                            <span>Add QR Hospital</span>
                            </div>
                        </a>
                    </li>
                    <li class="menu">
                        <a href="manageqr.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-message-square"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path></svg>
                                <span>Manage QR</span>
                            </div>
                        </a>
                    </li>
                    <li class="menu">
                        <a href="viewuser.php" aria-expanded="false" class="dropdown-toggle">
                            <div class="">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-mail"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                                <span>View User</span>
                            </div>
                        </a>
                    </li>
                    
                </ul>
                
            </nav>

        </div>
        <!--  END SIDEBAR  -->
        <?php
// Database connection
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'officenav';

$db = mysqli_connect($hostname, $username, $password, $database);

if (!$db) {
    die("Connection failed: " . mysqli_connect_error());
}

// Retrieve options from the database
$query1 = "SELECT  place FROM hplaces";
$result1 = mysqli_query($db, $query1);

// HTML form
?>
        <!--  BEGIN CONTENT AREA  -->
        <div id="content" class="main-content">
            <div class="container">
                <div class="container">

                    <!-- BREADCRUMB -->
                    <div class="page-meta">
                        <nav class="breadcrumb-style-one" aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                                <li class="breadcrumb-item active" aria-current="page">QR</li>
                                <li class="breadcrumb-item active" aria-current="page">ADD</li>
                            </ol>
                        </nav>
                    </div>
                    <!-- /BREADCRUMB -->

                   
                    <div class="row">
                        <div id="flStackForm" class="col-lg-12 layout-spacing layout-top-spacing">
                            <div class="statbox widget box box-shadow">
                                <div class="widget-header">                                
                                    <div class="row">
                                        <div class="col-xl-12 col-md-12 col-sm-12 col-12">
                                            <h4>Add QR</h4>
                                        </div>                                                                        
                                    </div>
                                </div>
                                <div class="widget-content widget-content-area">

                                    <form method="post" action="">
                                       
                                  
                                    <div class="row mb-4">
                                        <div class="col-sm-12">
                                            <select name="college" id="college" class="form-select">
                                                <option value="" selected disabled>Select College</option>
                                                <?php
                                                $queryColleges = "SELECT id, place FROM hospitals";
                                                $resultColleges = mysqli_query($db, $queryColleges);

                                                while ($college = mysqli_fetch_assoc($resultColleges)) {
                                                    echo "<option value='{$college['place']}'>{$college['place']}</option>";
                                                }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                        

                                    
                                    <div class="row mb-4">
                                        <div class="col-sm-12">
                                            <select name="place" id="places" class="form-select">
                                                <option value="" selected disabled>Select Place</option>
                                                <!-- Options will be dynamically populated using JavaScript -->
                                            </select>
                                        </div>
                                    </div>
                                        
                                    <!-- <div class="row mb-4">
                                          <div class="col-sm-12">
                                            <input type="text" name="location"class="form-control" id="inputPassword1" placeholder="Location *">
                                          </div>
                                        </div> -->
                                        
                                         
                                        <input type="submit" name="generate_qr" class="btn btn-primary" value="Generate QR">

                                    </form>
                                   
                                </div>
                            </div>
                        </div>
                        
                       

                    
                        
                       
                                    </div>
                                </div>
                            </div>
                        </div>

                    

            <!--  BEGIN FOOTER  -->
            <div class="footer-wrapper">
                <div class="footer-section f-section-1">
                    <p class="">Copyright © <span class="dynamic-year">2022</span> <a target="_blank" href="https://designreset.com/cork-admin/">DesignReset</a>, All rights reserved.</p>
                </div>
                <div class="footer-section f-section-2">
                    <p class="">Coded with <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-heart"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></p>
                </div>
            </div>
            <!--  END FOOTER  -->
            
        </div>
        <!--  END CONTENT AREA  -->

    </div>
    <!-- END MAIN CONTAINER -->

    <!-- BEGIN GLOBAL MANDATORY SCRIPTS -->
    <script src="../src/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../src/plugins/src/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../src/plugins/src/mousetrap/mousetrap.min.js"></script>
    <script src="../src/plugins/src/waves/waves.min.js"></script>
    <script src="../layouts/modern-light-menu/app.js"></script>
    <script src="../src/plugins/src/highlight/highlight.pack.js"></script>
    <!-- END GLOBAL MANDATORY SCRIPTS -->
    <script src="../src/assets/js/scrollspyNav.js"></script>
    <script>
    // Function to fetch places based on the selected college
    // Function to fetch places based on the selected college
function fetchPlaces() {
    var collegeName = document.getElementById('college').value;

    // Make an AJAX request to get_places.php
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'get_hplaces.php?college_name=' + collegeName, true);

    xhr.onreadystatechange = function () {
        if (xhr.readyState == 4 && xhr.status == 200) {
            // Parse the JSON response
            var places = JSON.parse(xhr.responseText);

            // Populate the places dropdown
            var placesDropdown = document.getElementById('places');
            placesDropdown.innerHTML = '<option value="" selected disabled>Select Place</option>';

            places.forEach(function (place) {
                var option = document.createElement('option');
                option.value = place.id; // Set the value to id
                option.textContent = place.place;
                placesDropdown.appendChild(option);
            });
        }
    };

    xhr.send();
}

// Attach the fetchPlaces function to the change event of the college dropdown
document.getElementById('college').addEventListener('change', fetchPlaces);

</script>

</body>
</html>