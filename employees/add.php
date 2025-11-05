<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

$id = '';

if (isset($_POST['submitted'])) {
    // Sanitize and escape input data
    $name = mysqli_real_escape_string($conn, $_POST['e_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $salary = floatval($_POST['salary']); // Assuming salary is numeric

    // Insert into database using prepared statement
    $sql = "INSERT INTO `employee` (`e_name`, `email`, `salary`) VALUES (?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssd', $name, $email, $salary); // 's' for string and 'd' for double (float) data type
    $result = mysqli_stmt_execute($stmt);

    if ($result) {
        $id = mysqli_insert_id($conn);
        echo '<div style="margin-left: 60px; padding: 20px 10px;">';
        echo "You have successfully added the employee data.<br />";
        echo "<a href='index.php'>Back To Employees</a>";
        echo '</div>';
    } else {
        echo '<div style="margin-left: 20px;">';
        echo "Error: " . mysqli_error($conn);
        echo '</div>';
    }
}

if (!empty($id)) {
    $query = "SELECT * FROM `employee` WHERE `e_id` = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_array($result);
} else {
    $row = ['e_name' => '', 'email' => '', 'salary' => ''];
}
?>

<style>
    .container {
        width: 90%;
        margin: auto;
    }
</style>

<div class="page_container">
    <div class="container">
        <a href='index.php' class='btn btn-primary'>Back To Employees</a>
        <div style="margin: 10px;">
            <form action='' method='POST'>
                <div class="control-group">
                    <label class="control-label" for="e_name">Name:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name='e_name' value='<?= htmlspecialchars($row['e_name']) ?>' />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="email">E-Mail:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="email" name='email' value='<?= htmlspecialchars($row['email']) ?>' />
                    </div>
                </div>
                <div class="control-group">
                    <label class="control-label" for="salary">Salary:</label>
                    <div class="controls">
                        <input class="input-xlarge" type="text" name='salary' value='<?= htmlspecialchars($row['salary']) ?>' />
                    </div>
                </div>
                <div class="control-group">
                    <input class="btn btn-large btn-success" type='submit' value='Save' />
                    <input type='hidden' value='1' name='submitted' />
                </div>
            </form>
        </div>
    </div>
</div>

<?php
include '../incl/footer.incl.php';
?>