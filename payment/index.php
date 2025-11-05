<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments</title>
    <link rel="stylesheet" href="../css/styles.css">
</head>

<body>
    <div class="page_container">
        <div class="container">
            <h1>Payments</h1>
            <?php
            // Handle deletion
            if (isset($_GET['delete'], $_GET['id'])) {
                $payment_id = (int) $_GET['id'];
                $stmt = $conn->prepare("DELETE FROM `payments` WHERE `payment_id` = ?");
                $stmt->bind_param("i", $payment_id);
                $stmt->execute();
                echo ($stmt->affected_rows) ? "You have successfully deleted the payment.<br /> " : "<br /> ";
                $stmt->close();
            }
            ?>

            <table class="table table-hover table-striped table-condensed table-bordered">
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Product ID</th>
                        <th>Supplier ID</th>
                        <th>Supplier</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Check By</th>
                        <th>Remarks</th>
                        <th>Bill</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $qry = mysqli_query($conn, "SELECT * FROM payment") or die("Unable to fetch records" . mysqli_error($conn));
                    while ($row = mysqli_fetch_array($qry)) {
                        foreach ($row as $key => $value) {
                            $row[$key] = stripslashes($value);
                        }
                        echo '<tr>';
                        echo '<td>' . $row['payment_id'] . '</td>';
                        echo '<td>' . $row['product_id'] . '</td>';
                        echo '<td>' . $row['supplier_id'] . '</td>';
                        echo '<td>' . $row['supplier'] . '</td>';
                        echo '<td>' . $row['amount'] . '</td>';
                        echo '<td>' . $row['date'] . '</td>';
                        echo '<td>' . $row['check_by'] . '</td>';
                        echo '<td>' . $row['remarks'] . '</td>';
                        echo '<td>' . $row['bill'] . '</td>';
                        echo '</tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
<?php
include '../incl/footer.incl.php';
?>