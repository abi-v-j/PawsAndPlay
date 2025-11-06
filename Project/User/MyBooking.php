<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN"
 "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>MY BOOKINGS</title>

    <!-- ✅ Custom CSS -->
    <style>
        .user-bookings-page {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f9f9fb;
            padding: 30px;
            color: #333;
        }

        .user-bookings-page h3 {
            text-align: center;
            color: #222;
            margin-bottom: 25px;
            font-size: 28px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .booking-table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 40px;
        }

        .booking-table th, .booking-table td {
            border: 1px solid #ddd;
            padding: 10px 15px;
            text-align: center;
            vertical-align: middle;
        }

        .booking-table th {
            background-color: #0073e6;
            color: white;
            font-weight: 600;
        }

        .booking-header {
            background-color: #f1f5ff;
            padding: 10px;
            font-weight: bold;
            color: #333;
            border-bottom: 2px solid #0073e6;
        }

        .booking-table img {
            border-radius: 6px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
        }

        .status-row {
            background-color: #f7f9fc;
            font-weight: 600;
        }

        .booking-links a {
            display: inline-block;
            margin: 4px;
            padding: 6px 12px;
            background-color: #0073e6;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .booking-links a:hover {
            background-color: #005bb5;
        }

        .grand-total {
            background-color: #f1f1f1;
            font-weight: bold;
        }

        .vendor-details {
            text-align: left;
            font-size: 13px;
            color: #444;
            line-height: 1.6;
        }
    </style>
</head>

<body class="user-bookings-page">
<h3>MY BOOKINGS</h3>

<?php
/* 1.  all bookings of this user  */
$selBook = "SELECT * FROM tbl_booking 
            WHERE user_id = '".$_SESSION['uid']."' 
            ORDER BY booking_id DESC";
$bookRes = $conn->query($selBook);

while ($bRow = $bookRes->fetch_assoc()) {
    $bid = $bRow['booking_id'];
?>
<table class="booking-table">
    <tr>
        <td colspan="8" class="booking-header">
            Booking ID: #<?php echo $bid; ?> | Date: <?php echo $bRow['booking_date']; ?>
        </td>
    </tr>
    <tr>
        <th>Sl No</th>
        <th>Product Name</th>
        <th>Photo</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Item Total</th>
        <th>Vendor Details</th>
        <th>Action</th>
    </tr>

<?php
/* 2.  cart rows for this booking  */
$selCart = "SELECT c.*,
                   p.product_name, p.product_price, p.product_photo,
                   v.vendor_name, v.vendor_email, v.vendor_address,
                   pl.place_name, d.district_name
            FROM tbl_cart c
            INNER JOIN tbl_product p ON p.product_id = c.product_id
            INNER JOIN tbl_vendor v   ON v.vendor_id = p.vendor_id
            INNER JOIN tbl_place pl   ON pl.place_id = v.place_id
            INNER JOIN tbl_district d ON d.district_id = pl.district_id
            WHERE c.booking_id = '".$bid."' ";
$cartRes = $conn->query($selCart);
$i = 0;
while ($cRow = $cartRes->fetch_assoc()) {
    $i++;
?>
    <tr>
        <td><?php echo $i; ?></td>
        <td><?php echo $cRow['product_name']; ?></td>
        <td><img src="../Assets/Files/Productphotos/<?php echo $cRow['product_photo']; ?>" width="60" height="60" /></td>
        <td><b><?php echo $cRow['product_price']; ?> ₹</b></td>
        <td><?php echo $cRow['cart_quantity']; ?></td>
        <td><?php echo round($cRow['product_price'] * $cRow['cart_quantity'], 2); ?> ₹</td>
        <td class="vendor-details">
            <?php
            echo $cRow['vendor_name']."<br>".
                 $cRow['vendor_email']."<br>".
                 $cRow['vendor_address']."<br>".
                 $cRow['place_name'].", ".$cRow['district_name'];
            ?>
        </td>
        <td class="booking-links">
            <?php if ($bRow['booking_status'] == 6) { ?>
                <a href="ProductRatings.php?pid=<?php echo $cRow['product_id']; ?>">Rate Product</a>
            <?php } ?>
            <a href="InvoiceProduct.php?bid=<?php echo $bid; ?>">View Invoice</a>
        </td>
    </tr>
<?php } /* end cart */ ?>

    <tr class="grand-total">
        <td colspan="7" align="right"><strong>Grand Total:</strong></td>
        <td><strong><?php echo $bRow['booking_amount']; ?> ₹</strong></td>
    </tr>
    <tr class="status-row">
        <td colspan="8">
            <strong>Order Status:</strong>
            <?php
            $st = (int)$bRow['booking_status'];
            if ($st == 1)      echo "Payment Pending";
            elseif ($st == 2)  echo "Payment Completed";
            elseif ($st == 3)  echo "Product Packed";
            elseif ($st == 4)  echo "Product Shipped";
            elseif ($st == 5)  echo "Out for Delivery";
            elseif ($st == 6)  echo "Delivered";
            else               echo "Unknown Status";
            ?>
        </td>
    </tr>
</table>
<?php } /* end booking */ ?>

</body>
</html>
<?php include("Foot.php"); ?>