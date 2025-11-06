<?php
include("../Assets/Connection/Connection.php");
session_start();

if (isset($_POST['btn_submit'])) {
    $email = $_POST['txt_email'];
    $password = $_POST['txt_password'];

    // Admin
    $selAdmin = "SELECT * FROM tbl_admin WHERE admin_email='$email' AND admin_password='$password'";
    $resAdmin = $conn->query($selAdmin);
    if ($rowAdmin = $resAdmin->fetch_assoc()) {
        $_SESSION["aid"] = $rowAdmin["admin_id"];
        header("Location:../Admin/Homepage.php");
        exit;
    }

    // User
    $selUser = "SELECT * FROM tbl_user WHERE user_email='$email' AND user_password='$password'";
    $resUser = $conn->query($selUser);
    if ($rowUser = $resUser->fetch_assoc()) {
        $_SESSION["uid"] = $rowUser["user_id"];
        header("Location:../User/Homepage.php");
        exit;
    }

    // Vendor
    $selVendor = "SELECT * FROM tbl_vendor WHERE vendor_email='$email' AND vendor_password='$password'";
    $resVendor = $conn->query($selVendor);
    if ($rowVendor = $resVendor->fetch_assoc()) {
        if ($rowVendor['vendor_status'] == 1) {
            $_SESSION["vid"] = $rowVendor["vendor_id"];
            header("Location:../Vendor/Homepage.php");
            exit;
        } elseif ($rowVendor['vendor_status'] == 2) {
            echo "<script>alert('Your vendor account has been rejected.');</script>";
        } else {
            echo "<script>alert('Your vendor account is pending verification.');</script>";
        }
    }

    // Caretaker
    $selCaretaker = "SELECT * FROM tbl_caretaker WHERE caretaker_email='$email' AND caretaker_password='$password'";
    $resCaretaker = $conn->query($selCaretaker);
    if ($rowCaretaker = $resCaretaker->fetch_assoc()) {
        if ($rowCaretaker['caretaker_status'] == 1) {
            $_SESSION["cid"] = $rowCaretaker["caretaker_id"];
            header("Location:../Caretaker/Homepage.php");
            exit;
        } elseif ($rowCaretaker['caretaker_status'] == 2) {
            echo "<script>alert('Your caretaker account has been rejected.');</script>";
        } else {
            echo "<script>alert('Your caretaker account is pending verification.');</script>";
        }
    }

    // Invalid
    echo "<script>alert('Invalid login credentials.');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paws&Play - Premium Pet Care</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .pawsplay-login-container {
            min-height: 100vh;
            display: flex;
            background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 50%, #ffebeb 100%);
            position: relative;
            overflow: hidden;
        }

        .pawsplay-login-container::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 33, 33, 0.1) 0%, rgba(255, 100, 100, 0.1) 100%);
            top: -100px;
            left: -100px;
        }

        .pawsplay-login-container::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 33, 33, 0.08) 0%, rgba(255, 100, 100, 0.08) 100%);
            bottom: -150px;
            right: -150px;
        }

        .pawsplay-left-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 40px;
            position: relative;
            z-index: 1;
        }

        .pawsplay-brand {
            margin-bottom: 40px;
        }

        .pawsplay-logo {
            font-size: 42px;
            font-weight: 800;
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .pawsplay-tagline {
            font-size: 24px;
            color: #333;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .pawsplay-description {
            color: #666;
            font-size: 16px;
            line-height: 1.6;
            max-width: 500px;
            margin-bottom: 30px;
        }

        .pawsplay-features {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 30px;
        }

        .pawsplay-feature {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.85);
            padding: 15px 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(255, 33, 33, 0.1);
            backdrop-filter: blur(10px);
            width: 220px;
            border: 1px solid rgba(255, 33, 33, 0.1);
            transition: all 0.3s ease;
        }

        .pawsplay-feature:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(255, 33, 33, 0.15);
        }

        .pawsplay-feature i {
            font-size: 24px;
            margin-right: 15px;
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .pawsplay-feature-text {
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        .pawsplay-right-panel {
            flex: 0 0 450px;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px;
            position: relative;
            z-index: 1;
        }

        .pawsplay-login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(255, 33, 33, 0.15);
            padding: 40px;
            width: 100%;
            max-width: 400px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }

        .pawsplay-login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
        }

        .pawsplay-login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .pawsplay-login-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .pawsplay-login-subtitle {
            color: #666;
            font-size: 14px;
        }

        .pawsplay-form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .pawsplay-form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        .pawsplay-input-container {
            position: relative;
        }

        .pawsplay-form-input {
            width: 100%;
            padding: 16px 16px 16px 50px;
            border: 2px solid #e1e5ee;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafc;
        }

        .pawsplay-form-input:focus {
            border-color: #ff2121;
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 33, 33, 0.1);
        }

        .pawsplay-input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #ff2121;
            font-size: 18px;
        }

        .pawsplay-btn {
            display: block;
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 10px;
            position: relative;
            overflow: hidden;
        }

        .pawsplay-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .pawsplay-btn:hover::before {
            left: 100%;
        }

        .pawsplay-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 33, 33, 0.3);
        }

        .pawsplay-btn:active {
            transform: translateY(0);
        }

        .pawsplay-register-link {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #666;
        }

        .pawsplay-register-link a {
            color: #ff2121;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .pawsplay-register-link a:hover {
            text-decoration: underline;
            color: #ff6b6b;
        }

        .pawsplay-decoration {
            position: absolute;
            z-index: 0;
        }

        .pawsplay-dog-paw {
            position: absolute;
            font-size: 24px;
            color: rgba(255, 33, 33, 0.15);
        }

        .pawsplay-dog-paw-1 {
            top: 15%;
            left: 10%;
            transform: rotate(25deg);
        }

        .pawsplay-dog-paw-2 {
            bottom: 20%;
            left: 15%;
            transform: rotate(-15deg);
        }

        .pawsplay-dog-paw-3 {
            top: 25%;
            right: 10%;
            transform: rotate(-25deg);
        }

        .pawsplay-dog-paw-4 {
            bottom: 15%;
            right: 20%;
            transform: rotate(15deg);
        }

        .pawsplay-contact-section {
            margin-top: 30px;
            text-align: center;
        }

        .pawsplay-contact-btn {
            display: inline-block;
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            color: white;
            padding: 14px 30px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 16px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(255, 33, 33, 0.3);
        }

        .pawsplay-contact-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 33, 33, 0.4);
        }

        .pawsplay-heart-icon {
            color: #ff2121;
            margin-right: 8px;
        }

        @media (max-width: 1024px) {
            .pawsplay-login-container {
                flex-direction: column;
            }
            
            .pawsplay-right-panel {
                flex: 1;
                padding: 20px;
            }
            
            .pawsplay-left-panel {
                padding: 30px 20px;
            }
            
            .pawsplay-features {
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .pawsplay-login-card {
                padding: 30px 20px;
            }
            
            .pawsplay-logo {
                font-size: 36px;
            }
            
            .pawsplay-tagline {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="pawsplay-login-container">
        <!-- Decorative elements -->
        <div class="pawsplay-dog-paw pawsplay-dog-paw-1">
            <i class="fas fa-paw"></i>
        </div>
        <div class="pawsplay-dog-paw pawsplay-dog-paw-2">
            <i class="fas fa-paw"></i>
        </div>
        <div class="pawsplay-dog-paw pawsplay-dog-paw-3">
            <i class="fas fa-paw"></i>
        </div>
        <div class="pawsplay-dog-paw pawsplay-dog-paw-4">
            <i class="fas fa-paw"></i>
        </div>
        
        <!-- Left Panel with Brand Info -->
        <div class="pawsplay-left-panel">
            <div class="pawsplay-brand">
                <div class="pawsplay-logo">Paws&Play</div>
                <div class="pawsplay-tagline"><i class="fas fa-heart pawsplay-heart-icon"></i>We Care Your Pets</div>
                <p class="pawsplay-description">We take care of your pets with professional grooming services to keep them healthy, clean, and happy. Our experienced team provides gentle care tailored to your pet's specific needs.</p>
                
                <div class="pawsplay-contact-section">
                    <a href="#" class="pawsplay-contact-btn">Contact Now</a>
                </div>
            </div>
            
            <div class="pawsplay-features">
                <div class="pawsplay-feature">
                    <i class="fas fa-shield-alt"></i>
                    <div class="pawsplay-feature-text">Safe & Secure</div>
                </div>
                <div class="pawsplay-feature">
                    <i class="fas fa-star"></i>
                    <div class="pawsplay-feature-text">Premium Quality</div>
                </div>
                <div class="pawsplay-feature">
                    <i class="fas fa-clock"></i>
                    <div class="pawsplay-feature-text">24/7 Support</div>
                </div>
            </div>
        </div>
        
        <!-- Right Panel with Login Form -->
        <div class="pawsplay-right-panel">
            <div class="pawsplay-login-card">
                <div class="pawsplay-login-header">
                    <h2 class="pawsplay-login-title">Welcome Back</h2>
                    <p class="pawsplay-login-subtitle">Sign in to your account</p>
                </div>
                
              

                <form method="post" id="pawsplay-login-form">
                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="pawsplay-email">Email</label>
                        <div class="pawsplay-input-container">
                            <i class="fas fa-envelope pawsplay-input-icon"></i>
                            <input type="email" name="txt_email" id="pawsplay-email" class="pawsplay-form-input" placeholder="Enter your email" required />
                        </div>
                    </div>
                    
                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="pawsplay-password">Password</label>
                        <div class="pawsplay-input-container">
                            <i class="fas fa-lock pawsplay-input-icon"></i>
                            <input type="password" name="txt_password" id="pawsplay-password" class="pawsplay-form-input" placeholder="Enter your password" required />
                        </div>
                    </div>
                    
                    <button type="submit" name="btn_submit" class="pawsplay-btn">Login</button>
                </form>
                
                <div class="pawsplay-register-link">
                    Don't have an account? <a href="#">Contact us to register</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Simple form validation
        document.getElementById('pawsplay-login-form').addEventListener('submit', function(e) {
            const email = document.getElementById('pawsplay-email').value;
            const password = document.getElementById('pawsplay-password').value;
            
            // Basic validation
            if (!email || !password) {
                e.preventDefault();
                alert('Please fill in all fields.');
            }
        });
    </script>
</body>
</html>