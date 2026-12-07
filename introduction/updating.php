<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Updating</title>
</head>
<body>
    <form action="updating.php" method="POST">
        <label for="key">Find product by:</label>
        <select name="key" id="key">
            <option value="price">Price</option>
            <option value="product_name">Product name</option>
        </select>

        <label for="key_value" id="key-value-label">Price to find:</label>
        <input type="number" id="key_value" name="key_value" step="0.01" required>

        <label for="change_value" id="change-value-label">New product name:</label>
        <input type="text" id="change_value" name="change_value" required>
        
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Describe product"></textarea>

        <button type="submit" name="submit" value="submit">Preview values</button>
    </form>

<?php
    if (!empty($_POST['submit'])){
        include '__show_records.php';
        
        $key = $_POST['key'];
        $key_value = $_POST['key_value'];
        $change_value = $_POST['change_value'];
        $description = $_POST['description'] ?? 'Updating...';

        switch ($_POST['key']){
            case 'price': $query = "UPDATE products SET product_name = '$change_value', description = '$description' WHERE price = $key_value";
            case 'product_name': $query = "UPDATE products SET price = $change_value WHERE product_name = '$key_value'";
        }
        $result = mysqli_query($link, $query);
        if (mysqli_affected_rows($link)>=1){
            echo '<hr>'.mysqli_affected_rows($link). ' Record(s) Updated...';
            show_records($link);
        }else{
            echo '<p>' .mysqli_error($link). '</p>';
        }
        mysqli_close($link);
        }
        $_SESSION['recent_op'] = 'Updating';
        header(Location: 'main.php');
        // Most recent operation.
    ?>
    <script>
        const keySelect = document.getElementById('key');
        const keyValue = document.getElementById('key_value');
        const keyValueLabel = document.getElementById('key-value-label');
        const changeValue = document.getElementById('change_value');
        const changeValueLabel = document.getElementById('change-value-label');

        function updateFields() {
            const findingByPrice = keySelect.value === 'price';

            keyValue.type = findingByPrice ? 'number' : 'text';
            keyValue.step = findingByPrice ? '0.01' : '';
            keyValueLabel.textContent = findingByPrice ? 'Price to find:' : 'Product name to find:';

            changeValue.type = findingByPrice ? 'text' : 'number';
            changeValue.step = findingByPrice ? '' : '0.01';
            changeValueLabel.textContent = findingByPrice ? 'New product name:' : 'New price:';
        }

        keySelect.addEventListener('change', updateFields);
        updateFields();
    </script>
</body>
</html>