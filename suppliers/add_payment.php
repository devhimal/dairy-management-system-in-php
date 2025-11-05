<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

// Handle form submission
if (isset($_POST['submit'])) {
    $product_id = $_POST['product_id'];
    $supplier_id = $_POST['supplier_id'];
    $supplier = $_POST['supplier'];
    $amount = $_POST['amount'];
    $date = $_POST['date'];
    $check_by = $_POST['check_by'];
    $remarks = $_POST['remarks'];
    $bill = $_POST['bill'];

    // Fetch cost from the supplier table
    $stmt = $conn->prepare("SELECT cost FROM supplier WHERE product_id = ? AND supplier_id = ?");
    $stmt->bind_param("ss", $product_id, $supplier_id);
    $stmt->execute();
    $supplier_result = $stmt->get_result();


    if (!$supplier_result) {
        die("Unable to fetch cost: " . mysqli_error($conn));
    }

    $supplier_row = $supplier_result->fetch_assoc();

    if ($supplier_row) {
        $cost = $supplier_row['cost'];
    } else {
        die("Supplier or Product not found.");
    }
    $stmt->close();

    // Insert into the payment table
    $stmt = $conn->prepare("INSERT INTO payment (product_id, supplier_id, supplier, amount, date, check_by, remarks, bill) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $product_id, $supplier_id, $supplier, $amount, $date, $check_by, $remarks, $bill);
    
    if ($stmt->execute()) {
        echo "Payment recorded successfully!";
        header("Location: " . PAGE_URL . "Dairy/payment/index.php");
        exit();
    } else {
        die("Error: " . $stmt->error);
    }
    $stmt->close();
}

// Fetch supplier data if 'product_id' and 'supplier_id' are set
$supplier = [];
if (isset($_GET['product_id']) && isset($_GET['supplier_id'])) {
    $product_id = mysqli_real_escape_string($conn, $_GET['product_id']);
    $supplier_id = mysqli_real_escape_string($conn, $_GET['supplier_id']);
    $qry = mysqli_query($conn, "SELECT * FROM supplier WHERE product_id = '$product_id' AND supplier_id = '$supplier_id'") or die("Unable to fetch record: " . mysqli_error($conn));
    $supplier = mysqli_fetch_assoc($qry);
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Payment</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <div class="page_container">
        <div class="container">
            <h1 style="padding: 10px;">Add Payment for Supplier ID:
                <?php echo htmlspecialchars($supplier['supplier_id']); ?></h1>
            <a href='index.php' class='btn btn-primary' style="margin: 10px 0px !important;">Back To Payments</a>
            <form action="" method="POST" class="form-horizontal">
                <div class="control-group">
                    <label class="control-label" for="product_id">Product ID:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="product_id" value="<?php echo htmlspecialchars($supplier['product_id']); ?>" readonly>
                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($supplier['product_id']); ?>">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="supplier_id">Supplier ID:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="supplier_id" value="<?php echo htmlspecialchars($supplier['supplier_id']); ?>" readonly>
                        <input type="hidden" name="supplier_id" value="<?php echo htmlspecialchars($supplier['supplier_id']); ?>">
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="supplier">Supplier Name:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="suppler" value="<?php echo htmlspecialchars($supplier['supplier_name']); ?>" readonly>
                        <input type="hidden" name="supplier" value="<?php echo htmlspecialchars($supplier['supplier_name']); ?>">
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="amount">Paid Amount for Supplier:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="amount" placeholder="Paid Amount" required>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="date">Date:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="date" name="date" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="check_by">Check By:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name="check_by" required>
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="remarks">Remarks:</label>
                    <div class="controls">
                        <textarea class="input-xlarge" name="remarks" required></textarea>
                    </div>
                </div>

                <div class="control-group">
                    <label class="control-label" for="bill">Total Bill:</label>
                    <div class="controls">
                        <input type="text" name="bill" value="<?php echo htmlspecialchars($supplier['cost']); ?>" readonly>
                        <input type="hidden" name="bill" value="<?php echo htmlspecialchars($supplier['cost']); ?>">
                    </div>
                </div>

                <div class="control-group">
                    <div class="controls">
                        <input type="submit" name="submit" value="Submit Payment" class="btn btn-success btn-large">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php include '../incl/footer.incl.php'; ?>
</body>

</html>