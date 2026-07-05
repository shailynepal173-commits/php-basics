<?php

$error = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['name']) && !empty(trim($_POST['name']))) {
        $name = trim($_POST['name']);

        if (!preg_match('/^[A-Za-z ]+$/', $name)) {
            $error['name'] = "Name can contain only letters and spaces";
        }
    } else {
        $error['name'] = "Name is required";
    }

    if (isset($_POST['rank']) && $_POST['rank'] != "") {
        $rank = $_POST['rank'];

        if (!is_numeric($rank)) {
            $error['rank'] = "Rank must be a number";
        } elseif ($rank < 1 || $rank > 100) {
            $error['rank'] = "Rank must be between 1 and 100";
        }
    } else {
        $error['rank'] = "Rank is required";
    }

    if (isset($_POST['status'])) {
        $status = $_POST['status'];

        if ($status != "publish" && $status != "unpublish") {
            $error['status'] = "Invalid status";
        }
    } else {
        $error['status'] = "Please select a status";
    }

    if (empty($error)) {
        $success = "Category '$name' saved successfully.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Category Create</title>

    <style>
        body{
            font-family: Arial;
            width:400px;
            margin:40px auto;
        }

        label{
            display:block;
            margin-top:10px;
            font-weight:bold;
        }

        input[type=text],
        input[type=number]{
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

<h2>Category Create</h2>

<?php
if(isset($success)){
    echo "<p class='success'>$success</p>";
}
?>

<form method="post">

    <label>Name</label>
    <input type="text" name="name" value="<?php if(isset($name)) echo $name; ?>">

    <?php
    if(isset($error['name'])){
        echo "<div class='error'>".$error['name']."</div>";
    }
    ?>

    <label>Rank</label>
    <input type="number" name="rank" value="<?php if(isset($rank)) echo $rank; ?>">

    <?php
    if(isset($error['rank'])){
        echo "<div class='error'>".$error['rank']."</div>";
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

    <div class="buttons">
        <input type="submit" value="Save">
        <input type="reset" value="Reset">
    </div>

</form>

</body>
</html>