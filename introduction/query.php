<?php

    require_once("db.php");
    $query = "SHOW TABLES";
    $result = mysqli_query($link, $query);
    if ($result) {
        echo '<h2>Query Successful!</h2>';
        while($row = mysqli_fetch_array($result)){
            echo '<br><details>';
            echo'<summary>'.$row[0].'</summary>';
            echo'</details>';
        }
    } else {
        echo '<h2>Query Failed!</h2>';
    }