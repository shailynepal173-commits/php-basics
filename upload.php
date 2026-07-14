<?php
$error = [];
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if ($_FILES['profile']['error'] == 0) {
        if ($_FILES['profile']['size'] < 100000) {
            $types = ['image/png','image/jpeg','image/gif'];
            if (in_array($_FILES['profile']['type'],$types)) {
                if (move_uploaded_file($_FILES['profile']['tmp_name'],'images/' . $_FILES['profile']['name'])) {
                    echo "File upload success";
                } else {
                    $error['profile'] = 'File upload error';
                }
            } else {
                $error['profile'] = 'File type not allowed';
            }
        } else {
            $error['profile'] = 'File size exceed: 100kb allowed';
        }
    } else {
        $error['profile'] = 'Please choose file';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload</title>
</head>
<body>
    <h1>File Upload Example</h1>
    <form action="" method="post" enctype="multipart/form-data">
        <label for="">Profile Name</label>
        <input type="file" name="profile" />
        <?php echo $error['profile']??'' ?>
        <br />
        <input type="submit" value="Upload" />
    </form>
</body>
</html>
