<?php
include '../incl/header.incl.php';
include '../incl/conn.incl.php';

if (isset($_GET['id'])) {
    $e_id = $_GET['id'];
    if (isset($_POST['submitted'])) {
        foreach ($_POST as $key => $value) {
            $_POST[$key] = mysqli_real_escape_string($conn, $value);
        }
        $sql = "UPDATE `employee` SET `e_name` = '{$_POST['e_name']}', `email` = '{$_POST['email']}', `salary` = '{$_POST['salary']}' WHERE `e_id` = '$e_id'";
        mysqli_query($conn, $sql) or die(mysqli_error($conn));
        echo (mysqli_affected_rows($conn)) ? "Changes Saved.<br />" : "<br />";
        echo "<a href='index.php'>Back To Employee</a>";
    }
    $result = mysqli_query($conn, "SELECT * FROM `employee` WHERE `e_id` ='$e_id'");
    $row = mysqli_fetch_array($result);
?>
    <div class="page_container">
        <div style="width:90%;">
            <?php include 'form.php'; ?>
        </div>
    </div>

<?php
}
?>