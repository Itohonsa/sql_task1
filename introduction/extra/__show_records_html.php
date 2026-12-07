<?php
    require_once "../config_test.php";
    $query = 'SELECT * FROM products';
    $result = mysqli_query($link, $query);
    $num = mysqli_num_rows($result);
    function show_records ($link){}

?>
    <h1> Records in Products Table </h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Product name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Creation time</th>
        </tr>
    <?php while ($row = mysqli_fetch_array($result, MYSQLI_ASSOC)): ?>
        <tr>
            <td><?=$row['id']; ?> </td>
            <td><?=$row['product_name']; ?> </td>
            <td><?=$row['description']; ?> </td>
            <td><?=$row['price']; ?> </td>
            <td><?=$row['created_at']; ?> </td>
        </tr>
    <?php endwhile;?>
