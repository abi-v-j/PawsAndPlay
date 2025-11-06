 <!-- PHP Registration Form - Position and code unchanged -->
            <?php
            include("../Assets/Connection/Connection.php");

            if (isset($_POST['btn_Register'])) {
                // 1. basic clean-up
                $vendorName  = trim($_POST['txt_Name']);
                $vendorEmail = trim($_POST['txt_Email']);
                $vendorAdd   = trim($_POST['txt_address']);
                $vendorPlace = $_POST['sel_place'];
                $vendorPass  = $_POST['txt_Password'];

                // 2. duplicate email check
                $dup = "SELECT vendor_id FROM tbl_vendor WHERE vendor_email='" . $vendorEmail . "' LIMIT 1";
                if ($conn->query($dup)->num_rows) {
                    echo "<script>alert('Email already registered');</script>";
                } else {
                    // 3. file uploads
                    $vendorPhoto = $vendorProof = "";
                    if (isset($_FILES['filephoto']['name']) && $_FILES['filephoto']['error'] == 0) {
                        $vendorPhoto = $_FILES['filephoto']['name'];
                        move_uploaded_file($_FILES['filephoto']['tmp_name'],
                                            "../Assets/Files/Vendor/Photo/" . $vendorPhoto);
                    }
                    if (isset($_FILES['fileproof']['name']) && $_FILES['fileproof']['error'] == 0) {
                        $vendorProof = $_FILES['fileproof']['name'];
                        move_uploaded_file($_FILES['fileproof']['tmp_name'],
                                            "../Assets/Files/Vendor/Proof/" . $vendorProof);
                    }

                    // 4. insert (status 0 = pending)
                    $ins = "INSERT INTO tbl_vendor(vendor_name, vendor_email, vendor_password, vendor_address,
                                                  vendor_photo, vendor_proof, place_id, vendor_status)
                           VALUES('" . $vendorName . "','" . $vendorEmail . "','" . $vendorPass . "',
                                  '" . $vendorAdd . "','" . $vendorPhoto . "','" . $vendorProof . "',
                                  '" . $vendorPlace . "', 0)";
                    if ($conn->query($ins)) {
                        echo "<script>alert('Registered');window.location='Login.php';</script>";
                    }
                }
            }
            ?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <title>Paws&Play - Vendor Registration</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #fff5f5 0%, #ffe6e6 50%, #ffebeb 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 33, 33, 0.1) 0%, rgba(255, 100, 100, 0.1) 100%);
            top: -100px;
            left: -100px;
        }

        body::after {
            content: '';
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 33, 33, 0.08) 0%, rgba(255, 100, 100, 0.08) 100%);
            bottom: -150px;
            right: -150px;
        }

        .pawsplay-registration-container {
            width: 100%;
            max-width: 900px;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border-radius: 24px;
            box-shadow: 0 25px 50px rgba(255, 33, 33, 0.15);
            overflow: hidden;
            position: relative;
            z-index: 1;
        }

        .pawsplay-registration-header {
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            color: white;
            padding: 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .pawsplay-registration-header::before {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            top: -50px;
            right: -50px;
        }

        .pawsplay-registration-header::after {
            content: '';
            position: absolute;
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.08);
            bottom: -50px;
            left: -50px;
        }

        .pawsplay-logo {
            font-size: 42px;
            font-weight: 800;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }

        .pawsplay-tagline {
            font-size: 20px;
            font-weight: 600;
            opacity: 0.9;
            margin-bottom: 15px;
        }

        .pawsplay-subtitle {
            font-size: 16px;
            opacity: 0.8;
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.5;
        }

        .pawsplay-registration-body {
            padding: 40px;
        }

        .pawsplay-form-title {
            font-size: 28px;
            font-weight: 700;
            color: #333;
            margin-bottom: 30px;
            text-align: center;
            position: relative;
        }

        .pawsplay-form-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            border-radius: 2px;
        }

        .pawsplay-form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        .pawsplay-form-group {
            margin-bottom: 20px;
        }

        .pawsplay-form-group.full-width {
            grid-column: 1 / -1;
        }

        .pawsplay-form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 15px;
        }

        .pawsplay-form-label i {
            color: #ff2121;
            margin-right: 8px;
            width: 20px;
            text-align: center;
        }

        .pawsplay-form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e1e5ee;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafc;
            color: #333;
        }

        .pawsplay-form-input:focus {
            border-color: #ff2121;
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 33, 33, 0.1);
        }

        .pawsplay-form-textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e1e5ee;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafc;
            color: #333;
            resize: vertical;
            min-height: 100px;
            font-family: inherit;
        }

        .pawsplay-form-textarea:focus {
            border-color: #ff2121;
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 33, 33, 0.1);
        }

        .pawsplay-form-select {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e1e5ee;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafc;
            color: #333;
            cursor: pointer;
        }

        .pawsplay-form-select:focus {
            border-color: #ff2121;
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 33, 33, 0.1);
        }

        .pawsplay-file-upload-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .pawsplay-file-input-container {
            border: 2px dashed #e1e5ee;
            border-radius: 12px;
            padding: 25px 20px;
            text-align: center;
            transition: all 0.3s ease;
            background: #f9fafc;
            cursor: pointer;
        }

        .pawsplay-file-input-container:hover {
            border-color: #ff2121;
            background: #fff5f5;
        }

        .pawsplay-file-input-container i {
            font-size: 32px;
            color: #ff2121;
            margin-bottom: 10px;
            display: block;
        }

        .pawsplay-file-input-container input[type="file"] {
            width: 100%;
            margin-top: 10px;
            cursor: pointer;
        }

        .pawsplay-file-input-title {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .pawsplay-file-input-desc {
            font-size: 12px;
            color: #666;
        }

        .pawsplay-btn-group {
            grid-column: 1 / -1;
            display: flex;
            gap: 15px;
            justify-content: center;
            margin-top: 20px;
        }

        .pawsplay-btn {
            padding: 16px 40px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .pawsplay-btn-submit {
            background: linear-gradient(135deg, #ff2121 0%, #ff6b6b 100%);
            color: white;
        }

        .pawsplay-btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        .pawsplay-btn-submit:hover::before {
            left: 100%;
        }

        .pawsplay-btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(255, 33, 33, 0.3);
        }

        .pawsplay-btn-reset {
            background: #f8f9fa;
            color: #666;
            border: 2px solid #e1e5ee;
        }

        .pawsplay-btn-reset:hover {
            background: #e9ecef;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .pawsplay-form-hint {
            font-size: 12px;
            color: #666;
            margin-top: 5px;
            font-style: italic;
        }

        .pawsplay-password-strength {
            margin-top: 5px;
            height: 4px;
            background: #e1e5ee;
            border-radius: 2px;
            overflow: hidden;
        }

        .pawsplay-password-strength-bar {
            height: 100%;
            width: 0%;
            background: #ff2121;
            transition: all 0.3s ease;
        }

        .pawsplay-paw-decoration {
            position: absolute;
            font-size: 20px;
            color: rgba(255, 33, 33, 0.15);
            z-index: 0;
        }

        .pawsplay-paw-1 {
            top: 20%;
            left: 5%;
        }

        .pawsplay-paw-2 {
            bottom: 15%;
            right: 5%;
        }

        .pawsplay-features {
            grid-column: 1 / -1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin: 20px 0;
            padding: 20px;
            background: #fff5f5;
            border-radius: 12px;
            border: 1px solid rgba(255, 33, 33, 0.1);
        }

        .pawsplay-feature {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #444;
        }

        .pawsplay-feature i {
            color: #ff2121;
            font-size: 16px;
        }

        @media (max-width: 768px) {
            .pawsplay-form-grid {
                grid-template-columns: 1fr;
            }
            
            .pawsplay-file-upload-group {
                grid-template-columns: 1fr;
            }
            
            .pawsplay-registration-body {
                padding: 30px 20px;
            }
            
            .pawsplay-registration-header {
                padding: 30px 20px;
            }
            
            .pawsplay-logo {
                font-size: 36px;
            }
            
            .pawsplay-btn-group {
                flex-direction: column;
            }
            
            .pawsplay-btn {
                width: 100%;
            }
            
            .pawsplay-features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Decorative paw prints -->
    <div class="pawsplay-paw-decoration pawsplay-paw-1">
        <i class="fas fa-paw"></i>
    </div>
    <div class="pawsplay-paw-decoration pawsplay-paw-2">
        <i class="fas fa-paw"></i>
    </div>

    <div class="pawsplay-registration-container">
        <div class="pawsplay-registration-header">
            <div class="pawsplay-logo">Paws&Play</div>
            <div class="pawsplay-tagline">Become a Vendor Partner</div>
            <div class="pawsplay-subtitle">Join our network of trusted pet service providers and grow your business with us</div>
        </div>
        
        <div class="pawsplay-registration-body">
            <h2 class="pawsplay-form-title">Vendor Registration</h2>
            
           
            <form action="" method="post" enctype="multipart/form-data">
                <div class="pawsplay-form-grid">
                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_Name">
                            <i class="fas fa-user"></i>Business Name
                        </label>
                        <input required type="text" name="txt_Name" id="txt_Name" class="pawsplay-form-input"
                               title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
                               pattern="^[A-Z][a-zA-Z ]*$"
                               placeholder="Enter your business name"/>
                        <div class="pawsplay-form-hint">First letter must be capital, only letters and spaces allowed</div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_Email">
                            <i class="fas fa-envelope"></i>Business Email
                        </label>
                        <input required type="email" name="txt_Email" id="txt_Email" class="pawsplay-form-input"
                               placeholder="Enter your business email"/>
                    </div>

                    <div class="pawsplay-form-group full-width">
                        <label class="pawsplay-form-label" for="txt_address">
                            <i class="fas fa-home"></i>Business Address
                        </label>
                        <textarea required name="txt_address" id="txt_address" class="pawsplay-form-textarea"
                                  placeholder="Enter your complete business address"></textarea>
                    </div>

                    <div class="pawsplay-form-group full-width">
                        <label class="pawsplay-form-label">
                            <i class="fas fa-file-upload"></i>Required Documents
                        </label>
                        <div class="pawsplay-file-upload-group">
                            <div class="pawsplay-file-input-container">
                                <i class="fas fa-camera"></i>
                                <div class="pawsplay-file-input-title">Business Photo</div>
                                <div class="pawsplay-file-input-desc">Upload a clear photo of your business</div>
                                <input required type="file" name="filephoto" id="filephoto" accept="image/*"/>
                            </div>
                            
                            <div class="pawsplay-file-input-container">
                                <i class="fas fa-file-certificate"></i>
                                <div class="pawsplay-file-input-title">Business Proof</div>
                                <div class="pawsplay-file-input-desc">Upload business registration/license</div>
                                <input required type="file" name="fileproof" id="fileproof" accept="image/*,.pdf,.doc,.docx"/>
                            </div>
                        </div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="sel_district">
                            <i class="fas fa-map-marker-alt"></i>District
                        </label>
                        <select required name="sel_district" id="sel_district" class="pawsplay-form-select" onchange="getPlace(this.value)">
                            <option value="">-- Select District --</option>
                            <?php
                            $selDist = "SELECT * FROM tbl_district";
                            $resDist = $conn->query($selDist);
                            while ($r = $resDist->fetch_assoc()) {
                                echo '<option value="' . $r["district_id"] . '">' . $r["district_name"] . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="sel_place">
                            <i class="fas fa-location-dot"></i>Place
                        </label>
                        <select required name="sel_place" id="sel_place" class="pawsplay-form-select">
                            <option value="">-- Select Place --</option>
                        </select>
                    </div>

                    <div class="pawsplay-form-group full-width">
                        <label class="pawsplay-form-label" for="txt_Password">
                            <i class="fas fa-lock"></i>Account Password
                        </label>
                        <input required type="password" name="txt_Password" id="txt_Password" class="pawsplay-form-input"
                               pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                               title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
                               placeholder="Create a secure password for your account"/>
                        <div class="pawsplay-password-strength">
                            <div class="pawsplay-password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="pawsplay-form-hint">Must include uppercase, lowercase, number, and 8+ characters</div>
                    </div>

                    <div class="pawsplay-features">
                        <div class="pawsplay-feature">
                            <i class="fas fa-shield-alt"></i>
                            <span>Secure & Verified Platform</span>
                        </div>
                        <div class="pawsplay-feature">
                            <i class="fas fa-users"></i>
                            <span>Access to Pet Lovers Community</span>
                        </div>
                        <div class="pawsplay-feature">
                            <i class="fas fa-chart-line"></i>
                            <span>Business Growth Opportunities</span>
                        </div>
                        <div class="pawsplay-feature">
                            <i class="fas fa-headset"></i>
                            <span>24/7 Vendor Support</span>
                        </div>
                    </div>

                    <div class="pawsplay-btn-group">
                        <button type="submit" name="btn_Register" id="btn_Register" class="pawsplay-btn pawsplay-btn-submit">
                            <i class="fas fa-store"></i> Register Business
                        </button>
                        <button type="reset" class="pawsplay-btn pawsplay-btn-reset">
                            <i class="fas fa-undo"></i> Clear Form
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="../Assets/JQ/jQuery.js"></script>
    <script>
    function getPlace(did) {
        $.ajax({
            url: "../Assets/AjaxPages/AjaxPlace.php?did=" + did,
            success: function (html) {
                $("#sel_place").html(html);
            }
        });
    }

    // Enhanced form interactions
    document.addEventListener('DOMContentLoaded', function() {
        // Password strength indicator
        const passwordInput = document.getElementById('txt_Password');
        const strengthBar = document.getElementById('passwordStrengthBar');
        
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            
            if (password.length >= 8) strength += 25;
            if (/[a-z]/.test(password)) strength += 25;
            if (/[A-Z]/.test(password)) strength += 25;
            if (/[0-9]/.test(password)) strength += 25;
            
            strengthBar.style.width = strength + '%';
            strengthBar.style.background = strength < 50 ? '#ff2121' : strength < 75 ? '#ffa500' : '#28a745';
        });

        // File input styling
        const fileInputs = document.querySelectorAll('input[type="file"]');
        fileInputs.forEach(input => {
            input.addEventListener('change', function() {
                const container = this.closest('.pawsplay-file-input-container');
                if (this.files.length > 0) {
                    container.style.borderColor = '#28a745';
                    container.style.background = '#f0fff0';
                } else {
                    container.style.borderColor = '#e1e5ee';
                    container.style.background = '#f9fafc';
                }
            });
        });

        // Form validation styling
        const form = document.querySelector('form');
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.style.borderColor = '#ff2121';
            });
            
            input.addEventListener('blur', function() {
                if (this.checkValidity()) {
                    this.style.borderColor = '#28a745';
                } else if (this.value === '') {
                    this.style.borderColor = '#e1e5ee';
                }
            });
        });
    });
    </script>
</body>
</html>