<!DOCTYPE HTML>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Applying</title>
    </head>
    <body>
        <main>
        <form action="applying.php" method="POST">
            <input type="text" name="product_name" placeholder="Product Name" required>
            <input type="number" name="price" placeholder="Product price" required>
            <input type="submit" name="submit" value="submit">
        </main>
<?php
    include '__show_records.php';
        if (!empty($_POST['submit'])){
        $name = $_POST['product_name'] ?? 'Default Pen';
        $price = $_POST['price'] ?? '3.33';
        $query = "INSERT INTO products (product_name, price) VALUES ('$name', $price)";
        $result = mysqli_query($link, $query);
        
        if ($result) {
            show_records($link);
            }
            else{
                echo '<p>' .mysqli_error($link).'</p>';
            }
            mysqli_close($link);
    }
    ?>
    </body>
    </html>