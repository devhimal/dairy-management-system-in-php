<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

if (isset($_POST['submit'])) {
    $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
    $supplier_name = mysqli_real_escape_string($conn, $_POST['supplier_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $cost = mysqli_real_escape_string($conn, $_POST['cost']);
    $supply_date = mysqli_real_escape_string($conn, $_POST['supply_date']);

    // Retrieve the product name based on the product_id
    $product_query = "SELECT name FROM products WHERE product_id = '$product_id'";
    $product_result = mysqli_query($conn, $product_query);

    if (!$product_result) {
        die("Unable to fetch product: " . mysqli_error($conn));
    }

    $product_row = mysqli_fetch_assoc($product_result);

    if ($product_row) {
        $product_name = mysqli_real_escape_string($conn, $product_row['name']);
    } else {
        die("Product not found.");
    }

    // Insert into supplier table
    $query = "INSERT INTO supplier (product_id, product, supplier_name, phone, cost, supply_date) 
              VALUES ('$product_id', '$product_name', '$supplier_name', '$phone', '$cost', '$supply_date')";
    if (mysqli_query($conn, $query)) {
        echo "Supplier added successfully!";
        header("Location: " . PAGE_URL . "Dairy/suppliers/index.php");
        exit();
    } else {
        die("Error: " . mysqli_error($conn));
    }
}

if (isset($_GET['product_id'])) {
    $product_id = (int)$_GET['product_id'];
    $qry = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$product_id'") or die("Unable to fetch record: " . mysqli_error($conn));
    $product = mysqli_fetch_array($qry);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Supplier</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <div class="page_container">
        <div class="container">
            <h1 style="padding: 10px;">Add Supplier for Product ID:
                <?php echo htmlspecialchars($product['product_id']); ?></h1>
            <a href='index.php' class='btn btn-primary' style="margin: 10px 0px !important;">Back To Products</a>
            <form action="" method="POST" class="form-horizontal">
                <div class="control-group">
                    <label class="control-label" for="product_id">Product ID:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="product_id"
                            value="<?php echo htmlspecialchars($product['product_id']); ?>" disabled>
                        <input type="hidden" name="product_id"
                            value="<?php echo htmlspecialchars($product['product_id']); ?>">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="product_name">Product Name:</label>
                    <div class="controls">
                        <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>"
                            disabled>
                        <input type="hidden" name="name" value="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="supplier_name">Supplier Name:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="supplier_name" placeholder="Supplier Name"
                            required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="phone">Phone:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="tel" name="phone" placeholder="Phone Number" pattern="\d{3}-\d{3}-\d{4}" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="cost">Cost:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="cost"
                            value="<?php echo htmlspecialchars($product['weight'] * $product['rate']); ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="supply_date">Supply Date:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="date" name="supply_date" required>
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <input type="submit" name="submit" value="Add Supplier" class="btn btn-primary btn-large">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php
    include '../incl/footer.incl.php';
    ?>
</body>

</html>