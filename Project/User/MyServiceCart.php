<?php

session_start();
include("../Assets/Connection/Connection.php");
include("Head.php");

?>
<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <link
            rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/normalize/5.0.0/normalize.min.css"
            />
        <style>
            .service-image {
                float: left;
                width: 15%;
            }

            .service-details {
                float: left;
                width: 20%;
            }

            .service-price {
                float: left;
                width: 12%;
            }

            .service-quantity {
                float: left;
                width: 16%;
            }

            .service-removal {
                float: left;
                width: 9%;
            }

            .service-line-price {
                float: left;
                width: 12%;
                text-align: right;
            }

            /* This is used as the traditional .clearfix class */
            .group:before,
            .shopping-bookservicebody:before,
            .column-labels:before,
            .service:before,
            .totals-item:before,
            .group:after,
            .shopping-bookservicebody:after,
            .column-labels:after,
            .service:after,
            .totals-item:after {
                content: "";
                display: table;
            }

            .group:after,
            .shopping-bookservicebody:after,
            .column-labels:after,
            .service:after,
            .totals-item:after {
                clear: both;
            }

            .group,
            .shopping-bookservicebody,
            .column-labels,
            .service,
            .totals-item {
                zoom: 1;
            }

            /* Apply clearfix in a few places */
            /* Apply dollar signs */
            .service .service-price:before,
            .service .service-line-price:before,
            .totals-value:before {
                content: "₹";
            }

            /* Body/Header stuff */
            body {
                padding: 0px 30px 30px 20px;
                font-family: "HelveticaNeue-Light", "Helvetica Neue Light",
                    "Helvetica Neue", Helvetica, Arial, sans-serif;
                font-weight: 100;
            }

            h1 {
                font-weight: 100;
            }

            label {
                color: #aaa;
            }

            .shopping-bookservicebody {
                margin-top: -45px;
            }

            /* Column headers */
            .column-labels label {
                padding-bottom: 15px;
                margin-bottom: 15px;
                border-bottom: 1px solid #eee;
            }
            .column-labels .service-image,
            .column-labels .service-details,
            .column-labels .service-removal {
                text-indent: -9999px;
            }

            /* service entries */
            .service {
                margin-bottom: 20px;
                padding-bottom: 10px;
                border-bottom: 1px solid #eee;
            }
            .service .service-image {
                text-align: center;
            }
            .service .service-image img {
                width: 100px;
            }
            .service .service-details .service-title {
                margin-right: 20px;
                font-family: "HelveticaNeue-Medium", "Helvetica Neue Medium";
            }
            .service .service-details .service-description {
                margin: 5px 20px 5px 0;
                line-height: 1.4em;
            }
            .service .service-quantity input {
                width: 40px;
            }
            .service .remove-service {
                border: 0;
                padding: 4px 8px;
                background-color: #c66;
                color: #fff;
                font-family: "HelveticaNeue-Medium", "Helvetica Neue Medium";
                font-size: 12px;
                border-radius: 3px;
            }
            .service .remove-service:hover {
                background-color: #a44;
            }

            /* Totals section */
            .totals .totals-item {
                float: right;
                clear: both;
                width: 100%;
                margin-bottom: 10px;
            }
            .totals .totals-item label {
                float: left;
                clear: both;
                width: 79%;
                text-align: right;
            }
            .totals .totals-item .totals-value {
                float: right;
                width: 21%;
                text-align: right;
            }
            .totals .totals-item-total {
                font-family: "HelveticaNeue-Medium", "Helvetica Neue Medium";
            }

            .checkout {
                float: right;
                border: 0;
                margin-top: 20px;
                padding: 6px 25px;
                background-color: #6b6;
                color: #fff;
                font-size: 25px;
                border-radius: 3px;
            }

            .checkout:hover {
                background-color: #494;
            }

            /* Make adjustments for tablet */
            @media screen and (max-width: 650px) {
                .shopping-bookservicebody {
                    margin: 0;
                    padding-top: 20px;
                    border-top: 0px solid #eee;
                }

                .column-labels {
                    display: none;
                }

                .service-image {
                    float: right;
                    width: auto;
                }
                .service-image img {
                    margin: 0 0 10px 10px;
                }

                .service-details {
                    float: none;
                    margin-bottom: 10px;
                    width: auto;
                }

                .service-price {
                    clear: both;
                    width: 70px;
                }

                .service-quantity {
                    width: 100px;
                }
                .service-quantity input {
                    margin-left: 20px;
                }

                .service-quantity:before {
                    content: "x";
                }

                .service-removal {
                    width: auto;
                }

                .service-line-price {
                    float: left	;
                    width: 70px;
                }
            }
            /* Make more adjustments for phone */
            @media screen and (max-width: 350px) {
                .service-removal {
                    float: right;
                }

                .service-line-price {
                    float: right;
                    clear: left;
                    width: auto;
                    margin-top: 10px;
                }

                .service .service-line-price:before {
                    content: "Item Total: ₹";
                }

                .totals .totals-item label {
                    width: 60%;
                }
                .totals .totals-item .totals-value {
                    width: 40%;
                }
            }


            label{
                margin: 0px 15px;
            }



            /*SWITCH 2 ------------------------------------------------*/
            .switch2{
                position: relative;
                display: inline-block;
                width: 60px;
                height: 32px;
                border-radius: 27px;
                background-color: #bdc3c7;
                cursor: pointer;
                transition: all .3s;
            }
            .switch2 input{
                display: none;
            }
            .switch2 input:checked + div{
                left: calc(100% - 40px);
            }
            .switch2 div{
                position: absolute;
                width: 40px;
                height: 40px;
                border-radius: 25px;
                background-color: white;
                top: -4px;
                left: 0px;
                box-shadow: 0px 0px 0.5px 0.5px rgb(170,170,170);
                transition: all .2s;
            }

            .switch2-checked{
                background-color: #2ecc71;
            }


        </style>
    </head>
    <?php
       
        if (isset($_POST["btn_checkout"])) {
                 
                 $amt = $_POST["bookservicebodytotalamt"];
                
                
                $selC = "select * from tbl_bookservicehead where user_id='" .$_SESSION["uid"]. "'and bookservicehead_status='0'";
                $rs = $conn->query($selC);
                $row=$rs->fetch_assoc();
                 $_SESSION["sbid"] = $row["bookservicehead_id"];
                
                $upQry1 = "update tbl_bookservicehead set bookservicehead_date=curdate(),bookservicehead_amount='".$amt."',bookservicehead_status='1' where user_id='" .$_SESSION["uid"]. "'";
				$conn->query($upQry1);
				
				 $upQry1 = "update tbl_bookservicebody set bookservicebody_status='1' where bookservicehead_id='" .$row["bookservicehead_id"]. "'";
                if($conn->query($upQry1))
                {
					
					
						?>
                    <script>
					window.location="ServicePayment.php";
					</script>
                    <?php
					
                   
         		  	
					
                }
                 
                
                
   
        }


    ?>
    <body onload="recalculatebookservicebody()" style="padding:0px">
    <?php
    ob_start();
    ?>
    <br><br><br><br><br>
    <div style="padding: 30px;" align="center">
        <h1>bookservicebody</h1>
        <br>
        <br>
            <div class="column-labels">
                <label class="service-price" style="width: 13%; text-align:center">Image</label>
                <label class="service-price" style="width: 16%; text-align:center">Details</label>	
                <label class="service-price" style="width: 10%; text-align:center">Price</label>
                <label class="service-price" style="width: 10%; text-align:center">Remove</label>
                <label class="service-price" style="width: 16%; text-align:center">Total</label>
            </div>
<form method="post">
        <div class="shopping-bookservicebody" style="margin-top: 50px">            <?php                
            $sel = "select * from tbl_bookservicehead b inner join tbl_bookservicebody c on c.bookservicehead_id=b.bookservicehead_id where b.user_id='" .$_SESSION["uid"]. "' and bookservicehead_status='0' and bookservicebody_status=0";
            $res = $conn->query($sel);
                while ($row=$res->fetch_assoc()) {
                    $selPr = "select * from tbl_service where service_id='" .$row["service_id"]. "'";
                    $respr = $conn->query($selPr);
                    if ($rowpr=$respr->fetch_assoc()) {
                     
            ?>

            <div class="service">
                <div class="service-image">
                    <img
                        src="../Assets/Files/servicephotos/<?php echo $rowpr["service_photo"] ?>"
                        />
                </div>
                <div class="service-details">
                    <div class="service-title"><?php echo $rowpr["service_name"] ?></div>
                    <p class="service-description">
                    <?php echo $rowpr["service_details"] ?>
                    </p>
                </div>
                <div class="service-price "	><?php echo $rowpr["service_price"] ?></div>
               
                <div class="service-removal">
                    <button class="remove-service" value="<?php echo $row["bookservicebody_id"] ?>">Remove</button>
                </div>
                <div class="service-line-price">
                    <?php
                        $pr = $rowpr["service_price"];
                        $tot = (int)$pr ;
                        echo $tot;
                    ?>
                </div>
            </div>
            <?php
                    }
                }
              
                
            ?>

            <div class="totals">
                <div class="totals-item totals-item-total">
                    <label>Grand Total</label>
                    <div class="totals-value" id="bookservicebody-total">0</div>
                    <input type="hidden" id="bookservicebody-totalamt" name="bookservicebodytotalamt" value=""/>
                </div>
            </div>
            
            
             	
                
                
                <button type="submit" class="checkout" name="btn_checkout">Checkout</button>
            

        </div>
</form>
        <!-- partial -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
        <script>
        /* Set rates + misc */
        var fadeTime = 300;

        /* Assign actions */
        $(".service-quantity select").change(function() {
			
			$.ajax({
                url: "../Assets/AjaxPages/Ajaxbookservicebody.php?action=Update&id=" + this.id + "&qty=" + this.value
            });
            updateQuantity(this);

        });

        $(".service-removal button").click(function() {

            $.ajax({
                url: "../Assets/AjaxPages/Ajaxbookservicebody.php?action=Delete&id=" + this.value
            });
            removeItem(this);
        });

        /* Recalculate bookservicebody */
        function recalculatebookservicebody() {
            var subtotal = 0;

            /* Sum up row totals */
            $(".service").each(function() {
                subtotal += parseFloat(
                        $(this).children(".service-line-price").text()
                        );
            });

            /* Calculate totals */
            var total = subtotal;

            /* Update totals display */
            $(".totals-value").fadeOut(fadeTime, function() {
                $("#bookservicebody-total").html(total.toFixed(2));
                document.getElementById("bookservicebody-totalamt").value = total.toFixed(2);
                if (total == 0) {
                    $(".checkout").fadeOut(fadeTime);
                } else {
                    $(".checkout").fadeIn(fadeTime);
                }
                $(".totals-value").fadeIn(fadeTime);
            });
        }

        /* Update quantity */
        function updateQuantity(quantityInput) {
            /* Calculate line price */
            var serviceRow = $(quantityInput).parent().parent();
            var price = parseFloat(serviceRow.children(".service-price").text());
            var quantity = $(quantityInput).val();
            var linePrice = price * quantity;
            /* Update line price display and recalc bookservicebody totals */
            serviceRow.children(".service-line-price").each(function() {
                $(this).fadeOut(fadeTime, function() {
                    $(this).text(linePrice.toFixed(2));
                    recalculatebookservicebody();
                    $(this).fadeIn(fadeTime);
                });
            });
        }

        /* Remove item from bookservicebody */
        function removeItem(removeButton) {
            /* Remove row from DOM and recalc bookservicebody total */
            var serviceRow = $(removeButton).parent().parent();
            serviceRow.slideUp(fadeTime, function() {
                serviceRow.remove();
                recalculatebookservicebody();
            });

        }

        $('.switch2 input').on('change', function() {
            var dad = $(this).parent();
            if ($(this).is(':checked'))
                dad.addClass('switch2-checked');
            else
                dad.removeClass('switch2-checked');
        });
        </script>
    </div>
    </body>
    <?php
    ob_flush();
    ?>
</html>
<?php include("Foot.php"); ?>