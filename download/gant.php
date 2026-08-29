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
    <h1 class="heading" style="text-align: center;">How to keep Gnats from the soil & treat?</h1>

    <div class="box-container">
        <?php
        // Fetching data from the database
        $sql = "SELECT image_url, Description FROM images WHERE id = 7";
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
                        <p>Keeping gnats away from your plants and effectively treating them involves a combination of prevention and targeted actions. First, it’s essential to identify the source of the problem; gnats often thrive in moist, organic-rich soil, particularly in potted plants. To prevent infestations, avoid overwatering your plants, as soggy soil provides an ideal breeding ground for these pests. Allow the top inch of soil to dry out between waterings, as this disrupts the life cycle of gnats and discourages them from laying eggs.</p>

                        <p>If you notice gnats around your plants, consider using yellow sticky traps placed near the soil surface. These traps attract adult gnats, helping to reduce their population. Another effective method is to cover the soil surface with a layer of sand or fine gravel; this deters gnats from accessing the moist soil beneath. Additionally, you can introduce beneficial nematodes or predatory insects like fungus gnats, which feed on the larvae in the soil.</p>

                        <p>For a more direct treatment, consider using a mixture of water and hydrogen peroxide (one part hydrogen peroxide to four parts water) to drench the soil. This solution kills larvae while being safe for the plant. Regularly inspect your plants for signs of infestations, such as wilting leaves or visible gnats, and address issues promptly.</p>

                        <p>If infestations persist, repotting the plant in fresh, sterile soil may be necessary to eliminate any lingering eggs or larvae. Remember to clean your plant pots and tools regularly to avoid introducing pests from outside. By implementing these prevention and treatment strategies, you can effectively manage and eliminate gnats, ensuring a healthier environment for your plants.</p>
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