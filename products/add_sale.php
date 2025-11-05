<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $name = $_POST['name'];
    $weight = $_POST['weight'];
    $supplier = $_POST['supplier'];
    $cost = $_POST['cost'];
    $date = $_POST['date'];
    $status = $_POST['status'];
    $remarks = $_POST['remarks'];

    $query = "INSERT INTO sales (product_id, name, weight, supplier, cost, date, status, remarks) VALUES ('$product_id', '$name', '$weight', '$supplier', '$cost', '$date', '$status', '$remarks')";
    mysqli_query($conn, $query) or die("Error: " . mysqli_error($conn));

    echo "Sale added successfully!";
    header("Location: " . PAGE_URL . "Dairy/products/index.php");
    exit();
}

if (isset($_GET['product_id'])) {
    $product_id = (int) $_GET['product_id'];
    $qry = mysqli_query($conn, "SELECT * FROM products WHERE product_id = '$product_id'") or die("Unable to fetch record" . mysqli_error($conn));
    $product = mysqli_fetch_array($qry);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Sale</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <div class="page_container">
        <div class="container">
            <h1 style="padding: 10px;">Add Sale for Product ID: <?php echo htmlspecialchars($product['product_id']); ?>
            </h1>
            <a href='index.php' class='btn btn-primary' style="margin: 10px 0px !important;">Back To Products</a>
            <form action="" method="POST" class="form-horizontal">
                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product['product_id']); ?>">

                <div class="control-group">
                    <label class="control-label" for="name">Name:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="weight">Weight:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="weight" value="<?php echo htmlspecialchars($product['weight']); ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="supplier">Supplier:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="supplier" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="cost">Cost:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="cost" value="<?php echo htmlspecialchars($product['weight'] * $product['rate']); ?>" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="date">Date:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="date" name="date" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="status">Status:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="status" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="remarks">Remarks:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="remarks" />
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <input type="submit" name="submit" value="Add Sale" class="btn btn-primary btn-large">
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