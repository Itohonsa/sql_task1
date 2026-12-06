<?php 
    require_once "../config_test.php";
    $query = 'SHOW TABLES';
    $result = mysqli_query($link, $query);

    if ($result) {
        echo '<h1> Tables stored in database:</h1>';
        while ($row = mysqli_fetch_array($result, MYSQLI_NUM)) {
            echo '<br>' .$row[0];
        }
        mysqli_free_result($result);
    }
    else {
        echo '<p>'.mysqli_error($link).'</p>';
    }
    mysqli_close($link);
    ?>