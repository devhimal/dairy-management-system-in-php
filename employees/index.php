<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

// Check for delete request
if (isset($_GET['delete'], $_GET['id'])) {
    $id = (int) $_GET['id'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM `employee` WHERE `e_id` = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    echo (mysqli_affected_rows($conn)) ? "<br /><p style='padding: 0px 70px !important'>You have successfully deleted the employee</p><br />" : "<br />";
}
?>

<div class="page_container">
    <div class="container">
        <a class="btn btn-large btn-primary" href="add.php">
            <i class="icon-plus icon-white"></i>Add Employee
        </a><br /><br />

        <table class='table table-hover table-striped table-condensed table-bordered'>
            <thead>
                <tr>
                    <!-- <th>Id</th> -->
                    <th>Name</th>
                    <th>Email</th>
                    <!-- <th>Password</th> -->
                    <th>Salary</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Fetch all employee records
                $result = mysqli_query($conn, "SELECT * FROM `employee`") or trigger_error(mysqli_error($conn));
                while ($row = mysqli_fetch_assoc($result)) {
                    // Escape data for HTML output
                    $e_name = htmlspecialchars($row['e_name']);
                    $email = htmlspecialchars($row['email']);
                    $salary = htmlspecialchars($row['salary']);
                    $e_id = htmlspecialchars($row['e_id']);

                    echo "<tr>";
                    // echo "<td>" . nl2br($row['id']) . "</td>";
                    echo "<td>" . $e_name . "</td>";
                    echo "<td>" . $email . "</td>";
                    echo "<td>" . $salary . "</td>";
                    echo "<td>
                            <a href='edit.php?id={$e_id}'>Edit</a> | 
                            <a href='?delete=true&id={$e_id}' style='color:red'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<?php
include '../incl/footer.incl.php';
?>