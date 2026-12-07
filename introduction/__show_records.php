<?php
    require_once "../config_test.php";
    function show_records ($link){
        $query = 'SELECT * FROM products';
        $result = mysqli_query($link, $query);
        $num = mysqli_num_rows($result);

        if ($num > 0){
            echo '<h1> Records in Products Table </h1>';
            echo '<table>';
            echo '<tr>
                <th>ID</th>
                <th>Product name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Creation time</th>
                </tr>';
            while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)){
                echo '<tr>
                        <td>'. $row['id']. '</td>
                        <td>' .$row['product_name']. '</td>
                        <td>' .$row['description']. '</td>
                        <td>' .$row['price']. '</td>
                        <td>' .$row['created_at']. '</td>
                    </tr>';
            }echo '</table>';
            echo "<br>$num Records";
        }else{
            echo '<p>' .mysqli_error($link). '</p>';
        }
    }
?>