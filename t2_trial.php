<!doctype html>
<html>
<head>
    <title>Php x SQL</title>
</head>
<body><main>
    <form method="POST">
        <input type="text" id = "product_name" name="product_name" placeholder="Product Name" required>
        <textarea name="product_description"></textarea>
        <input type="number" id="product_price" name="product_price" placeholder="Product Price" required>
</form>
<?php

    if (!empty($_POST['product_name'])){
        $product_name = $_POST['product_name'];
    }else{
        $product_name = NULL;
    }
    if (!empty($_POST['product_description'])){
        $product_description = $_POST['product_description'];
    }else{
        $product_description = NULL;
    }
    if (!empty($_POST['product_price'])){
        $product_price = $_POST['product_price'];
    }else{
        $product_price = NULL;
    }

    $q1 = 'SHOW TABLES';
    $q2 = "INSERT INTO products(product_name, description, price) VALUES ($product_name,$product_description, $product_price)";

    function sql_use($query) {
        require("C:/xampp\config.php");
        $r = mysqli_query($link, $query);
        if ($r){
            echo '<h2>Query Successful!</h2>';
            $showsql = 'SELECT * FROM products';
            $sqlresult = mysqli_query($link, $showsql);
            if ($sqlresult) {
                echo '<h4>Show query Successful!</h4>';
                while($row = mysqli_fetch_array($sqlresult)){
                    echo '<br><details>';
                    echo'<summary>'.$row['id'].' | '.$row['product_name'].' @ '.$row['price'].'</summary>';
                    echo'<p>'.$row['description'].'</p>';
                    echo'<p>'.$row['created_at'].'</p>';
                    echo'</details>';
                    }
                }else{echo '<p>'.mysqli_error($link).'</p>';};
            }else{echo '<p>'.mysqli_error($link).'</p>';};
        // mysqli_close($link);
        }

// sql_use($q1);
sql_use($q2);?>
</main></body></html>