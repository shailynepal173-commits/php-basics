<?php

$error = [];

$categoryOptions = ["Electronics", "Clothing", "Groceries", "Furniture"];

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    if (isset($_POST['category']) && !empty($_POST['category'])) {
        $category = $_POST['category'];

        if (!in_array($category, $categoryOptions)) {
            $error['category'] = "Invalid category";
        }
    } else {
        $error['category'] = "Please select a category";
    }

    if (isset($_POST['name']) && !empty(trim($_POST['name']))) {
        $name = trim($_POST['name']);

        if (!preg_match('/^[A-Za-z0-9 ]+$/', $name)) {
            $error['name'] = "Name can contain only letters, numbers and spaces";
        }
    } else {
        $error['name'] = "Name is required";
    }

    if (isset($_POST['price']) && $_POST['price'] != "") {
        $price = $_POST['price'];

        if (!is_numeric($price)) {
            $error['price'] = "Price must be a number";
        } elseif ($price < 1 || $price > 1000000) {
            $error['price'] = "Price must be between 1 and 1000000";
        }
    } else {
        $error['price'] = "Price is required";
    }

    if (isset($_POST['status'])) {
        $status = $_POST['status'];

        if ($status != "publish" && $status != "unpublish") {
            $error['status'] = "Invalid status";
        }
    } else {
        $error['status'] = "Please select a status";
    }

    if (isset($_POST['description']) && !empty(trim($_POST['description']))) {
        $description = trim($_POST['description']);

        if (strlen($description) < 10) {
            $error['description'] = "Description must be at least 10 characters";
        } elseif (strlen($description) > 500) {
            $error['description'] = "Description must not exceed 500 characters";
        }
    } else {
        $error['description'] = "Description is required";
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

        $image = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($image, PATHINFO_EXTENSION));

        if (!in_array($ext, ["jpg", "jpeg", "png", "gif"])) {
            $error['image'] = "Only jpg, jpeg, png and gif files are allowed";
        }

    } else {
        $error['image'] = "Please choose an image";
    }

    if (empty($error)) {
        $success = "Product '$name' saved successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Create</title>

    <style>
        body{
            font-family: Arial;
            width:450px;
            margin:40px auto;
        }

        label{
            display:block;
            margin-top:10px;
            font-weight:bold;
        }

        input[type=text],
        input[type=number],
        select,
        textarea{
            width:100%;
            padding:6px;
        }

        .error{
            color:red;
            font-size:14px;
        }

        .success{
            color:green;
            font-weight:bold;
        }

        .buttons{
            margin-top:15px;
        }
    </style>

</head>
<body>

<h2>Product Create</h2>

<?php
if(isset($success)){
    echo "<p class='success'>$success</p>";
}
?>

<form method="post" enctype="multipart/form-data">

    <label>Category</label>

    <select name="category">
        <option value="">--Select Category--</option>

        <?php
        foreach($categoryOptions as $option){
        ?>

        <option value="<?php echo $option; ?>"
        <?php
        if(isset($category) && $category==$option){
            echo "selected";
        }
        ?>>
        <?php echo $option; ?>
        </option>

        <?php
        }
        ?>

    </select>

    <?php
    if(isset($error['category'])){
        echo "<div class='error'>".$error['category']."</div>";
    }
    ?>

    <label>Name</label>

    <input type="text" name="name" value="<?php if(isset($name)) echo $name; ?>">

    <?php
    if(isset($error['name'])){
        echo "<div class='error'>".$error['name']."</div>";
    }
    ?>

    <label>Price</label>

    <input type="number" name="price" value="<?php if(isset($price)) echo $price; ?>">

    <?php
    if(isset($error['price'])){
        echo "<div class='error'>".$error['price']."</div>";
    }
    ?>

    <label>Status</label>

    <input type="radio" name="status" value="publish"
    <?php
    if(isset($status) && $status=="publish"){
        echo "checked";
    }
    ?>> Publish

    <input type="radio" name="status" value="unpublish"
    <?php
    if(isset($status) && $status=="unpublish"){
        echo "checked";
    }
    ?>> Unpublish

    <?php
    if(isset($error['status'])){
        echo "<div class='error'>".$error['status']."</div>";
    }
    ?>

    <label>Description</label>

    <textarea name="description" rows="4"><?php if(isset($description)) echo $description; ?></textarea>

    <?php
    if(isset($error['description'])){
        echo "<div class='error'>".$error['description']."</div>";
    }
    ?>

    <label>Image</label>

    <input type="file" name="image">

    <?php
    if(isset($error['image'])){
        echo "<div class='error'>".$error['image']."</div>";
    }
    ?>

    <div class="buttons">
        <input type="submit" value="Save">
        <input type="reset" value="Reset">
    </div>

</form>

</body>
</html>