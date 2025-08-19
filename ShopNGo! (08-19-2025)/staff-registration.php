<?php
$page_title = "SHOPNGO - Staff Registration";
$current_page = "staff";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/heads.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet" href="assets/css/staffreg.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet" href="assets/css/foot.css?v=<?php echo time(); ?>"/>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="registration-container">
        <div class="image-section">
            <div class="staff-image-placeholder">
                <img src="https://media.licdn.com/dms/image/v2/C5622AQGkDy6uIdzNTQ/feedshare-shrink_2048_1536/feedshare-shrink_2048_1536/0/1584712786396?e=2147483647&v=beta&t=bnQrCBwlXvwjSySMdWBrewHBCibvsD32xzz6SEYrr3E" alt="Staff member">
            </div>
        </div>


        <div class="form-section">
            <div class="form-logo-section">
                <div class="form-logo-placeholder"></div>
                <div class="form-website-name">SHOPNGO</div>
            </div>


            <div class="form-content">
                <h1 class="form-heading">Staff Registration</h1>
                <p class="form-description">
                    Are you a new member or staff? 
                    <span class="create-account-link" onclick="createAccount()">Click here to create your account!</span>
                </p>


                <form class="registration-form" onsubmit="handleStaffSubmit(event)">
                    <div class="form-group">
                        <label class="form-label" for="staffId">
                            Staff ID Number<span class="required-asterisk">*</span>
                        </label>
                        <input type="text" id="staffId" name="staffId" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="fullName">
                            Full Name<span class="required-asterisk">*</span>
                        </label>
                        <input type="text" id="fullName" name="fullName" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">
                            Password<span class="required-asterisk">*</span>
                        </label>
                        <input type="password" id="password" name="password" class="form-input" required>
                    </div>

                    <button type="submit" class="submit-button">Log in now</button>
                </form>


                <div class="forgot-password-section">
                    <span class="forgot-password-text">Forgot Password? </span>
                    <span class="forgot-password-link" onclick="forgotPassword()">Click here!</span>
                </div>
            </div>

 
            <div class="notice-section">
                <div class="notice-title">Notice:</div>
                <div class="notice-text">
                    This login area is reserved for official staff access only. Unauthorized use is prohibited. 
                    Customers may register for an account using the Customer option.
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/scripts.js"></script>
</body>
</html>
