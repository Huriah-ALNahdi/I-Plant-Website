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
    <h1 class="heading" style="text-align: center;">6 tips for effectively watering your plants</h1>

    <div class="box-container">
        <?php
        // Fetching data from the database
        $sql = "SELECT image_url, Description FROM images WHERE id = 1";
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
                        <p><strong>1- Check Soil Moisture:</strong> Before watering, insert your finger about an inch into the soil to see if it feels dry. This simple test helps prevent overwatering, which can lead to root rot. Different plants have varying moisture needs, so regular checks are essential. Use a moisture meter if you're unsure for more accurate readings.</p>

                        <p><strong>2- Water Deeply but Infrequently:</strong> Instead of giving your plants small amounts of water frequently, water them thoroughly and allow the soil to dry out between waterings. This promotes deep root growth, helping plants become more resilient. A deep soak encourages roots to reach down for moisture, making them stronger. Adjust the frequency based on the plant type and environmental conditions.</p>

                        <p><strong>3- Choose the Right Time:</strong> Water your plants in the early morning or late afternoon when temperatures are cooler. This reduces evaporation, allowing more water to reach the roots. Morning watering also helps prevent fungal diseases, as plants have time to dry out during the day. Avoid watering in the heat of the day to ensure optimal absorption.</p>

                        <p><strong>4- Use Room Temperature Water:</strong> Cold water can shock plant roots, leading to stress and potential damage. Always use water that is at room temperature to ensure better absorption. Allowing water to sit for a while can help it reach the ideal temperature. This simple adjustment can make a significant difference in your plant's health.</p>

                        <p><strong>5- Consider Plant Needs:</strong> Different plants have unique water requirements based on their species and environment. Research each plant's specific needs to determine how much and how often to water. For instance, succulents and cacti prefer drier conditions, while tropical plants may thrive in more moisture. Adjust your watering routine based on these needs for optimal growth.</p>

                        <p><strong>6- Ensure Proper Drainage:</strong> Always use pots with drainage holes to prevent waterlogging, which can lead to root rot. If you notice water pooling at the bottom of the pot, it may be time to repot or adjust your watering habits. Additionally, consider using well-draining soil mixes to enhance drainage. This ensures that excess water can escape, promoting healthier root systems.</p>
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