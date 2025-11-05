<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';
include 'validate.php'; // Assuming this file contains validation functions

?>
<div class="page_container">
    <div class="container" style="width: 90%; margin: auto;">
        <h1>Edit Supplier</h1>
        <?php
        $Id = (int)$_GET['id'];

        if (isset($_POST['submit'])) {
            // Validation
            $validation = validate_suppliers($_POST['supplier_id'], $_POST['product_id'], $_POST['product'], $_POST['supplier_name'], $_POST['phone'], $_POST['cost'], $_POST['supply_date'], $conn);
            if ($validation['valid']) {
                // Use prepared statement to prevent SQL injection
                $sql = "UPDATE supplier SET supplier_id=?, product_id=?, product=?, supplier_name=?, phone=?, cost=?, supply_date=? WHERE supplier_id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'iisssssi', $_POST['supplier_id'], $_POST['product_id'], $_POST['product'], $_POST['supplier_name'], $_POST['phone'], $_POST['cost'], $_POST['supply_date'], $Id);
                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo "Supplier updated successfully.<br />";
                } else {
                    echo "Nothing changed.<br />";
                }
            } else {
                echo $validation['nulls'] . $validation['id'] . $validation['no'];
            }
        }

        // Fetch the supplier details for editing
        $stmt = $conn->prepare("SELECT * FROM supplier WHERE supplier_id = ?");
        $stmt->bind_param("i", $Id);
        $stmt->execute();
        $supplier_result = $stmt->get_result();
        if (!$supplier_result) {
            die("Unable to fetch record: " . mysqli_error($conn));
        }
        $row = $supplier_result->fetch_assoc();
        $stmt->close();
        ?>
        <a href='index.php' class='btn btn-primary' style="margin: 20px 0px;">Back To Listing</a>
        <form action='' method='POST' class="form-horizontal">
            <div class="control-group">
                <label class="control-label" for="supplier_id">Supplier ID:</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" name='supplier_id'
                        value="<?= htmlspecialchars($row['supplier_id']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="product_id">Product ID</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" name='product_id'
                        value="<?= htmlspecialchars($row['product_id']) ?>" readonly />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="product">Product Name</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" name='product'
                        value="<?= htmlspecialchars($row['product']) ?>" readonly />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="supplier_name">Supplier Name</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" name='supplier_name'
                        value="<?= htmlspecialchars($row['supplier_name']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="phone">Phone</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" name='phone'
                        value="<?= htmlspecialchars($row['phone']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="cost">Cost</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" name='cost' value="<?= htmlspecialchars($row['cost']) ?>"
                        readonly />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="supply_date">Supply Date</label>
                <div class="controls">
                    <input class="input-xlarge" type="date" name='supply_date'
                        value="<?= htmlspecialchars($row['supply_date']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <div class="controls">
                    <input type='submit' name='submit' value='Save' class="btn btn-success btn-large" />
                    <input type='hidden' value='1' name='submitted' />
                </div>
            </div>
        </form>
    </div>
</div>
<?php
include '../incl/footer.incl.php';
?>