<!DOCTYPE HTML>
<html>
    <head>
        <meta charset="UTF-8">
        <title> Wipe-out</title>
    </head>
    <body>
        <?php
            require_once "../config_test.php";
            $query1 = 'DROP TABLE IF EXISTS products';
            $result1 = mysqli_query($link, $query1);
            
            if ($result1) {
                echo '<p>Succesfully dropped table</p>';

                $query2 = "CREATE TABLE IF NOT EXISTS products(
                id INT PRIMARY KEY AUTO_INCREMENT,
                product_name VARCHAR(255),
                description TEXT,
                price DECIMAL(10, 2),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )";
                $result2 = mysqli_query($link, $query2);
                
                if ($result2){
                    echo '<p>Successfully recreated table</p>';
                    sleep(2);
                    $_SESSION['recent_op'] = 'Wipeout';
                    header("Location: main.php");
                }else{
                    echo '<p>' .mysqli_error($link). '</p>';
                }
            }else{
                echo '<p>' .mysqli_error($link). '</p>';
                }
        ?>
    </body>
</html>