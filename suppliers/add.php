<?php
include '../incl/header.incl.php';
include "../incl/conn.incl.php"; // include the connection settings
include 'validate.php';

?>
<div class="page_container">
    <div class="container" style="width: 90%; margin: auto;">
        <h1 style="padding: 10px;">Add Suppliers</h1>
        <?php
        // Initialize validation array
        $validation = array('valid' => true, 'nulls' => '', 'id' => '', 'name' => '');

        // Check if form is submitted
        if (isset($_POST['submitted'])) {
            // Validate form input
            $validation = validate_suppliers($_POST['supplier_id'], $_POST['product_id'], $_POST['supplier_name'], $_POST['phone'], $_POST['product'], $_POST['cost'], $_POST['supply_date'], $conn);

            if ($validation['valid']) {
                // Sanitize input for SQL query (if needed)
                $supplier_id = mysqli_real_escape_string($conn, $_POST['supplier_id']);
                $product_id = mysqli_real_escape_string($conn, $_POST['product_id']);
                $supplier_name = mysqli_real_escape_string($conn, $_POST['supplier_name']);
                $phone = mysqli_real_escape_string($conn, $_POST['phone']);
                $product = mysqli_real_escape_string($conn, $_POST['product']);
                $cost = mysqli_real_escape_string($conn, $_POST['cost']);
                $supply_date = mysqli_real_escape_string($conn, $_POST['supply_date']);

                // Prepare SQL query to insert supplier details
                $sql = "INSERT INTO `supplier` (`supplier_id`, `product_id`, `supplier_name`, `phone`, `product`, `cost`, `supply_date`)
                    VALUES ('$supplier_id', '$product_id', '$supplier_name', '$phone', '$product', '$cost', '$supply_date')";

                // Execute SQL query
                if (mysqli_query($conn, $sql)) {
                    echo "You successfully added the supplier.<br />";
                } else {
                    echo "Error: " . mysqli_error($conn) . "<br />";
                }
            } else {
                echo $validation['nulls']; // Display validation errors
            }
        }
        ?>
        <a href='index.php' class='btn btn-primary'>Back To Supplier</a>
        <form action='' method='post' class="form-horizontal">
            <div class="control-group">
                <label class="control-label" for="supplier_id">Supplier ID:</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Supplier ID" name='supplier_id' value='<?php echo isset($_POST['supplier_id']) ? htmlspecialchars($_POST['supplier_id']) : '' ?>' />
                    <?php echo $validation['id'] ?>
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="product_id">Product ID:</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Product ID" name='product_id' value='<?php echo isset($_POST['product_id']) ? htmlspecialchars($_POST['product_id']) : '' ?>' />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="supplier_name">Supplier's Name:</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Supplier Name" name='supplier_name' value='<?php echo isset($_POST['supplier_name']) ? htmlspecialchars($_POST['supplier_name']) : '' ?>' />
                    <?php echo $validation['name'] ?>
                </div>
            </div>
            < class="control-group">
                <label class="control-label" for="phone">Phone:</label>
                <div class="controls">
                <input class="input-xlarge" type="text" placeholder="phone" name='phone' value='<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '' ?>' />
                    <?php echo $validation['name'] ?>
    </div><div></div>
            <div class="control-group">
                <label class="control-label" for="product">Product:</label>
                <select class="controls" style="padding:10px !important;width:80% !important;" name="product">
                    <option value='producta' <?php echo (isset($_POST['product']) && $_POST['product'] == 'producta') ? 'selected' : ''; ?>>
                        Product A</option>
                    <option value='productb' <?php echo (isset($_POST['product']) && $_POST['product'] == 'productb') ? 'selected' : ''; ?>>
                        Product B</option>
                    <option value='productc' <?php echo (isset($_POST['product']) && $_POST['product'] == 'productc') ? 'selected' : ''; ?>>
                        Product C</option>
                    <option value='productd' <?php echo (isset($_POST['product']) && $_POST['product'] == 'productd') ? 'selected' : ''; ?>>
                        Product D</option>
                    <option value='producte' <?php echo (isset($_POST['product']) && $_POST['product'] == 'producte') ? 'selected' : ''; ?>>
                        Product E</option>
                </select>
            </div>
            <div class="control-group">
                <label class="control-label" for="cost">Cost:</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Cost" name='cost' value='<?php echo isset($_POST['cost']) ? htmlspecialchars($_POST['cost']) : '' ?>' />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="supply_date">Supply Date:</label>
                <div class="controls">
                    <input class="input-xlarge" type="date" placeholder="Supply Date" name='supply_date' value='<?php echo isset($_POST['supply_date']) ? htmlspecialchars($_POST['supply_date']) : '' ?>' />
                </div>
            </div>
            <div class="control-group">
                <div class="controls">
                    <input type='hidden' value='1' name='submitted' />
                    <input type='submit' value='Add Supplier' class="btn btn-success btn-large" />
                </div>
            </div>
        </form>
    </div>
</div>

<?php
include '../incl/footer.incl.php';
?>