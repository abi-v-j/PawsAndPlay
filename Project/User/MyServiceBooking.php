<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

/* ---------- Update Booking Status ---------- */
if (isset($_GET['body_id']) && isset($_GET['status'])) {
    $bodyId = $_GET['body_id'];
    $status = $_GET['status'];
    $updateQuery = "UPDATE tbl_bookservicebody SET bookservicebody_status='$status' WHERE bookservicebody_id='$bodyId'";
    $conn->query($updateQuery);
    header("Location: ViewServiceBooking.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>View Service Bookings</title>

<style>
/* ---------- Global Styles ---------- */
.sb-body {
    font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
    background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
    margin: 0;
    padding: 0;
    min-height: 100vh;
    color: #2d3748;
}

/* ---------- Container ---------- */
.sb-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 30px 20px;
}

/* ---------- Heading ---------- */
.sb-main-title {
    text-align: center;
    color: #1a365d;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 40px;
    position: relative;
    padding-bottom: 15px;
}

.sb-main-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100px;
    height: 4px;
    background: linear-gradient(90deg, #4299e1, #667eea);
    border-radius: 2px;
}

/* ---------- Booking Card ---------- */
.sb-booking-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    margin-bottom: 30px;
    overflow: hidden;
    transition: all 0.3s ease;
    border: 1px solid #e2e8f0;
}
.sb-booking-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
}

/* ---------- Booking Header ---------- */
.sb-booking-header {
    background: linear-gradient(90deg, #4299e1, #667eea);
    color: #fff;
    padding: 20px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.sb-booking-title {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.sb-booking-date {
    font-size: 14px;
    opacity: 0.9;
    display: flex;
    flex-direction: column;
    align-items: flex-end;
}
.sb-booking-date span {
    margin-bottom: 3px;
}

/* ---------- Customer Info ---------- */
.sb-customer-info {
    padding: 20px 25px;
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
}
.sb-customer-detail {
    margin: 0;
    color: #4a5568;
    font-size: 15px;
    display: flex;
    align-items: flex-start;
}
.sb-customer-detail strong {
    color: #2d3748;
    min-width: 80px;
    display: inline-block;
}

/* ---------- Table Styles ---------- */
.sb-service-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
}
.sb-service-table th {
    background: linear-gradient(to bottom, #f7fafc, #edf2f7);
    color: #2d3748;
    font-weight: 600;
    padding: 14px 12px;
    text-align: center;
    border-bottom: 2px solid #e2e8f0;
}
.sb-service-table td {
    padding: 14px 12px;
    text-align: center;
    border-bottom: 1px solid #e2e8f0;
}
.sb-service-table tr:last-child td {
    border-bottom: none;
}
.sb-service-table tr:nth-child(even) {
    background-color: #f8fafc;
}
.sb-service-table tr:hover {
    background-color: #f0fff4;
}

/* ---------- Status Tags ---------- */
.sb-status {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.sb-status-pending { 
    background: #fed7d7; 
    color: #c53030; 
    box-shadow: 0 2px 4px rgba(197, 48, 48, 0.1);
}
.sb-status-accepted { 
    background: #c6f6d5; 
    color: #276749; 
    box-shadow: 0 2px 4px rgba(39, 103, 73, 0.1);
}
.sb-status-started { 
    background: #bee3f8; 
    color: #2c5aa0; 
    box-shadow: 0 2px 4px rgba(44, 90, 160, 0.1);
}
.sb-status-completed { 
    background: #e2e8f0; 
    color: #4a5568; 
    box-shadow: 0 2px 4px rgba(74, 85, 104, 0.1);
}

/* ---------- Action Buttons ---------- */
.sb-action-btn {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 6px;
    background: linear-gradient(90deg, #48bb78, #38a169);
    color: #fff;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: all 0.2s ease;
    box-shadow: 0 2px 5px rgba(72, 187, 120, 0.3);
    border: none;
    cursor: pointer;
}
.sb-action-btn:hover {
    background: linear-gradient(90deg, #38a169, #2f855a);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(72, 187, 120, 0.4);
}
.sb-action-btn-complete {
    background: linear-gradient(90deg, #ed8936, #dd6b20);
    box-shadow: 0 2px 5px rgba(237, 137, 54, 0.3);
}
.sb-action-btn-complete:hover {
    background: linear-gradient(90deg, #dd6b20, #c05621);
    box-shadow: 0 4px 8px rgba(237, 137, 54, 0.4);
}
.sb-action-btn-start {
    background: linear-gradient(90deg, #4299e1, #3182ce);
    box-shadow: 0 2px 5px rgba(66, 153, 225, 0.3);
}
.sb-action-btn-start:hover {
    background: linear-gradient(90deg, #3182ce, #2b6cb0);
    box-shadow: 0 4px 8px rgba(66, 153, 225, 0.4);
}

/* ---------- Total Row ---------- */
.sb-total-row {
    background: linear-gradient(to right, #ebf8ff, #e6fffa);
    font-weight: 600;
}
.sb-total-row td {
    text-align: right;
    color: #2d3748;
    font-size: 15px;
    padding: 16px 12px;
}
.sb-total-amount {
    color: #2b6cb0;
    font-size: 16px;
}

/* ---------- No Bookings Message ---------- */
.sb-no-bookings {
    text-align: center;
    padding: 60px 20px;
    color: #718096;
}
.sb-no-bookings-icon {
    font-size: 64px;
    margin-bottom: 20px;
    color: #cbd5e0;
}
.sb-no-bookings h3 {
    font-size: 22px;
    margin-bottom: 10px;
    color: #4a5568;
}
.sb-no-bookings p {
    font-size: 16px;
    max-width: 500px;
    margin: 0 auto;
    line-height: 1.6;
}

/* ---------- Responsive ---------- */
@media (max-width: 768px) {
    .sb-container {
        padding: 20px 15px;
    }
    
    .sb-booking-header {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px 20px;
    }
    
    .sb-booking-date {
        align-items: flex-start;
        margin-top: 10px;
    }
    
    .sb-customer-info {
        grid-template-columns: 1fr;
        padding: 15px 20px;
    }
    
    .sb-service-table {
        font-size: 13px;
    }
    
    .sb-service-table th, 
    .sb-service-table td {
        padding: 10px 8px;
    }
    
    .sb-main-title {
        font-size: 26px;
    }
}

@media (max-width: 576px) {
    .sb-service-table {
        display: block;
        overflow-x: auto;
        white-space: nowrap;
    }
    
    .sb-booking-card {
        border-radius: 12px;
    }
}
</style>
</head>

<body class="sb-body">
<div class="sb-container">
    <h1 class="sb-main-title">Service Bookings</h1>

<?php
/* ---------- Fetch Bookings ---------- */
$query = "
SELECT h.bookservicehead_id, h.bookservicehead_date, h.bookservicehead_fordate, 
       h.bookservicehead_amount, 
       u.user_name, u.user_email, u.user_contact, u.user_address,
       s.service_name, s.service_price, s.service_details,
       b.bookservicebody_id, b.bookservicebody_status
FROM tbl_bookservicebody b
JOIN tbl_bookservicehead h ON b.bookservicehead_id = h.bookservicehead_id
JOIN tbl_service s ON s.service_id = b.service_id
JOIN tbl_user u ON u.user_id = h.user_id
ORDER BY h.bookservicehead_id DESC";

$result = $conn->query($query);

if ($result->num_rows == 0) {
    echo '<div class="sb-no-bookings">';
    echo '<div class="sb-no-bookings-icon">📋</div>';
    echo '<h3>No Bookings Found</h3>';
    echo '<p>There are currently no service bookings to display. New bookings will appear here once customers make service requests.</p>';
    echo '</div>';
} else {
    $i = 0;
    while ($row = $result->fetch_assoc()) {
        $i++;
        $status = $row['bookservicebody_status'];
?>
    <div class="sb-booking-card">
        <div class="sb-booking-header">
            <h3 class="sb-booking-title">Booking #<?php echo $row['bookservicehead_id']; ?></h3>
            <div class="sb-booking-date">
                <span><strong>Booked:</strong> <?php echo $row['bookservicehead_date']; ?></span>
                <span><strong>Service Date:</strong> <?php echo $row['bookservicehead_fordate'] ?: 'To be scheduled'; ?></span>
            </div>
        </div>

        <div class="sb-customer-info">
            <p class="sb-customer-detail"><strong>Customer:</strong> <?php echo $row['user_name']; ?></p>
            <p class="sb-customer-detail"><strong>Email:</strong> <?php echo $row['user_email']; ?></p>
            <p class="sb-customer-detail"><strong>Contact:</strong> <?php echo $row['user_contact']; ?></p>
            <p class="sb-customer-detail"><strong>Address:</strong> <?php echo $row['user_address']; ?></p>
        </div>

        <table class="sb-service-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Service</th>
                    <th>Details</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><?php echo $i; ?></td>
                    <td><?php echo $row['service_name']; ?></td>
                    <td><?php echo $row['service_details']; ?></td>
                    <td>₹<?php echo $row['service_price']; ?></td>
                    <td>
                        <?php
                        if ($status == 1) echo "<span class='sb-status sb-status-pending'>Pending</span>";
                        elseif ($status == 2) echo "<span class='sb-status sb-status-accepted'>Accepted</span>";
                        elseif ($status == 3) echo "<span class='sb-status sb-status-started'>Started</span>";
                        elseif ($status == 4) echo "<span class='sb-status sb-status-completed'>Completed</span>";
                        ?>
                    </td>
                    <td>
                        <?php
                        if ($status == 1)
                            echo "<a href='ViewServiceBooking.php?body_id={$row['bookservicebody_id']}&status=2' class='sb-action-btn'>Accept</a>";
                        elseif ($status == 2)
                            echo "<a href='ViewServiceBooking.php?body_id={$row['bookservicebody_id']}&status=3' class='sb-action-btn sb-action-btn-start'>Start</a>";
                        elseif ($status == 3)
                            echo "<a href='ViewServiceBooking.php?body_id={$row['bookservicebody_id']}&status=4' class='sb-action-btn sb-action-btn-complete'>Complete</a>";
                        else
                            echo "<span style='color:#a0aec0; font-weight:600;'>Completed</span>";
                        ?>
                    </td>
                </tr>

                <tr class="sb-total-row">
                    <td colspan="5"><strong>Total Amount:</strong></td>
                    <td class="sb-total-amount"><strong>₹<?php echo $row['bookservicehead_amount']; ?></strong></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php
    }
}
?>
</div>
</body>
</html>

<?php include("Foot.php"); ?>