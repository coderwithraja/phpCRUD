<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload File</title>
</head>
<body>
<?php
echo 'upload_max_filesize: ' . ini_get('upload_max_filesize') . "<br>";
echo 'post_max_size: ' . ini_get('post_max_size') . "<br>";
echo 'file_uploads: ' . ini_get('file_uploads') . "<br>";
?>

    <h1>Upload File</h1>
    <form method="post" action="upload.php" enctype="multipart/form-data">
        <input type="file" name="fileToUpload" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>
