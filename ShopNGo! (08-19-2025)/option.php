<?php
$page_title = "SHOPNGO - Landing page";
$current_page = "home";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    <link rel="stylesheet" href="assets/css/heads.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet" href="assets/css/opt.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet" href="assets/css/foot.css?v=<?php echo time(); ?>"/>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <main class="content-wrapper">
    <div class="green-header">
        <h1 class="maintitle">SHOPNGO!</h1>
        <div class="taglinebox">TAGLINE HERE</div>
    </div>
    
    <hr class="line">
    <hr class="line2">
    <h1 class="welcome">Select your role to continue!</h1>

<div class="row">
    <div class="role">
        <img src="https://i2-prod.walesonline.co.uk/news/uk-news/article30429314.ece/ALTERNATES/s1200c/0_GettyImages-1485786237.jpg" alt="Customer">
        <a href="customer-registration.php" class="choose customer">
            <img src="images\cart.png" class="icon">
            Customer
        </a>
    </div>
    <div class="role">
        <img src="https://assets.entrepreneur.com/content/3x2/2000/1710431475-small-business-owners-retain-employees-g-1618826804.jpg?format=pjeg&auto=webp&crop=1:1" alt="Staff">
        <a href="staff-registration.php" class="choose staff">
            <img src="images\bag.png" class="icon">
            Staff
        </a>
    </div>
</div>
</main>


        <?php include 'includes/footer.php'; ?>
    <script src="js/scripts.js"></script>
</body>
</html>
