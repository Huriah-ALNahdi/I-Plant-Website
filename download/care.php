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
   <a class="logo">I Plant</a>
<nav class="navbar">
    <a href="index.php">Home</a>
    <a href="index.php#about">About</a>
    <a href="index.php#types">Plants</a>
    <a href="index.php#learn">Plant Care</a>
</nav>
        </header>





<section class="types" id="types" style="background-color: #f0f0f0; padding: 20px 0; margin: 0; border: none;">
    <h1 class="heading" style="text-align: center;">6 Common Indoor Plant Care Mistakes</h1>

    <div class="box-container">
        <?php
        // Fetching data from the database
        $sql = "SELECT image_url, Description FROM images WHERE id = 13";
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
                        <p>1- One of the most frequent mistakes is giving plants too much water. This can lead to root rot and other issues, as excess moisture suffocates roots. Always check the soil moisture before watering and ensure pots have drainage holes. Allowing the top inch of soil to dry out between waterings can help prevent this problem.</p>

                        <p>2- Many indoor plants require specific light conditions to thrive. Placing them in low light when they need bright light can stunt their growth or cause them to become leggy. Research your plants' light requirements to position them accordingly. If natural light is lacking, consider using grow lights to supplement their needs.</p>

                        <p>3- Indoor environments can be quite dry, especially during winter months when heating is used. Many tropical plants thrive in higher humidity, and neglecting this can lead to leaf drop or browning tips. To increase humidity, consider using a humidifier or placing a tray of water near your plants. Misting the leaves occasionally can also help maintain moisture levels.</p>

                        <p>4- Different plants have unique soil requirements, and using garden soil or heavy potting mixes can hinder drainage and root health. It’s essential to choose a potting mix that suits your plant type for optimal growth. For instance, succulents prefer sandy soil, while tropical plants benefit from a moisture-retaining mix. Always repot plants in the appropriate soil to support their needs.</p>

                        <p>5- Many plant owners forget to fertilize their indoor plants, which can lead to nutrient deficiencies and poor growth. Fertilizing regularly during the growing season is crucial for healthy foliage and blooms. Use a balanced fertilizer that suits your plant species, and follow the recommended application rates. Over-fertilizing can also harm plants, so moderation is key.</p>

                        <p>6- Neglecting to prune plants can result in overgrowth, which may affect their overall health and appearance. Regular pruning helps remove dead or yellowing leaves, encourages new growth, and maintains the plant's shape. Knowing when and how to trim your plants is essential; many benefit from pruning in early spring. Always use clean, sharp tools to make precise cuts and avoid damaging the plant.</p>
                    </div>
                </div>
        <?php
            }
        } else {
            echo "<p style='text-align: center;'>No images found for this ID.</p>";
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


