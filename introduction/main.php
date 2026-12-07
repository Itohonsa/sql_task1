<!DOCTYPE HTML>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Home</title>
    </head>
    <body>
        <?php
            include '__show_records.php';
            show_records($link);
            $recent_op = $_SESSION['recent_op'] ?? 'Nil';
            echo "<h1>$recent_op</h1>";
        ?>
        <main>
            <h3>Last <?php echo"$recent_op";?></h3>
            <nav style="display: flex; justify-content: space-between; width: 40%;">
                <a href="applying.php" class="btn ">Add/Apply</a>
                <a href="updating.php" class="btn ">Change/Update</a>
                <a href="#" class="btn">Delete</a>
                <a href="wipe_out.php" class="btn">Wipe out</a>
            </nav>  
        </main>
    </body>
</html>