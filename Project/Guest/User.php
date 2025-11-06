<!-- PHP Registration Form - Position and code unchanged -->
<?php
include("../Assets/Connection/Connection.php");

if (isset($_POST['btn_submit'])) {
    // 1. basic clean-up
    $name = trim($_POST['txt_name']);
    $email = trim($_POST['txt_email']);
    $contact = trim($_POST['txt_contact']);
    $address = trim($_POST['txt_address']);
    $gender = $_POST['btn_gender'];
    $DOB = $_POST['txt_DOB'];
    $place = $_POST['sel_place'];
    $password = $_POST['txt_password'];
    $repass = $_POST['txt_repassword'];

    // 2. password match
    if ($password !== $repass) {
        echo "<script>alert('Password does not match');</script>";
    } else {
        // 3. duplication check (email)
        $dup = "SELECT user_id FROM tbl_user WHERE user_email='" . $email . "' LIMIT 1";
        if ($conn->query($dup)->num_rows) {
            echo "<script>alert('Email already registered');</script>";
        } else {
            // 4. photo upload
            $photo = "";
            if (isset($_FILES['filephoto']['name']) && $_FILES['filephoto']['error'] == 0) {
                $photo = $_FILES['filephoto']['name'];
                $temp = $_FILES['filephoto']['tmp_name'];
                move_uploaded_file($temp, "../Assets/Files/Userphotos/" . $photo);
            }

            // 5. insert
            $ins = "INSERT INTO tbl_user(user_name,user_email,user_contact,user_address,user_gender,user_dob,place_id,user_photo,user_password)
                                VALUES('" . $name . "','" . $email . "','" . $contact . "','" . $address . "','" . $gender . "','" . $DOB . "','" . $place . "','" . $photo . "','" . $password . "')";
            if ($conn->query($ins)) {
                echo "<script>alert('Registered');window.location='Login.php';</script>";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Paws&Play - User Registration</title>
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
            max-width: 1000px;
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

        .pawsplay-gender-group {
            display: flex;
            gap: 20px;
            margin-top: 8px;
        }

        .pawsplay-gender-option {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            border: 2px solid #e1e5ee;
            border-radius: 12px;
            background: #f9fafc;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
        }

        .pawsplay-gender-option:hover {
            border-color: #ff2121;
            background: #fff5f5;
        }

        .pawsplay-gender-option input[type="radio"] {
            margin: 0;
            accent-color: #ff2121;
        }

        .pawsplay-gender-option.selected {
            border-color: #ff2121;
            background: #fff5f5;
            box-shadow: 0 0 0 4px rgba(255, 33, 33, 0.1);
        }

        .pawsplay-file-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px dashed #e1e5ee;
            border-radius: 12px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafc;
            color: #666;
            cursor: pointer;
        }

        .pawsplay-file-input:focus {
            border-color: #ff2121;
            background: white;
            outline: none;
            box-shadow: 0 0 0 4px rgba(255, 33, 33, 0.1);
        }

        .pawsplay-file-input:hover {
            border-color: #ff2121;
            background: #fff5f5;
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

        @media (max-width: 768px) {
            .pawsplay-form-grid {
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

            .pawsplay-gender-group {
                flex-direction: column;
                gap: 10px;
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
            <div class="pawsplay-tagline">Join Our Pet Loving Community</div>
        </div>

        <div class="pawsplay-registration-body">
            <h2 class="pawsplay-form-title">User Registration</h2>



            <form enctype="multipart/form-data" method="post">
                <div class="pawsplay-form-grid">
                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_name">
                            <i class="fas fa-user"></i>Full Name
                        </label>
                        <input required type="text" name="txt_name" id="txt_name" class="pawsplay-form-input"
                            title="Name Allows Only Alphabets,Spaces and First Letter Must Be Capital Letter"
                            pattern="^[A-Z][a-zA-Z ]*$" placeholder="Enter your full name" />
                        <div class="pawsplay-form-hint">First letter must be capital, only letters and spaces allowed
                        </div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_email">
                            <i class="fas fa-envelope"></i>Email Address
                        </label>
                        <input required type="email" name="txt_email" id="txt_email" class="pawsplay-form-input"
                            placeholder="Enter your email address" />
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_contact">
                            <i class="fas fa-phone"></i>Contact Number
                        </label>
                        <input required type="text" name="txt_contact" id="txt_contact" class="pawsplay-form-input"
                            pattern="[7-9]{1}[0-9]{9}" title="Phone number with 7-9 and remaining 9 digit with 0-9"
                            placeholder="Enter your contact number" />
                        <div class="pawsplay-form-hint">Must start with 7, 8, or 9 and be 10 digits total</div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_DOB">
                            <i class="fas fa-calendar"></i>Date of Birth
                        </label>
                        <?php
                        // earliest date a visitor may pick and still be 18 today
                        $minAge = date('Y-m-d', strtotime('-18 years'));
                        ?>
                        <input required type="date" max="<?= $minAge ?>" name="txt_DOB" id="txt_DOB"
                            class="pawsplay-form-input">
                    </div>

                    <div class="pawsplay-form-group full-width">
                        <label class="pawsplay-form-label" for="txt_address">
                            <i class="fas fa-home"></i>Address
                        </label>
                        <textarea required name="txt_address" id="txt_address" class="pawsplay-form-textarea"
                            placeholder="Enter your complete address"></textarea>
                    </div>

                    <div class="pawsplay-form-group full-width">
                        <label class="pawsplay-form-label">
                            <i class="fas fa-venus-mars"></i>Gender
                        </label>
                        <div class="pawsplay-gender-group">
                            <label class="pawsplay-gender-option" for="gender_male">
                                <input required type="radio" name="btn_gender" value="male" id="gender_male" />
                                <i class="fas fa-mars"></i> Male
                            </label>
                            <label class="pawsplay-gender-option" for="gender_female">
                                <input required type="radio" name="btn_gender" value="female" id="gender_female" />
                                <i class="fas fa-venus"></i> Female
                            </label>
                        </div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="sel_district">
                            <i class="fas fa-map-marker-alt"></i>District
                        </label>
                        <select required name="sel_district" id="sel_district" class="pawsplay-form-select"
                            onchange="getPlace(this.value)">
                            <option value="">-- Select District --</option>
                            <?php
                            $selDist = "SELECT * FROM tbl_district";
                            $resDist = $conn->query($selDist);
                            while ($rowDist = $resDist->fetch_assoc()) {
                                echo '<option value="' . $rowDist["district_id"] . '">' . $rowDist["district_name"] . '</option>';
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

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="filephoto">
                            <i class="fas fa-camera"></i>Profile Photo
                        </label>
                        <input required type="file" name="filephoto" id="filephoto" class="pawsplay-file-input" />
                        <div class="pawsplay-form-hint">Upload your profile picture</div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_password">
                            <i class="fas fa-lock"></i>Password
                        </label>
                        <input required type="password" name="txt_password" id="txt_password"
                            class="pawsplay-form-input" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
                            title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters"
                            placeholder="Create a strong password" />
                        <div class="pawsplay-password-strength">
                            <div class="pawsplay-password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div class="pawsplay-form-hint">Must include uppercase, lowercase, number, and 8+ characters
                        </div>
                    </div>

                    <div class="pawsplay-form-group">
                        <label class="pawsplay-form-label" for="txt_repassword">
                            <i class="fas fa-lock"></i>Confirm Password
                        </label>
                        <input required type="password" name="txt_repassword" id="txt_repassword"
                            class="pawsplay-form-input" placeholder="Re-enter your password" />
                    </div>

                    <div class="pawsplay-btn-group">
                        <button type="submit" name="btn_submit" class="pawsplay-btn pawsplay-btn-submit">
                            <i class="fas fa-user-plus"></i> Create Account
                        </button>
                        <button type="reset" class="pawsplay-btn pawsplay-btn-reset">
                            <i class="fas fa-undo"></i> Reset Form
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
        document.addEventListener('DOMContentLoaded', function () {
            // Gender selection styling
            const genderOptions = document.querySelectorAll('.pawsplay-gender-option');
            genderOptions.forEach(option => {
                option.addEventListener('click', function () {
                    genderOptions.forEach(opt => opt.classList.remove('selected'));
                    this.classList.add('selected');
                    const radio = this.querySelector('input[type="radio"]');
                    radio.checked = true;
                });
            });

            // Password strength indicator
            const passwordInput = document.getElementById('txt_password');
            const strengthBar = document.getElementById('passwordStrengthBar');

            passwordInput.addEventListener('input', function () {
                const password = this.value;
                let strength = 0;

                if (password.length >= 8) strength += 25;
                if (/[a-z]/.test(password)) strength += 25;
                if (/[A-Z]/.test(password)) strength += 25;
                if (/[0-9]/.test(password)) strength += 25;

                strengthBar.style.width = strength + '%';
                strengthBar.style.background = strength < 50 ? '#ff2121' : strength < 75 ? '#ffa500' : '#28a745';
            });

            // Real-time password match validation
            const confirmPassword = document.getElementById('txt_repassword');
            confirmPassword.addEventListener('input', function () {
                if (this.value !== passwordInput.value) {
                    this.style.borderColor = '#ff2121';
                } else {
                    this.style.borderColor = '#28a745';
                }
            });

            // Form validation styling
            const form = document.querySelector('form');
            const inputs = form.querySelectorAll('input, select, textarea');

            inputs.forEach(input => {
                input.addEventListener('focus', function () {
                    this.parentElement.classList.add('focused');
                });

                input.addEventListener('blur', function () {
                    this.parentElement.classList.remove('focused');
                    if (this.checkValidity()) {
                        this.style.borderColor = '#28a745';
                    }
                });
            });
        });
    </script>
</body>

</html>