<?php
//include 'function.php';
include 'db_conf.php';
// Check if user is logged in
//$user_data = check_login($conn);
//$is_logged_in = isset($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>I Plant</title>
    <link rel="stylesheet" href="Pl.css">
    <style>
        body {
            background-color: #f0f0f0;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        header {
            background-color: #96d0a9;
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            margin-left: 15px;
            text-decoration: none;
            color: #333;
        }
    </style>
</head>
<body>

<header>
    <a class="logo" style="font-weight: bold; font-size: 22px;">I Plant</a>
    <nav class="navbar">
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <a href="index.php#types">Plants</a>
        <a href="index.php#learn">Plant Care</a>
    </nav>
</header>

<section class="types" id="types" style="background-color: #f0f0f0; padding: 20px 0; margin: 0; border: none;">
    <h1 class="heading" style="text-align: center;">why is my plant dropping leaves?</h1>

    <div class="box-container">
        <?php
        // Fetching data from the database
        $sql = "SELECT image_url, Description FROM images WHERE id = 14";
        $all_img = $conn->query($sql);

        // Check if the query was successful
        if (!$all_img) {
            die("Query failed: " . $conn->error);
        }

        // Check if there are results
        if ($all_img->num_rows > 0) {
            while ($row = mysqli_fetch_assoc($all_img)) {
        ?>
                 <div class="box" style="margin: 10px; background: transparent; border: none; box-shadow: none; text-align: center;">
                    <div class="image">
                        <img src="<?php echo htmlspecialchars($row["image_url"]); ?>" height="300px" alt="Image Description">   
                    </div>
                    
                    <div class="content" style="max-width: 800px; margin: 20px auto; text-align: justify; line-height: 1.6; font-size: 18px;">
                        <p>When a plant drops leaves, it can be distressing for any plant owner, and several factors may contribute to this issue. One common reason is overwatering, which can lead to root rot. When roots sit in soggy soil for too long, they can't absorb nutrients effectively, causing leaves to yellow and fall. Conversely, underwatering can also result in leaf drop, as plants that are too dry will shed leaves to conserve moisture.</p>

                        <p>Another factor is insufficient light; many plants require specific light conditions to thrive. If they don’t receive enough light, they may drop leaves in an attempt to reduce their energy expenditure. On the other hand, exposure to direct sunlight can scorch leaves, causing them to yellow and drop off. Temperature fluctuations or drafts can also stress plants, leading to leaf drop. Keeping plants in a stable environment helps minimize this risk.</p>

                        <p>Pests and diseases can be culprits as well. Insects like spider mites or aphids can damage leaves, prompting them to fall off. Regularly inspecting your plants for signs of infestations is essential for early detection and treatment. Nutrient deficiencies, particularly nitrogen or potassium, can also cause leaves to drop. If the plant lacks essential nutrients, consider using a balanced fertilizer to support its health.</p>

                        <p>Lastly, seasonal changes can impact leaf drop, as some plants naturally shed leaves in response to environmental shifts. Understanding the specific needs of your plants and monitoring their conditions can help you identify the cause of leaf drop and take appropriate action. By addressing these issues, you can restore your plant’s health and vitality.</p>
                    </div>
                </div>
        <?php
            }
        }
        ?>
    </div>
</section>

<!-- فوتر بنفس لون خلفية الصفحة الرمادي مع خط فاصل رمادي في الأعلى -->
<section class="footer" style="padding: 25px 0; background-color: #f0f0f0; border-top: 1px solid #d0d0d0; margin-top: auto;">
    <div class="credit" style="text-align: center; color: #333333; font-family: 'Cairo', sans-serif; font-size: 14px;"> 
        HBB | All Rights Reserved 
    </div>
</section>

</body>
</html>