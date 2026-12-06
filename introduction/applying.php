<?php
    require_once "../config_test.php";

    function show_records($link){
        $query = 'SELECT * FROM products';
        $result = mysqli_query($link, $query);

        if($result){
            echo '<h1> Records in Products Table</h1>';
            
            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                echo '<br>' .$row['id']. ' | ' .$row['product_name']. ' | ' .$row['description']. ' | ' .$row['price']. ' | ' .$row['created_at'];
            }
        }else{
            echo '<p>' .mysqli_error($link) . '</p>';
        }
    }

    $query = 'INSERT INTO products (product_name, price) VALUES ("Pen", 2)';
    $result = mysqli_query($link, $query);

    if ($result) {
        show_records($link);
    }
    else{
        echo '<p>' .mysqli_erorr($link).'</p>';
    }
    mysqli_close($link);
    ?>