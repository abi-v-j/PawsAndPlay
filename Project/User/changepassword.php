<?php
include("../Assets/Connection/Connection.php");
session_start();
include("Head.php");
$selqry = "select * from tbl_user where user_id='" . $_SESSION["uid"] . "'";
$row = $conn->query($selqry);
$data = $row->fetch_assoc();
$dbpassword = $data["user_password"];

if (isset($_POST["btn_submit"])) {
    $old = $_POST["txt_oldpassword"];
    $new = $_POST["txt_newpassword"];
    $confirm = $_POST["txt_confirmpassword"];
    if ($dbpassword == $old) {
        if ($new == $confirm) {
            $upqry = "update tbl_user set user_password='" . $confirm . "' where user_id='" . $_SESSION["uid"] . "'";
            if ($conn->query($upqry)) {
?>
                <script>
                    alert("Password updated");
                    window.location = "MyProfile.php";
                </script>
            <?php
            }
        } else {
            ?>
            <script>
                alert("Password mismatch");
            </script>
        <?php
        }
    } else {
        ?>
        <script>
            alert("Password incorrect");
        </script>
<?php
    }
}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Change Password</title>
    <style>
        /* ✅ Custom unique class styling */
        .password-change-form {
            max-width: 400px;
            margin: 60px auto;
            background: #ffffff;
            padding: 25px 35px;
            border-radius: 12px;
            border: 1px solid #ddd;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            font-family: "Segoe UI", sans-serif;
        }

        .password-change-form h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 22px;
        }

        .password-change-form table {
            width: 100%;
        }

        .password-change-form td {
            padding: 8px 0;
            color: #222;
            font-size: 15px;
        }

        .password-change-form input[type="text"],
        .password-change-form input[type="password"] {
            width: 100%;
            padding: 8px 10px;
            border-radius: 6px;
            border: 1px solid #bbb;
            outline: none;
            font-size: 14px;
            transition: 0.3s ease;
        }

        .password-change-form input[type="text"]:focus,
        .password-change-form input[type="password"]:focus {
            border-color: #0078ff;
            box-shadow: 0 0 5px rgba(0, 120, 255, 0.3);
        }

        .password-change-form .btn-container {
            text-align: center;
            margin-top: 15px;
        }

        .password-change-form input[type="submit"] {
            background: #0078ff;
            color: #fff;
            border: none;
            padding: 8px 16px;
            font-size: 15px;
            border-radius: 6px;
            cursor: pointer;
            margin: 0 5px;
            transition: background 0.3s ease;
        }

        .password-change-form input[type="submit"]:hover {
            background: #005fcc;
        }

        .password-change-form input[type="submit"][value="Cancel"] {
            background: #999;
        }

        .password-change-form input[type="submit"][value="Cancel"]:hover {
            background: #777;
        }
    </style>
</head>

<body>
    <form id="form1" name="form1" method="post" action="" class="password-change-form">
        <h2>Change Password</h2>
        <table>
            <tr>
                <td>Old Password</td>
                <td><input required type="text" name="txt_oldpassword" id="txt_oldpassword" /></td>
            </tr>
            <tr>
                <td>New Password</td>
                <td><input required type="text" name="txt_newpassword" id="txt_newpassword"
                        pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                        title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters" /></td>
            </tr>
            <tr>
                <td>Confirm Password</td>
                <td><input required type="text" name="txt_confirmpassword" id="txt_confirmpassword" /></td>
            </tr>
        </table>
        <div class="btn-container">
            <input required type="submit" name="btn_submit" id="btn_submit" value="Submit" />
            <input required type="submit" name="btn_submit2" id="btn_submit2" value="Cancel" />
        </div>
    </form>
</body>

</html>
<?php include("Foot.php"); ?>