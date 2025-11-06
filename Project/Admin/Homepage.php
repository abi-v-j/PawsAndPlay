<?php
include("../Assets/Connection/Connection.php");

// Daily sales from tbl_booking
$sales = $conn->query("SELECT booking_date, SUM(booking_amount) AS total 
                       FROM tbl_booking WHERE booking_status = 1 
                       GROUP BY booking_date ORDER BY booking_date");

$salesDate = [];
$salesAmount = [];
while($row=$sales->fetch_assoc()){
    $salesDate[] = $row['booking_date'];
    $salesAmount[] = $row['total'];
}

// Service bookings count from tbl_bookservicehead
$services = $conn->query("SELECT bookservicehead_date, COUNT(*) AS count
                          FROM tbl_bookservicehead WHERE bookservicehead_status = 1
                          GROUP BY bookservicehead_date ORDER BY bookservicehead_date");

$serviceDate = [];
$serviceCount = [];
while($row=$services->fetch_assoc()){
    $serviceDate[] = $row['bookservicehead_date'];
    $serviceCount[] = $row['count'];
}


$year = date("Y");

// Today Date
$today = date("Y-m-d");

// Today Sale (Count)
$q1 = $conn->query("SELECT COUNT(*) AS cnt FROM tbl_booking 
                    WHERE booking_status=1 
                    AND booking_date='$today'");
$todaySale = ($q1->fetch_assoc())['cnt'];

// Total Sale (THIS YEAR)
$q2 = $conn->query("SELECT COUNT(*) AS cnt FROM tbl_booking 
                    WHERE booking_status=1 
                    AND YEAR(booking_date)='$year'");
$totalSale = ($q2->fetch_assoc())['cnt'];

// Today Revenue
$q3 = $conn->query("SELECT SUM(booking_amount) AS rev FROM tbl_booking 
                    WHERE booking_status=1 
                    AND booking_date='$today'");
$todayRevenue = ($q3->fetch_assoc())['rev'] ?: 0;

// Total Revenue (THIS YEAR)
$q4 = $conn->query("SELECT SUM(booking_amount) AS rev FROM tbl_booking 
                    WHERE booking_status=1 
                    AND YEAR(booking_date)='$year'");
$totalRevenue = ($q4->fetch_assoc())['rev'] ?: 0;
?>





<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Paws&Play</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="../Assets/Templates/Admin/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="../Assets/Templates/Admin/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="../Assets/Templates/Admin/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Template Stylesheet -->
    <link href="../Assets/Templates/Admin/css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner"
            class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"></h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">

                </div>
                <div class="navbar-nav w-100">
                    <a href="Homepage.php" class="nav-item nav-link active">
                        <i class="fa fa-tachometer-alt me-2"></i>Dashboard
                    </a>



                    <a href="Brand.php" class="nav-item nav-link">
                        <i class="fa fa-tags me-2"></i>Brand
                    </a>

                    <a href="Category.php" class="nav-item nav-link">
                        <i class="fa fa-list me-2"></i>Category
                    </a>

                    <a href="SubCategory.php" class="nav-item nav-link">
                        <i class="fa fa-list-alt me-2"></i>Sub Category
                    </a>

                    <a href="District.php" class="nav-item nav-link">
                        <i class="fa fa-map me-2"></i>District
                    </a>

                    <a href="Place.php" class="nav-item nav-link">
                        <i class="fa fa-map-marker-alt me-2"></i>Place
                    </a>


                    <a href="Service.php" class="nav-item nav-link">
                        <i class="fa fa-tools me-2"></i>Service
                    </a>

                    <a href="VendorVerification.php" class="nav-item nav-link">
                        <i class="fa fa-check-circle me-2"></i>Verify Vendor
                    </a>

                    <a href="VerifyCaretaker.php" class="nav-item nav-link">
                        <i class="fa fa-user-check me-2"></i>Verify Caretaker
                    </a>

                    <a href="ViewServceBooking.php" class="nav-item nav-link">
                        <i class="fa fa-book me-2"></i>Service Booking
                    </a>

                    <a href="ViewComplaint.php" class="nav-item nav-link">
                        <i class="fa fa-exclamation-circle me-2"></i>View Complaint
                    </a>

                    <a href="LogOut.php" class="nav-item nav-link">
                        <i class="fa fa-sign-out-alt me-2"></i>Logout
                    </a>
                </div>

            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->

            <!-- Navbar End -->


            <!-- Sale & Revenue Start -->
          <div class="container-fluid pt-4 px-4">
    <div class="row g-4">

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-chart-line fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Today Sale</p>
                    <h6 class="mb-0"><?php echo $todaySale; ?></h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-chart-bar fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Sale (<?php echo $year; ?>)</p>
                    <h6 class="mb-0"><?php echo $totalSale; ?></h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-chart-area fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Today Revenue</p>
                    <h6 class="mb-0">₹<?php echo $todayRevenue; ?></h6>
                </div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                <i class="fa fa-chart-pie fa-3x text-primary"></i>
                <div class="ms-3">
                    <p class="mb-2">Total Revenue (<?php echo $year; ?>)</p>
                    <h6 class="mb-0">₹<?php echo $totalRevenue; ?></h6>
                </div>
            </div>
        </div>

    </div>
</div>
            <!-- Sale & Revenue End -->


            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded p-4">
                            <h6>Daily Sales</h6>
                            <canvas id="salesChart"></canvas>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-light rounded p-4">
                            <h6>Service Booking Count</h6>
                            <canvas id="serviceChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Paws&Play</a>, All Right Reserved.
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://htmlcodex.com">Paws&Play</a>
                            </br>
                            Distributed By <a class="border-bottom" href="https://themewagon.com"
                                target="_blank">PCPL</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>
    <script>
        var salesChart = document.getElementById('salesChart').getContext('2d');
        new Chart(salesChart, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($salesDate); ?>,
                datasets: [{
                    label: 'Sales Amount',
                    data: <?php echo json_encode($salesAmount); ?>,
                    borderWidth: 2
                }]
            }
        });

        var serviceChart = document.getElementById('serviceChart').getContext('2d');
        new Chart(serviceChart, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($serviceDate); ?>,
                datasets: [{
                    label: 'Service Bookings',
                    data: <?php echo json_encode($serviceCount); ?>,
                    borderWidth: 2
                }]
            }
        });
    </script>


    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/chart/chart.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/easing/easing.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/waypoints/waypoints.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/tempusdominus/js/moment.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="../Assets/Templates/Admin/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="../Assets/Templates/Admin/js/main.js"></script>
</body>

</html>