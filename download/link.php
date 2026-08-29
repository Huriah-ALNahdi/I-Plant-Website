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
    <h1 class="heading" style="text-align: center;">How to care for plants while you're away?</h1>

    <div class="box-container">
        <?php
        // Fetching data from the database
        $sql = "SELECT image_url, Description FROM images WHERE id = 22";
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
                        <p>Caring for plants while you’re away requires some planning to ensure they remain healthy and thriving. First, assess the needs of each plant and group them according to their light and water requirements. This helps streamline care and makes it easier to provide the right environment for each type.</p>

                        <p>Before leaving, water your plants thoroughly to ensure they are well-hydrated. Use a self-watering system or place pots in a basin of water to keep the soil moist for longer periods. Another option is to create a DIY watering globe using a filled bottle with a small hole in the cap, allowing water to seep out gradually.</p>

                        <p>If your plants require bright light, consider moving them to a well-lit area before your departure. For those that prefer indirect light, place them in a spot where they will receive filtered sunlight. You can also use sheer curtains to diffuse harsh sunlight and prevent leaf burn.</p>

                        <p>For longer trips, consider asking a friend or neighbor to check in on your plants. Provide them with clear instructions on watering schedules and any specific care requirements. Alternatively, many communities have services that offer plant-sitting during vacations.</p>

                        <p>If you're leaving for an extended period, prune any dead or yellowing leaves beforehand. This helps reduce the plant's energy consumption and encourages healthy growth. Lastly, ensure all pots have proper drainage to prevent root rot during your absence. By preparing your plants properly, you can enjoy your time away without worrying about their well-being.</p>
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