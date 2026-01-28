<?php
include "dbase.php"; 

if (isset($_POST['submit'])) {
    $id = $_POST['id'];
    
  //(multiple images)
    $image1Paths = [];
    if (isset($_FILES['image1']) && count($_FILES['image1']['name']) > 0) {
        for ($i = 0; $i < count($_FILES['image1']['name']); $i++) {
            $image1TmpName = $_FILES['image1']['tmp_name'][$i];
            $image1Name = $_FILES['image1']['name'][$i];
            $image1Path = 'uploads/' . basename($image1Name);

            // Validate image type
            $allowedImageTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
            if (in_array($_FILES['image1']['type'][$i], $allowedImageTypes)) {
                if (move_uploaded_file($image1TmpName, $image1Path)) {
                    $image1Paths[] = $image1Path; // Store image paths
                }
            }
        }
    }
    
    //(PDF file)
    $pdfPath = '';
    if ($_FILES['image2']['error'] == 0) {
        $pdfTmpName = $_FILES['image2']['tmp_name'];
        $pdfName = $_FILES['image2']['name'];
        $pdfType = $_FILES['image2']['type'];

        // Check if the uploaded file is a PDF
        if ($pdfType === 'application/pdf') {
            $pdfPath = 'uploads/' . basename($pdfName);
            if (!move_uploaded_file($pdfTmpName, $pdfPath)) {
                echo "Error uploading the PDF file.";
                exit();
            }
        } else {
            echo "Invalid file type. Only PDFs are allowed for Form PDF.";
            exit();
        }
    }

    
    $stmt = $bdd->prepare("INSERT INTO uploads (id, image1_paths, pdf_path) VALUES (?, ?, ?)");
    $stmt->execute([$id, json_encode($image1Paths), $pdfPath]);

    
    echo "<script>window.location.href = 'table.php';</script>";
    exit();
} else {
    echo "Please submit the form.";
}
?>
