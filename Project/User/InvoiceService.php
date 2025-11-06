<?php
include("../Assets/Connection/Connection.php");
session_start();

$head_id = $_GET['hid'];   // service head id

/* ---- head + user + location ---- */
$selHead = "SELECT h.*,
                   u.user_name, u.user_address, u.user_email,
                   p.place_name, d.district_name
            FROM tbl_bookservicehead h
            INNER JOIN tbl_user u ON u.user_id = h.user_id
            INNER JOIN tbl_place p ON p.place_id = u.place_id
            INNER JOIN tbl_district d ON d.district_id = p.district_id
            WHERE h.bookservicehead_id = '".$head_id."'
              AND h.user_id = '".$_SESSION['uid']."' ";
$resHead = $conn->query($selHead);
if ($resHead->num_rows == 0) {
    echo "<h1>Invoice Not Found or Access Denied</h1>";
    exit();
}
$headRow = $resHead->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Service Invoice #<?php echo $headRow['bookservicehead_id']; ?></title>
<style>
    body { font-family: Arial, sans-serif; }
    .invoice-box {
        max-width: 800px;
        margin: auto;
        padding: 30px;
        border: 1px solid #eee;
        box-shadow: 0 0 10px rgba(0, 0, 0, .15);
        font-size: 16px;
        line-height: 24px;
    }
    .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
    .invoice-box table td { padding: 5px; vertical-align: top; }
    .invoice-box table tr.top table td { padding-bottom: 20px; }
    .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
    .invoice-box table tr.item td { border-bottom: 1px solid #eee; }
    .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
    .text-right { text-align: right; }
    .print-button { text-align: center; margin-top: 20px; }
    @media print {
        .print-button { display: none; }
        body, .invoice-box { border: 0; box-shadow: none; }
    }
</style>
</head>
<body>

<div class="invoice-box">
    <table>
        <tr class="top">
            <td colspan="3">
                <table>
                    <tr>
                        <td>
                            <h2>Your Company Name</h2>
                            Your Company Address<br>
                            City, State, Pin
                        </td>
                        <td class="text-right">
                            <strong>Invoice #:</strong> <?php echo $headRow['bookservicehead_id']; ?><br>
                            <strong>Date:</strong> <?php echo $headRow['bookservicehead_date']; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>

        <tr>
            <td colspan="3">
                <strong>Bill To:</strong><br>
                <?php echo $headRow['user_name']; ?><br>
                <?php echo $headRow['user_address']; ?><br>
                <?php echo $headRow['place_name']; ?>, <?php echo $headRow['district_name']; ?><br>
                <?php echo $headRow['user_email']; ?>
            </td>
        </tr>

        <tr class="heading">
            <td>Service</td>
            <td class="text-right">Details</td>
            <td class="text-right">Price (₹)</td>
        </tr>

<?php
/* ---- individual services ---- */
$selBody = "SELECT s.service_name, s.service_details, s.service_price
            FROM tbl_bookservicebody b
            INNER JOIN tbl_service s ON s.service_id = b.service_id
            WHERE b.bookservicehead_id = '".$head_id."' ";
$bodyRes = $conn->query($selBody);
while ($b = $bodyRes->fetch_assoc()) {
?>
        <tr class="item">
            <td><?php echo $b['service_name']; ?></td>
            <td class="text-right"><?php echo $b['service_details']; ?></td>
            <td class="text-right"><?php echo number_format($b['service_price'], 2); ?></td>
        </tr>
<?php } ?>

        <tr class="total">
            <td colspan="2" class="text-right"><strong>Grand Total</strong></td>
            <td class="text-right">
                <strong><?php echo number_format($headRow['bookservicehead_amount'], 2); ?> ₹</strong>
            </td>
        </tr>
    </table>
</div>

<div class="print-button">
    <button onclick="window.print()">Print Invoice</button>
</div>

</body>
</html>