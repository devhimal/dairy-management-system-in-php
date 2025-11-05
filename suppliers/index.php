<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';
?>
<div class="page_container">
    <div class="container" style="width: 90%; margin: auto;">
        <h1 style="padding-bottom: 20px !important;">Suppliers</h1>
        <?php
        if (isset($_GET['delete'], $_GET['id'])) {
            $id = (int) $_GET['id'];
            $stmt = $conn->prepare("DELETE FROM `supplier` WHERE `supplier_id` = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            echo ($stmt->affected_rows) ? "You have successfully deleted the supplier.<br /> " : "<br /> ";
            $stmt->close();
        }
        ?>
        <!-- <a class="btn btn-large btn-primary" href="add.php" style="padding: 20px; margin: 10px 0px;"><i class="icon-plus icon-white"></i>Add Supplier</a><br /><br /> -->
        <table class="table table-hover table-striped table-condensed table-bordered" style="padding: 10px;">
            <thead class="">
                <tr>
                    <th style="padding: 10px;">Supplier ID</th>
                    <th style="padding: 10px;">Product ID</th>
                    <th style="padding: 10px;">Product Name</th>
                    <th style="padding: 10px;">Supplier Name</th>
                    <th style="padding: 10px;">Phone</th>
                    <th style="padding: 10px;">Cost</th>
                    <th style="padding: 10px;">Supply Date</th>

                    <th style="text-align: center; padding: 10px; background-color:blue; color:white; font:bold;">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody>
                <?php
                $qry = mysqli_query($conn, "SELECT * FROM `supplier`") or die("Unable to fetch records" . mysqli_error($conn));
                while ($row = mysqli_fetch_assoc($qry)) {
                    echo '<tr>';
                    echo '<td style="padding: 10px;">' . $row['supplier_id'] . '</td>';
                    echo '<td style="padding: 10px;">' . $row['product_id'] . '</td>';
                    echo '<td style="padding: 10px;">' . $row['product'] . '</td>';
                    echo '<td style="padding: 10px;">' . $row['supplier_name'] . '</td>'; // Changed to 'name' for supplier_name
                    echo '<td style="padding: 10px;">' . $row['phone'] . '</td>';
                    echo '<td style="padding: 10px;">' . $row['cost'] . '</td>';
                    echo '<td style="padding: 10px;">' . $row['supply_date'] . '</td>';

                    echo '<td style="text-align: center; padding: 10px;">
                        <a href="' . PAGE_URL . 'Dairy/suppliers/edit.php?edit=1&id=' . $row['supplier_id'] . '" class="btn btn-primary btn-mini"><i class="icon-edit icon-white"></i>Edit</a> | 
                        <a href="' . PAGE_URL . 'Dairy/suppliers/add_payment.php?product_id=' . $row['product_id'] . '&supplier_id=' . $row['supplier_id'] . '" class="btn btn-primary btn-mini"><i class="icon-edit icon-white"></i>Add Payment</a> | 
                        <a href="' . PAGE_URL . 'Dairy/suppliers/?delete=1&id=' . $row['supplier_id'] . '" class="btn btn-danger btn-mini"><i class="icon-remove icon-white"></i>Delete</a>
                    </td>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include '../incl/footer.incl.php';
?>