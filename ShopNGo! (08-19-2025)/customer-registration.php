<?php
$page_title = "SHOPNGO - Customer Registration";
$current_page = "customer";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/heads.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet" href="assets/css/custreg.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet" href="assets/css/foot.css?v=<?php echo time(); ?>"/>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="registration-container">
        <div class="image-section">
            <div class="grocery-image-placeholder">
                <img src="https://platform.theverge.com/wp-content/uploads/sites/2/chorus/uploads/chorus_asset/file/25071019/amazon_fresh_delivery.jpg?quality=90&strip=all&crop=21.856060606061,0,56.287878787879,100" alt="Grocery delivery">
            </div>
        </div>


        <div class="form-section">
            <div class="form-logo-section">
                <div class="form-logo-placeholder"></div>
                <div class="form-website-name">SHOPNGO</div>
            </div>

            <div class="form-content">
                <h1 class="form-heading">Customer Registration</h1>
                <p class="form-description">
                    New to the website? 
                    <span class="create-account-link" onclick="createAccount()">Create an account now!</span>
                </p>
                <p class="form-subtext">It's FREE and takes less than a minute!</p>

                <form class="registration-form" onsubmit="handleSubmit(event)">
                    <div class="form-group">
                        <label class="form-label" for="email">
                            Email Address<span class="required-asterisk">*</span>
                        </label>
                        <input type="email" id="email" name="email" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">
                            Password<span class="required-asterisk">*</span>
                        </label>
                        <input type="password" id="password" name="password" class="form-input" required>
                    </div>
                    
                    <a href="landing-page.php">
  <button type="button" class="submit-button">Log in now</button>
</a>


</form>

                <div class="forgot-password-section">
                    <span class="forgot-password-text">Forgot Password? </span>
                    <span class="forgot-password-link" onclick="forgotPassword()">Click here!</span>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    <script src="js/scripts.js"></script>
</body>
</html>
