<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");

/* ---------- status update (keep your old link style) ---------- */
if (isset($_GET['booking_id']) && isset($_GET['status'])) {
    $bid = $_GET['booking_id'];
    $st  = $_GET['status'];
    $up  = "UPDATE tbl_booking SET booking_status='$st' WHERE booking_id='$bid'";
    $conn->query($up);
     ?>
            <script>
                window.location="ViewBooking.php";
            </script>
            <?php
    exit();
}
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>View Bookings</title>
</head>
<body>
<h3>RECEIVED ORDERS</h3>

<?php
/* ---------- orders that contain at least one product of this vendor ---------- */
$sel = "SELECT b.*, u.user_name, u.user_email
        FROM tbl_booking b
        JOIN tbl_cart c ON c.booking_id = b.booking_id
        JOIN tbl_product p ON p.product_id = c.product_id
        JOIN tbl_user u ON u.user_id = b.user_id
        WHERE p.vendor_id = '".$_SESSION['vid']."'
        GROUP BY b.booking_id
        ORDER BY b.booking_id DESC";


$bookRes = $conn->query($sel);

while ($bRow = $bookRes->fetch_assoc()) {
    $bid = $bRow['booking_id'];
?>
<table border="1" cellpadding="8" style="width:100%; border-collapse:collapse;">
    <tr>
        <td colspan="6" style="background-color:#f8f9fa;">
            <h4>Booking ID: #<?php echo $bid; ?></h4>
            <p>
                <b>Customer:</b> <?php echo $bRow['user_name']; ?><br>
                <b>Email:</b> <?php echo $bRow['user_email']; ?><br>
                <b>Date:</b> <?php echo $bRow['booking_date']; ?>
            </p>
        </td>
    </tr>
    <tr style="background-color:#f2f2f2;">
        <th>SlNo</th><th>Product</th><th>Photo</th><th>Price</th><th>Qty</th><th>Item Total</th>
    </tr>

<?php
/* ---- vendor’s own lines only ---- */
$cart = "SELECT c.cart_quantity,
                p.product_name, p.product_price, p.product_photo
         FROM tbl_cart c
         JOIN tbl_product p ON p.product_id = c.product_id
         WHERE c.booking_id = '$bid' AND p.vendor_id = '".$_SESSION['vid']."'";
$cartRes = $conn->query($cart);

$i = 0; $shopTotal = 0;
while ($cRow = $cartRes->fetch_assoc()) {
    $i++;
    $lineTot = $cRow['product_price'] * $cRow['cart_quantity'];
    $shopTotal += $lineTot;
?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $cRow['product_name']; ?></td>
        <td><img src="../Assets/Files/Productphotos/<?php echo $cRow['product_photo']; ?>" width="60" height="60" /></td>
        <td><?php echo $cRow['product_price']; ?> ₹</td>
        <td><?php echo $cRow['cart_quantity']; ?></td>
        <td><?php echo round($lineTot, 2); ?> ₹</td>
    </tr>
<?php } ?>

    <tr style="background-color:#f2f2f2;">
        <td colspan="5" align="right"><strong>Your Sub-total:</strong></td>
        <td><strong><?php echo round($shopTotal, 2); ?> ₹</strong></td>
    </tr>
    <tr>
        <td colspan="6">
            <strong>Order Status:</strong>
<?php
$st = (int)$bRow['booking_status'];
if ($st === 1) {
    echo "Payment Pending";
} elseif ($st === 2) {
    echo "Payment Completed – <a href='ViewBooking.php?booking_id=$bid&status=3' style='color:green;'>Pack Order</a>";
} elseif ($st === 3) {
    echo "Packed – <a href='ViewBooking.php?booking_id=$bid&status=4' style='color:green;'>Ship Order</a>";
} elseif ($st === 4) {
    echo "Shipped – <a href='ViewBooking.php?booking_id=$bid&status=5' style='color:green;'>Out for Delivery</a>";
} elseif ($st === 5) {
    echo "Out for Delivery – <a href='ViewBooking.php?booking_id=$bid&status=6' style='color:green;'>Mark Delivered</a>";
} elseif ($st === 6) {
    echo "Delivered";
} else {
    echo "Unknown";
}
?>
        </td>
    </tr>
</table>
<br />
<?php } ?>
</body>
</html>

<?php include("Foot.php"); ?>
