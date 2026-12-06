<?php
    require_once "../config_test.php";
    function show_records ($link){
        $query = 'SELECT * FROM products';
        $result = mysqli_query($link, $query);
        $num = mysqli_num_rows($result);

        if ($num > 0){
            echo '<h1> Records in Products Table </h1>';

            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                echo '<br>' .$row['id']. ' | ' .$row['product_name']. ' | ' .$row['description']. ' | ' .$row['price']. ' | ' .$row['created_at'];
            }echo "<br>$num Records";
        }else{
            echo '<p>' .mysqli_error($link). '</p>';
        }
    }
    show_records($link);
    ?>