<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Form</title>
    <style>
    body {
        background-color: #f4f4f4;
        margin: 0;
        padding: 0;
    }

    .form-container {
        max-width: 80%;
        margin: 0 auto;
        padding: 20px !important;
        border-radius: 8px;
    }

    h1 {
        text-align: center;
        color: #333;
    }

    form {
        display: flex;
        flex-direction: column;
    }

    div {
        margin-bottom: 15px !important;
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 10px !important;
        color: #555;
    }

    input[type="text"],
    input[type="email"] {
        width: 100%;
        padding: 10px !important;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        border: none;
        padding: 10px 20px !important;
        text-align: center;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        margin: 4px 2px !important;
        cursor: pointer;
        border-radius: 4px;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }
    </style>
</head>

<body>
    <div class="form-container">
        <h1>Edit Employee</h1>
        <form action="" method="post">
            <input type="hidden" name="submitted" value="1">
            <div>
                <label for="e_name">Name:</label>
                <input type="text" name="e_name" value="<?php echo htmlspecialchars($row['e_name']); ?>">
            </div>
            <div>
                <label for="email">Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>">
            </div>
            <div>
                <label for="salary">Salary:</label>
                <input type="text" name="salary" value="<?php echo htmlspecialchars($row['salary']); ?>">
            </div>
            <div>
                <input type="submit" value="Save Changes">
            </div>
        </form>
    </div>
</body>

</html>