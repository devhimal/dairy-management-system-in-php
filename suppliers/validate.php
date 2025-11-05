<?php
function validate_suppliers($supplier_id, $product_id, $product, $supplier_name, $phone, $cost, $supply_date, $conn)
{
    $errors = array('valid' => true, 'nulls' => '', 'id' => '', 'no' => '');
    $has_errors = false;

    // Check for empty fields
    if (
        empty($supplier_id) || empty($product_id) || empty($product) || empty($supplier_name) || empty($phone) ||
        empty($cost) || empty($supply_date)
    ) {
        $errors['nulls'] = '<span class="error badge badge-warning">All fields are required</span>';
        $has_errors = true;
    }

    // Check if the supplier_id exists if this is an update (i.e., not a new record)
    if (!empty($supplier_id)) {
        $stmt = $conn->prepare("SELECT * FROM supplier WHERE supplier_id = ?");
        $stmt->bind_param("s", $supplier_id);
        $stmt->execute();
        $supplier_result = $stmt->get_result();
        if ($supplier_result->num_rows == 0) {
            $errors['id'] = "<span class='error badge badge-warning'>Supplier with ID $supplier_id does not exist</span>";
            $has_errors = true;
        } else {
            $errors['id'] = '';
        }
        $stmt->close();
    }
    if (!preg_match('/^\d{3}-\d{3}-\d{4}$/', $phone)) {
        $validation['valid'] = false;
        $validation['phone'] = 'Invalid phone number format. Use 123-456-7890.';
    }

    $errors['valid'] = !$has_errors;
    return $errors;
}
