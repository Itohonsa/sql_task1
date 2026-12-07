<!DOCTYPE HTML>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Adding/Applying</title>
    </head>
    <body>
        <main>
        <form action="applying.php" method="POST">
            <label for="product_name">Product name</label>
            <input type="text" id="product_name" name="product_name" placeholder="Product Name" required>
            <label for="price">Price (£)</label>
            <input type="number" id= "price" name="price" placeholder="Product price" step="0.01" required>
            <label for="description">Description</label>
            <textarea rows="" cols="" id="description" placeholder="Product Description"></textarea>
            <input type="submit" name="submit" value="submit">
        </main>
<?php
    include '__show_records.php';
        if (!empty($_POST['submit'])){
        $name = $_POST['product_name'] ?? 'Default Pen';
        $price = $_POST['price'] ?? 3.33;
        $query = "INSERT INTO products (product_name, price) VALUES ('$name', $price)";
        $result = mysqli_query($link, $query);
        
        if ($result) {
            $_SESSION['recent_op'] = 'Adding/Applying';
            header("Location: main.php");
        }else{
            echo '<p>' .mysqli_error($link).'</p>';
            // header("Location: main.php");
        }
        mysqli_close($link);
    }
    ?>
    </body>
    </html>