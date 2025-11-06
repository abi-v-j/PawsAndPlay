<?php
include("../Assets/Connection/Connection.php");
session_start();

$booking_id = $_GET['bid'];

/* ---- head + user + location ---- */
$selBooking = "SELECT b.*,
                      u.user_name, u.user_address, u.user_email,
                      p.place_name, d.district_name
               FROM tbl_booking b
               INNER JOIN tbl_user u ON u.user_id = b.user_id
               INNER JOIN tbl_place p ON p.place_id = u.place_id
               INNER JOIN tbl_district d ON d.district_id = p.district_id
               WHERE b.booking_id = '".$booking_id."'
                 AND b.user_id = '".$_SESSION['uid']."' ";
$resBooking = $conn->query($selBooking);
if ($resBooking->num_rows == 0) {
    echo "<h1>Invoice Not Found or Access Denied</h1>";
    exit();
}
$dataBooking = $resBooking->fetch_assoc();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Invoice #<?php echo $booking_id; ?></title>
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
            <td colspan="4">
                <table>
                    <tr>
                        <td>
                            <h2>Your Company Name</h2>
                            Your Company Address<br>
                            City, State, Pin
                        </td>
                        <td class="text-right">
                            <strong>Invoice #:</strong> <?php echo $dataBooking['booking_id']; ?><br>
                            <strong>Date:</strong> <?php echo $dataBooking['booking_date']; ?>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td colspan="4">
                <strong>Bill To:</strong><br>
                <?php echo $dataBooking['user_name']; ?><br>
                <?php echo $dataBooking['user_address']; ?><br>
                <?php echo $dataBooking['place_name']; ?>, <?php echo $dataBooking['district_name']; ?><br>
                <?php echo $dataBooking['user_email']; ?>
            </td>
        </tr>
        <tr class="heading">
            <td>Item</td>
            <td class="text-right">Price</td>
            <td class="text-right">Quantity</td>
            <td class="text-right">Total</td>
        </tr>
        <?php
        $selItems = "SELECT p.product_name, p.product_price,
                            c.cart_quantity,
                            v.vendor_name, v.vendor_email, v.vendor_address,
                            pl.place_name, d.district_name
                     FROM tbl_cart c
                     INNER JOIN tbl_product p ON p.product_id = c.product_id
                     INNER JOIN tbl_vendor v   ON v.vendor_id = p.vendor_id
                     INNER JOIN tbl_place pl   ON pl.place_id = v.place_id
                     INNER JOIN tbl_district d ON d.district_id = pl.district_id
                     WHERE c.booking_id = '".$booking_id."'";
        $resItems = $conn->query($selItems);
        while ($dataItems = $resItems->fetch_assoc()) {
        ?>
        <tr class="item">
            <td>
                <?php echo $dataItems['product_name']; ?><br>
                <small style="color: #555;">
                    <strong>Sold by:</strong> <?php echo $dataItems['vendor_name']; ?><br>
                    <?php echo $dataItems['vendor_address']; ?><br>
                    <?php echo $dataItems['place_name']; ?>, <?php echo $dataItems['district_name']; ?><br>
                    Contact: <?php echo $dataItems['vendor_email']; ?>
                </small>
            </td>
            <td class="text-right"><?php echo number_format($dataItems['product_price'], 2); ?> ₹</td>
            <td class="text-right"><?php echo $dataItems['cart_quantity']; ?></td>
            <td class="text-right"><?php echo number_format($dataItems['product_price'] * $dataItems['cart_quantity'], 2); ?> ₹</td>
        </tr>
        <?php } ?>
        <tr class="total">
            <td colspan="3" class="text-right"><strong>Grand Total</strong></td>
            <td class="text-right"><strong><?php echo number_format($dataBooking['booking_amount'], 2); ?> ₹</strong></td>
        </tr>
    </table>
</div>
<div class="print-button">
    <button onclick="window.print()">Print Invoice</button>
</div>

</body>
</html>