<!DOCTYPE HTML>

<html lang="en">
    <head>
        <meta charset = "UTF-8">
        <title>Secure</title>
    </head>
    <body>
        <form action ="security.php" method = "POST">
            <p>New Name: <input type="text" name="product_name">
                         <input type="submit">
            </p>
        </form>

        <?php
            require_once "../config_test.php";

            if (!empty($_POST['product_name']) && !is_numeric($_POST['product_name'])){
                $name = $_POST['product_name'];
                $name = mysqli_real_escape_string($link, $name);
                $name = strip_tags($name);

                $query = 'UPDATE products SET product_name= "'.$name.'" WHERE id = 1';
                mysqli_query($link, $query);
            }else{
                echo 'No valid name submitted';
            }

            $query = 'SELECT * FROM products WHERE id = 1';
            $result = mysqli_query($link, $query);

            while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
                echo "<p>Name: $row[1]</p>";
            }
            mysqli_close($link);
            ?>
</html>