<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';
include 'validate.php';

?>
<div class="page_container">
    <div class="container" style="width: 90%; margin: auto;">
        <h1>Edit products</h1>
        <?php
        $Id = (int) $_GET['id'];
        if (isset($_POST['product_id'])) {
            $validation = validate_products($_POST['product_id'], $_POST['name'], $_POST['manufacture_date'], $_POST['expiry_date'], $_POST['rate'], $_POST['weight'], $conn);
            if ($validation['valid'] == true) {
                // Use prepared statement to prevent SQL injection
                $sql = "UPDATE products SET product_id=?, name=?, manufacture_date=?, expiry_date=?, rate=?, weight=? WHERE product_id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'issssii', $_POST['product_id'], $_POST['name'], $_POST['manufacture_date'], $_POST['expiry_date'], $_POST['rate'], $_POST['weight'], $Id);
                mysqli_stmt_execute($stmt);

                if (mysqli_stmt_affected_rows($stmt) > 0) {
                    echo "Product saved successfully.<br />";
                } else {
                    echo "Nothing changed. <br />";
                }
            } else {
                echo $validation['nulls'];
            }
        }

        // Fetch the product details for editing
        $product_to_edit = mysqli_query($conn, "SELECT * FROM products WHERE product_id = $Id");
        $row = mysqli_fetch_array($product_to_edit);
        ?>
        <a href='index.php' class='btn btn-primary' style="margin: 20px 0px;">Back To Listing</a>
        <form action='' method='POST' class="form-horizontal">
            <div class="control-group">
                <label class="control-label" for="product_id">Product Id</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="CCF****" name='product_id'
                        value="<?= htmlspecialchars($row['product_id']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="name">Name of products:</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Name.." name='name'
                        value="<?= htmlspecialchars($row['name']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="manufacture_date">Manufacturer Date</label>
                <div class="controls">
                    <input class="input-xlarge" type="date" placeholder="Area-X.." name='manufacture_date'
                        value="<?= htmlspecialchars($row['manufacture_date']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="manufacture_date">Expiry Date</label>
                <div class="controls">
                    <input class="input-xlarge" type="date" placeholder="Area-X.." name='expiry_date'
                        value="<?= htmlspecialchars($row['expiry_date']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="rate">Products's rate</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Rate.." name='rate'
                        value="<?= htmlspecialchars($row['rate']) ?>" />
                </div>
            </div>
            <div class="control-group">
                <label class="control-label" for="weight">Weight</label>
                <div class="controls">
                    <input class="input-xlarge" type="text" placeholder="Weight.." name='weight'
                        value="<?= htmlspecialchars($row['weight']) ?>" />
                </div>
            </div>

            <div class="control-group">
                <div class="controls">
                    <input type='submit' value='Save' class="btn btn-success btn-large" />
                    <input type='hidden' value='1' name='submitted' />
                </div>
            </div>
        </form>
    </div>
</div>
<?php
include '../incl/footer.incl.php';
?>