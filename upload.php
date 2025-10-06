<?php
$target_dir = "uploads/";

// Create uploads folder if it doesn't exist
if(!file_exists($target_dir)){
    mkdir($target_dir, 0777, true);
}

$fileInput = "fileToUpload";

// Only process if a file was submitted
if(!isset($_FILES[$fileInput])) {
    die("No file uploaded.");
}

$fileError = $_FILES[$fileInput]["error"];
if ($fileError !== 0) {
    // Common PHP file upload error codes:
    // 1 = UPLOAD_ERR_INI_SIZE, 2 = UPLOAD_ERR_FORM_SIZE, etc.
    die("Upload failed with error code: $fileError");
}

$originalName = basename($_FILES[$fileInput]["name"]);
$fileType = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));

// Limit file size to 2MB
if ($_FILES[$fileInput]["size"] > 2 * 1024 * 1024) {
    die("Sorry, your file is too large.");
}

// Allow only safe file types
$allowedTypes = ['jpg','jpeg','png','gif','pdf'];
if(!in_array($fileType, $allowedTypes)) {
    die("Sorry, only JPG, JPEG, PNG, GIF, PDF files are allowed.");
}

// Block PHP files for security
if($fileType === "php") {
    die("PHP files are not allowed.");
}

$target_file = $target_dir . $originalName;

// Move uploaded file
if(move_uploaded_file($_FILES[$fileInput]["tmp_name"], $target_file)) {
    echo "The file <strong>" . htmlspecialchars($originalName) . "</strong> has been uploaded successfully.<br>";
    if(in_array($fileType, ['jpg','jpeg','png','gif'])) {
        echo "<img src='$target_file' alt='Uploaded Image' style='max-width:300px;'><br>";
    }
    echo "<a href='$target_file' target='_blank'>View File</a>";
}

else {
    echo "Sorry, there was an error uploading your file.<br>";
    echo "Check that the 'uploads' folder is writable by PHP.";
}
?>
