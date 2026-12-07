
<?php
    include '__show_records.php';

    $query = 'UPDATE products SET price = 6 WHERE product_name = "Pen"';
    $result = mysqli_query($link, $query);

    if (mysqli_affected_rows($link)>=1){
        echo '<hr>'.mysqli_affected_rows($link). ' Record(s) Updated...';
        show_records($link);
    }else{
        echo '<p>' .mysqli_error($link). '</p>';
    }
    mysqli_close($link);
    ?>