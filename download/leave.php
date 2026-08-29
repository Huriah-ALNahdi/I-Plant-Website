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
    <h1 class="heading" style="text-align: center;">Why does my plants have yellow leaves?</h1>

    <div class="box-container">
        <?php
        // Fetching data from the database
        $sql = "SELECT image_url, Description FROM images WHERE id = 2";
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
                        <p>Yellowing leaves on your plants can be a sign of several underlying issues, often indicating stress or poor health. One common cause is overwatering, which leads to root rot and deprives roots of oxygen. When the roots are damaged, they can't uptake nutrients effectively, resulting in yellow leaves. To remedy this, check the soil moisture; if it feels overly wet, allow it to dry out before watering again.</p>

                        <p>Conversely, underwatering can also cause yellowing. If the soil is too dry, plants can't absorb the water and nutrients they need, leading to wilting and yellow leaves. Make sure to establish a consistent watering schedule based on the specific needs of each plant. Nutrient deficiencies, particularly nitrogen, can also result in yellowing foliage. If the plant isn't getting enough nutrients from the soil, consider using a balanced fertilizer to replenish essential elements.</p>

                        <p>Another factor could be insufficient light. Many plants require specific light conditions to thrive; inadequate light can hinder photosynthesis and lead to yellowing. Ensure your plants are placed in appropriate lighting conditions—if they require more light, consider relocating them or supplementing with grow lights.</p>

                        <p>Pests and diseases can also cause leaves to yellow. Inspect your plants for signs of infestations, such as webs or visible insects, and treat accordingly. Lastly, environmental stressors like temperature fluctuations or drafts can impact plant health, leading to yellow leaves. Keeping your plants in a stable environment helps minimize stress. By identifying and addressing these issues promptly, you can restore your plants' health and vibrancy.</p>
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