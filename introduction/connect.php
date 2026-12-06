<?php
require_once "../config_test.php";
$query = 'SHOW TABLES';
$result = mysqli_query($link, $query)
if ($result) {
    echo'<h2>Query Successful</h2>';
}else{
    echo '<p>'.mysqli_error($link).'</p>';
};
mysqli_close($link);
?>