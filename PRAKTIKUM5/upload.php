<!DOCTYPE html>
<html>
<head>
    <title>Upload Gambar</title>
</head>
<body>

<h2>Upload Gambar</h2>

<form action="" method="post" enctype="multipart/form-data">
    Pilih gambar:
    <input type="file" name="fileToUpload" accept="image/*" required>
    <input type="submit" name="submit" value="Upload">
</form>

<?php
if (isset($_POST["submit"])) {

    $target_dir = "uploads/";
    
    // buat folder kalau belum ada
    if (!file_exists($target_dir)) {
        mkdir($target_dir);
    }

    $file_name = basename($_FILES["fileToUpload"]["name"]);
    $target_file = $target_dir . time() . "_" . $file_name;
    $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

    // cek apakah file gambar
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if ($check !== false) {

        // cek format file
        if (in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {

            if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
                echo "File berhasil diupload: " . $target_file;
            } else {
                echo "Gagal upload file.";
            }

        } else {
            echo "Format file tidak didukung!";
        }

    } else {
        echo "File bukan gambar!";
    }
}
?>

</body>
</html>